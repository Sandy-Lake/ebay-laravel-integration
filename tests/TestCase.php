<?php

namespace SandyLake\EbayIntegration\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SandyLake\EbayIntegration\EbayIntegrationServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    protected function getPackageProviders($app)
    {
        return [
            EbayIntegrationServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
        config()->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Configure eBay settings for testing
        config()->set('ebay.credentials.app_id', 'test_app_id');
        config()->set('ebay.credentials.cert_id', 'test_cert_id');
        config()->set('ebay.credentials.dev_id', 'test_dev_id');
        config()->set('ebay.credentials.redirect_uri', 'http://localhost/ebay/callback');
        config()->set('ebay.environment', 'sandbox');
    }
}
