<?php

namespace Misakstvanu\LaravelRefreshableDatabases\Tests;

use Misakstvanu\LaravelRefreshableDatabases\RefreshableDatabasesServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            RefreshableDatabasesServiceProvider::class,
        ];
    }
}
