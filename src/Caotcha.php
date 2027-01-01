<?php

namespace Caotcha\Laravel;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class Caotcha
{
    private const TEST_SECRET = 'caotcha-test-secret';

    private const SETUP_ERRORS = ['missing-input-secret', 'invalid-input-secret', 'site-disabled'];

    private ?Result $last = null;

    private ?Result $fake = null;

    /**
     * Ask Caotcha about a token. A token works once, so call this once per submission.
     *
     * @param  string|null  $action  The label on the widget. A token from another form is refused.
     * @param  string|null  $account  Your ID for the user, to get account signals back.
     */
    public function verify(?string $token, ?string $action = null, ?string $account = null, ?string $remoteIp = null): Result
    {
        return $this->last = $this->fake ?? $this->ask($token, $action, $account, $remoteIp);
    }

    /** The answer to the latest check in this request, for example after validation. */
    public function result(): ?Result
    {
        return $this->last;
    }

    /** @param array<string, mixed> $answer */
    public function fake(bool $passes = true, array $answer = []): void
    {
        $this->fake = new Result($passes, $answer + ['success' => $passes, 'score' => $passes ? 0.03 : 0.98, 'error-codes' => $passes ? [] : ['score-too-high']]);
    }

    /**
     * The event in a webhook request, or null when the signature is wrong or older than five minutes.
     *
     * @return array<string, mixed>|null
     */
    public function webhook(Request $request): ?array
    {
        $secret = (string) config('caotcha.webhook_secret');
        if ($secret === '') {
            throw new RuntimeException('Set CAOTCHA_WEBHOOK_SECRET to receive Caotcha webhooks.');
        }
        if (! preg_match('/^t=(\d+),v1=([0-9a-f]{64})$/D', (string) $request->header('Caotcha-Signature'), $part)) {
            return null;
        }
        $expected = hash_hmac('sha256', $part[1].'.'.$request->getContent(), $secret);
        if (! hash_equals($expected, $part[2]) || abs(now()->getTimestamp() - (int) $part[1]) > 300) {
            return null;
        }

        return json_decode($request->getContent(), true);
    }

    private function ask(?string $token, ?string $action, ?string $account, ?string $remoteIp): Result
    {
        $secret = (string) config('caotcha.secret');
        if ($secret === '') {
            throw new RuntimeException('Set CAOTCHA_SECRET. You find it on the Install page of your site in Caotcha.');
        }
        if ($token === null || $token === '') {
            return $this->refused('missing-input-response');
        }
        // A huge token could make the question fail, which would look like an outage.
        if (! preg_match('/\A[A-Za-z0-9_-]{1,255}\z/', $token)) {
            return $this->refused('invalid-input-response');
        }

        try {
            $response = Http::asForm()->acceptJson()->timeout(config('caotcha.timeout'))->post(rtrim(config('caotcha.host'), '/').'/api/v1/siteverify', array_filter([
                'secret' => $secret, 'response' => $token, 'account' => $account, 'remoteip' => $remoteIp,
            ], fn (?string $value) => $value !== null));
            if ($response->status() === 429) {
                // It is up, but somebody is flooding this site. That must not open the door.
                Log::warning('Caotcha gets too many requests from this server.');

                return $this->refused('rate-limited');
            }
            $answer = $response->ok() ? $response->json() : null;
        } catch (ConnectionException) {
            $answer = null;
        }
        if (! is_array($answer) || ! is_bool($answer['success'] ?? null)) {
            Log::warning('Caotcha could not be reached.');
            $allow = config('caotcha.unreachable') === 'allow';

            return new Result($allow, ['success' => $allow, 'error-codes' => ['unreachable']], reachable: false);
        }
        if ($wrong = array_intersect(self::SETUP_ERRORS, $answer['error-codes'] ?? [])) {
            Log::error('Caotcha refuses every visitor until you fix this: '.implode(', ', $wrong));
        }
        // The public test keys do not keep the action.
        if ($answer['success'] && $action !== null && $secret !== self::TEST_SECRET && ($answer['action'] ?? null) !== $action) {
            return $this->refused('action-mismatch', $answer);
        }

        return new Result($answer['success'], $answer);
    }

    /** @param array<string, mixed> $answer */
    private function refused(string $code, array $answer = []): Result
    {
        return new Result(false, ['success' => false, 'error-codes' => [$code]] + $answer);
    }
}
