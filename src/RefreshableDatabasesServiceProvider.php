<?php

namespace Misakstvanu\LaravelRefreshableDatabases;

use Illuminate\Support\ServiceProvider;
use Misakstvanu\LaravelRefreshableDatabases\Console\Commands\FreshCommand;

class RefreshableDatabasesServiceProvider extends ServiceProvider
{
    /**
     * Register package services.
     *
     * Merges the package's default config into Laravel's "database" config
     * namespace, so `config('database.refreshable')` is always available.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/refreshable-databases.php',
            'database'
        );
    }

    /**
     * Bootstrap package services.
     *
     * Registers the overridden FreshCommand, which replaces the built-in
     * `migrate:fresh` command with one that also refreshes the additional
     * connections listed in `config('database.refreshable')`.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                FreshCommand::class,
            ]);
        }
    }
}
