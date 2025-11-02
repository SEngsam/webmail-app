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
        $this->app->bind(
            \App\Repositories\Mail\ImapRepositoryInterface::class,
            function ($app) {
                return new \App\Repositories\Mail\WebklexImapRepository([
                    'host' => 'mail.example.com',
                    'port' => 993,
                    'ssl' => true,
                    'username' => request()->input('email'),
                    'password' => request()->input('password'),
                ]);
            }
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
