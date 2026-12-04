<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // За прокси с HTTPS (Coolify/Traefik, nginx, Cloudflare) приложение может видеть запрос как http://
        // и строить ссылки и формы на http://. Если сайт работает по https (APP_URL начинается с https://),
        // всегда строим ссылки на https и считаем запрос защищённым.
        if (str_starts_with((string) config('app.url'), 'https://') || config('app.force_https')) {
            URL::forceScheme('https');
            if (! $this->app->runningInConsole()) {
                $this->app['request']->server->set('HTTPS', 'on');
            }
        }
    }
}
