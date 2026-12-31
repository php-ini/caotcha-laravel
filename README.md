# Caotcha for Laravel

```blade
<x-caotcha action="signup" />
```

```php
$request->validate(['caotcha-response' => new ValidCaotcha('signup')]);
```

Set `CAOTCHA_SITEKEY` and `CAOTCHA_SECRET`, which you get from https://caotcha.com. The full guide is at https://caotcha.com/docs/laravel.
