<?php

namespace Misakstvanu\LaravelRefreshableDatabases\Console\Commands;

use Illuminate\Database\Console\Migrations\FreshCommand as BaseFreshCommand;

class FreshCommand extends BaseFreshCommand
{
    /**
     * Execute the console command.
     *
     * First drops every connection listed in config('database.refreshable'),
     * then delegates to the parent migrate:fresh (which drops and migrates the
     * default / --database connection), and finally runs migrations for each
     * refreshable connection.
     */
    public function handle(): int
    {
        $connections = config('database.refreshable', []);

        // Drop all refreshable databases first, before the parent command runs
        // any migrations. This ensures no migrations are executed while other
        // databases are still in their previous state.
        foreach ($connections as $connection) {
            $this->newLine();
            $this->components->info("Dropping connection: {$connection}");

            // --force is intentionally hardcoded to true for both sub-commands.
            // The parent FreshCommand already invoked ConfirmableTrait and the
            // user confirmed (or --force was explicitly passed). Prompting again
            // for every refreshable connection would be poor UX.
            $this->call('db:wipe', array_filter([
                '--database' => $connection,
                '--drop-views' => $this->option('drop-views'),
                '--drop-types' => $this->option('drop-types'),
                '--force' => true,
            ]));
        }

        // Run the parent command, which drops and migrates the default (or
        // --database) connection.
        $result = parent::handle();

        // If the parent command was aborted (e.g. user refused confirmation in
        // production), do not proceed with the refreshable connections.
        if ($result !== 0 && $result !== null) {
            return (int) $result;
        }

        // Now that all databases have been dropped, run migrations for each
        // refreshable connection.
        foreach ($connections as $connection) {
            $this->newLine();
            $this->components->info("Migrating connection: {$connection}");

            $this->call('migrate', array_filter([
                '--database' => $connection,
                '--path' => $this->option('path'),
                '--realpath' => $this->option('realpath'),
                '--schema-path' => $this->option('schema-path'),
                '--force' => true,
                '--step' => $this->option('step'),
                '--seed' => $this->option('seed'),
                '--seeder' => $this->option('seeder'),
            ]));
        }

        return 0;
    }
}
