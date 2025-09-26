<?php

namespace SandyLake\EbayIntegration;

use Illuminate\Support\ServiceProvider;
use SandyLake\EbayIntegration\Repositories\EbayTokenRepository;
use SandyLake\EbayIntegration\Services\EbayAuthService;
use SandyLake\EbayIntegration\Services\EbayOfferService;
use SandyLake\EbayIntegration\Services\EbayRequestService;
use SandyLake\EbayIntegration\Services\InventoryItemApiService;
use SandyLake\EbayIntegration\Services\EbayFulfillmentPolicyService;
use SandyLake\EbayIntegration\Services\EbayPaymentPolicyService;
use SandyLake\EbayIntegration\Services\EbayReturnPolicyService;
use SandyLake\EbayIntegration\Services\EbayLocationService;

class EbayIntegrationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/ebay.php',
            'ebay'
        );

        // Register repositories
        $this->app->singleton(EbayTokenRepository::class);

        // Register services
        $this->app->singleton(EbayRequestService::class, function ($app) {
            return new EbayRequestService(
                $app->make(EbayAuthService::class),
                config('ebay.sell_inventory_base_url')
            );
        });
        
        $this->app->singleton(EbayAuthService::class);
        $this->app->singleton(InventoryItemApiService::class);
        $this->app->singleton(EbayOfferService::class);
        $this->app->singleton(EbayFulfillmentPolicyService::class, function ($app) {
            return new EbayFulfillmentPolicyService(
                new EbayRequestService(
                    $app->make(EbayAuthService::class),
                    config('ebay.account_management_base_url')
                )
            );
        });
        $this->app->singleton(EbayPaymentPolicyService::class, function ($app) {
            return new EbayPaymentPolicyService(
                new EbayRequestService(
                    $app->make(EbayAuthService::class),
                    config('ebay.account_management_base_url')
                )
            );
        });
        $this->app->singleton(EbayReturnPolicyService::class, function ($app) {
            return new EbayReturnPolicyService(
                new EbayRequestService(
                    $app->make(EbayAuthService::class),
                    config('ebay.account_management_base_url')
                )
            );
        });
        $this->app->singleton(EbayLocationService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__.'/../config/ebay.php' => config_path('ebay.php'),
        ], 'config');

        // Publish migrations
        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'migrations');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Load routes
        $this->loadRoutesFrom(__DIR__.'/../routes/ebay.php');

        // Load views (if needed)
        // $this->loadViewsFrom(__DIR__.'/../resources/views', 'ebay');
    }
}
