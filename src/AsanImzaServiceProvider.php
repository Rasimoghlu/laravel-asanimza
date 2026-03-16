<?php

namespace Sarkhanrasimoghlu\AsanImza;

use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;
use Psr\Log\LoggerInterface;
use Sarkhanrasimoghlu\AsanImza\Contracts\AsanImzaInterface;
use Sarkhanrasimoghlu\AsanImza\Contracts\JsonRpcClientInterface;

class AsanImzaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/asanimza.php', 'asanimza');

        $this->app->singleton(JsonRpcClientInterface::class, function ($app) {
            $config = $app['config']['asanimza'];

            $httpClient = new Client([
                'timeout' => $config['timeout'],
            ]);

            $logger = $app->make(LoggerInterface::class);
            if ($config['logging']['channel'] ?? false) {
                $logger = $app['log']->channel($config['logging']['channel']);
            }

            return new JsonRpcClient(
                httpClient: $httpClient,
                baseUrl: $config['base_url'],
                logger: $logger,
                loggingEnabled: $config['logging']['enabled'] ?? true,
            );
        });

        $this->app->singleton(AsanImzaInterface::class, function ($app) {
            $config = $app['config']['asanimza'];

            return new AsanImza(
                rpcClient: $app->make(JsonRpcClientInterface::class),
                defaultLanguage: $config['language'],
                defaultServiceName: $config['service_name'],
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/asanimza.php' => config_path('asanimza.php'),
        ], 'asanimza-config');
    }

    /**
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            JsonRpcClientInterface::class,
            AsanImzaInterface::class,
        ];
    }
}
