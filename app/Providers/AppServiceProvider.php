<?php

namespace App\Providers;

use Revolution\Google\Sheets\Sheets;
use Google\Client as GoogleClient;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Set locale Carbon ke Bahasa Indonesia
        Carbon::setLocale('id');

        // Set timezone default ke Asia/Jakarta
        date_default_timezone_set('Asia/Jakarta');


        $client = new GoogleClient();
        $client->setAuthConfig(storage_path('app/credentials/google-sheets.json'));
        $client->addScope([
        'https://www.googleapis.com/auth/spreadsheets',
        'https://www.googleapis.com/auth/drive',
    ]);

    app()->singleton(GoogleClient::class, function () use ($client) {
        return $client;
    });

    app()->singleton(Sheets::class, function () use ($client) {
        return new Sheets($client);
    });
    }
}
