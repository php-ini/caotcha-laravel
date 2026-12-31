<?php

namespace Caotcha\Laravel;

use Caotcha\Laravel\View\Widget;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class CaotchaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/caotcha.php', 'caotcha');
        $this->app->scoped(Caotcha::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'caotcha');
        Blade::component(Widget::class, 'caotcha');
        $this->publishes([__DIR__.'/../config/caotcha.php' => config_path('caotcha.php')], 'caotcha-config');
    }
}
