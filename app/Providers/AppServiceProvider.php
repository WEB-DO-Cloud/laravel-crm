<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->applyBrandingDefaults();
    }

    /**
     * Replace an upstream product name left in .env without touching a name
     * the operator has already set to something of their own.
     */
    protected function applyBrandingDefaults(): void
    {
        $name = (string) config('app.name');

        if ($name === '' || preg_match('/krayin|webkul|^laravel$/i', $name)) {
            config(['app.name' => config('branding.name')]);
        }

        $fromName = (string) config('mail.from.name');

        if ($fromName === '' || preg_match('/krayin|webkul|^laravel$/i', $fromName)) {
            config(['mail.from.name' => config('branding.mail_from_name')]);
        }

        $domain = (string) config('mail.domain');

        if ($domain === '' || preg_match('/krayin|webkul/i', $domain)) {
            config(['mail.domain' => config('branding.mail_domain')]);
        }
    }
}
