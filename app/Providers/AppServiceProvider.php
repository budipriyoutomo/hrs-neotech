<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Masbug\Flysystem\GoogleDriveAdapter;
use Google\Client as GoogleClient;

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
        //
        Storage::extend('google', function ($app, $config) {
        $client = new GoogleClient();
        $client->setAuthConfig(json_decode(file_get_contents($config['service_account_json']), true));
        $client->addScope('https://www.googleapis.com/auth/drive');
        $service = new \Google\Service\Drive($client);

        $adapter = new GoogleDriveAdapter($service, $config['folder_id'] ?? null);

        return new \League\Flysystem\Filesystem($adapter);
    });

    }
}
