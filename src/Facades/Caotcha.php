<?php

namespace Caotcha\Laravel\Facades;

use Caotcha\Laravel\Caotcha as Client;
use Caotcha\Laravel\Result;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Result verify(?string $token, ?string $action = null, ?string $account = null, ?string $remoteIp = null)
 * @method static Result|null result()
 * @method static array<string, mixed>|null webhook(\Illuminate\Http\Request $request)
 *
 * @see Client
 */
class Caotcha extends Facade
{
    /** A new request gets a new client. */
    protected static $cached = false;

    /**
     * For your tests: every check passes, or fails, without a network call.
     *
     * @param  array<string, mixed>  $answer  Fields to return, such as ['score' => 0.4].
     */
    public static function fake(bool $passes = true, array $answer = []): void
    {
        static::getFacadeRoot()->fake($passes, $answer);
    }

    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
