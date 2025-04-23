<?php

declare(strict_types=1);

namespace SwatTech\UI;

use Illuminate\Support\ServiceProvider;
use SwatTech\UI\Console\Commands\InstallSwatTechUICommand;

class SwatTechUIServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Merge package configuration with application configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../config/swattech-ui.php',
            'swattech-ui'
        );

        // Register the component generator service
        $this->app->singleton(\SwatTech\UI\Services\ComponentGeneratorService::class, function ($app) {
            return new \SwatTech\UI\Services\ComponentGeneratorService(
                $app['files']
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'swattech-ui');

        // Publish assets, config, views
        if ($this->app->runningInConsole()) {
            // Config
            $this->publishes([
                __DIR__ . '/../config/swattech-ui.php' => config_path('swattech-ui.php'),
            ], 'swattech-ui-config');

            // Views
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/swattech-ui'),
            ], 'swattech-ui-views');

            // Assets
            $this->publishes([
                __DIR__ . '/../resources/assets' => public_path('vendor/swattech-ui'),
            ], 'swattech-ui-assets');

            // Stubs
            $this->publishes([
                __DIR__ . '/../resources/stubs' => resource_path('stubs/swattech-ui'),
            ], 'swattech-ui-stubs');

            // All resources
            $this->publishes([
                __DIR__ . '/../config/swattech-ui.php' => config_path('swattech-ui.php'),
                __DIR__ . '/../resources/views' => resource_path('views/vendor/swattech-ui'),
                __DIR__ . '/../resources/assets' => public_path('vendor/swattech-ui'),
                __DIR__ . '/../resources/stubs' => resource_path('stubs/swattech-ui'),
            ], 'swattech-ui');

            // Register commands
            $this->commands([
                InstallSwatTechUICommand::class,
            ]);
        }
    }
}
