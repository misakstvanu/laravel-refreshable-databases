<?php

namespace Misakstvanu\LaravelRefreshableDatabases\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Misakstvanu\LaravelRefreshableDatabases\Console\Commands\FreshCommand;
use Misakstvanu\LaravelRefreshableDatabases\Tests\TestCase;

class FreshCommandTest extends TestCase
{
    public function test_refreshable_key_is_present_in_database_config(): void
    {
        $this->assertArrayHasKey('refreshable', config('database'));
    }

    public function test_refreshable_defaults_to_empty_array(): void
    {
        $this->assertSame([], config('database.refreshable'));
    }

    public function test_refreshable_config_can_be_customised(): void
    {
        config(['database.refreshable' => ['secondary', 'reporting']]);

        $this->assertSame(['secondary', 'reporting'], config('database.refreshable'));
    }

    public function test_migrate_fresh_command_is_our_implementation(): void
    {
        $commands = Artisan::all();

        $this->assertArrayHasKey('migrate:fresh', $commands);
        $this->assertInstanceOf(FreshCommand::class, $commands['migrate:fresh']);
    }
}
