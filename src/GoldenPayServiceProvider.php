<?php

namespace Sarkhanrasimoghlu\GoldenPay;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\ServiceProvider;
use Psr\Log\LoggerInterface;
use Sarkhanrasimoghlu\GoldenPay\Configuration\GoldenPayConfiguration;
use Sarkhanrasimoghlu\GoldenPay\Contracts\ConfigurationInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\GoldenPayServiceInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\HttpClientInterface;
use Sarkhanrasimoghlu\GoldenPay\Events\PaymentCreated;
use Sarkhanrasimoghlu\GoldenPay\Http\GuzzleHttpClient;
use Sarkhanrasimoghlu\GoldenPay\Listeners\SaveTransactionListener;
use Sarkhanrasimoghlu\GoldenPay\Services\GoldenPayService;

class GoldenPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/golden-pay.php', 'golden-pay');

        $this->app->singleton(ConfigurationInterface::class, function ($app) {
            $config = GoldenPayConfiguration::fromArray($app['config']->get('golden-pay', []));
            $config->validate();

            return $config;
        });

        $this->app->singleton(HttpClientInterface::class, function ($app) {
            return new GuzzleHttpClient($app->make(ConfigurationInterface::class));
        });

        $this->app->singleton(GoldenPayServiceInterface::class, function ($app) {
            return new GoldenPayService(
                httpClient: $app->make(HttpClientInterface::class),
                configuration: $app->make(ConfigurationInterface::class),
                logger: $app->make(LoggerInterface::class),
                events: $app->make(Dispatcher::class),
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/golden-pay.php' => config_path('golden-pay.php'),
            ], 'golden-pay-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/' => database_path('migrations'),
            ], 'golden-pay-migrations');
        }

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadRoutesFrom(__DIR__ . '/../routes/golden-pay.php');

        $this->app->make(Dispatcher::class)->listen(
            PaymentCreated::class,
            SaveTransactionListener::class,
        );
    }

    public function provides(): array
    {
        return [
            ConfigurationInterface::class,
            HttpClientInterface::class,
            GoldenPayServiceInterface::class,
        ];
    }
}
