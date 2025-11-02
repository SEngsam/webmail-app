<?php

namespace App\Providers;

use App\Repositories\Mail\ImapCacheRepository;
use Illuminate\Support\ServiceProvider;
use App\Services\Mail\MailService;
use Illuminate\Contracts\Encryption\Encrypter;

class MailServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(MailService::class, function ($app) {
            $cache = new ImapCacheRepository(300); // TTL 5 minutes
            $crypt = $app->make(Encrypter::class);

            return new MailService($cache, $crypt);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
