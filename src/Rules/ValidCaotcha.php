<?php

namespace Caotcha\Laravel\Rules;

use Caotcha\Laravel\Caotcha;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** `'caotcha-response' => new ValidCaotcha('signup')` */
class ValidCaotcha implements ValidationRule
{
    /** Run even when the field is missing. */
    public bool $implicit = true;

    public function __construct(private readonly ?string $action = null, private readonly ?string $account = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Live validation while someone types must not use up the token.
        if (request()->isPrecognitive()) {
            return;
        }
        if (! app(Caotcha::class)->verify(is_string($value) ? $value : null, $this->action, $this->account)->success) {
            $fail('We could not confirm you are a person. Please try again.')->translate();
        }
    }
}
