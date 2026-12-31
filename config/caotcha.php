<?php

return [
    'sitekey' => env('CAOTCHA_SITEKEY'),
    'secret' => env('CAOTCHA_SECRET'),

    // Only needed if you receive webhooks.
    'webhook_secret' => env('CAOTCHA_WEBHOOK_SECRET'),

    // What to do when Caotcha cannot be reached: "block" or "allow".
    'unreachable' => env('CAOTCHA_UNREACHABLE', 'block'),

    'host' => env('CAOTCHA_HOST', 'https://caotcha.com'),
    'timeout' => 5,
];
