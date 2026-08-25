<?php

namespace App\Providers;

use App\Interfaces\Repositories as RepositoryInterfaces;
use App\Interfaces\Services as ServiceInterfaces;
use App\Repositories;
use App\Services;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ORMSetup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public array $bindings = [
        // Services
        ServiceInterfaces\AuthApi::class => Services\AuthService::class,
        // Repositories
        RepositoryInterfaces\UserRepository::class => Repositories\DoctrineUserRepository::class,
    ];

    /**
     * Register any application services.
     */
    #[\Override]
    public function register(): void
    {
        $this->app->singleton(EntityManagerInterface::class, function ($app) {
            // 1. Point to your Entity directory inside the app folder
            $paths = [app_path('Entities')];
            $isDevMode = config('app.debug');

            // 2. Generate configuration (Using Doctrine 3.x PHP 8.4+ compatible syntax)
            if (method_exists(ORMSetup::class, 'createAttributeMetadataConfig')) {
                $config = ORMSetup::createAttributeMetadataConfig($paths, $isDevMode);
            } else {
                $config = ORMSetup::createAttributeMetadataConfiguration($paths, $isDevMode);
            }

            // 3. Keep proxy files inside Laravel's storage framework rather than /tmp
            $config->setProxyDir(storage_path('framework/cache/doctrine-proxies'));
            $config->setProxyNamespace('App\Entities\Proxies');

            // 4. Mirror database configuration array elements from config/database.php
            $laravelDb = config('database.connections.mysql');
            $dbHost = $laravelDb['host'] ?? '127.0.0.1';
            if (app()->runningInConsole() && $dbHost === 'mysql') {
                $dbHost = '127.0.0.1';
            }

            $dbParams = [
                'driver' => 'pdo_mysql',
                'host' => $dbHost,
                'port' => $laravelDb['port'],
                'user' => $laravelDb['username'],
                'password' => $laravelDb['password'],
                'dbname' => $laravelDb['database'],
                'charset' => $laravelDb['charset'] ?? 'utf8mb4',
            ];

            // 5. Connect and initialize the manager instance
            $connection = DriverManager::getConnection($dbParams, $config);

            return new EntityManager($connection, $config);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::provider('doctrine_provider', function ($app, array $config) {
            return new DoctrineUserProvider(
                $app->make(EntityManagerInterface::class),
                $app->make('hash'),
                $config['model']
            );
        });
    }
}
