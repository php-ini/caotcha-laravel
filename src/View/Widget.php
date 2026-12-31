<?php

namespace Caotcha\Laravel\View;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\View\Component;

/** `<x-caotcha action="signup" />`. Other attributes, such as data-theme, go on the element. */
class Widget extends Component
{
    public string $script;

    public ?string $nonce;

    public function __construct(public ?string $action = null, public ?string $sitekey = null)
    {
        $this->sitekey ??= config('caotcha.sitekey');
        $this->script = rtrim(config('caotcha.host'), '/').'/1/caotcha.js';
        $this->nonce = Vite::cspNonce();
    }

    public function render(): View
    {
        return view('caotcha::widget');
    }
}
