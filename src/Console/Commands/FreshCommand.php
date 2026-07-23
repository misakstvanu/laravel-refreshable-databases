<?php

namespace Misakstvanu\LaravelRefreshableDatabases\Console\Commands;

use Illuminate\Database\Console\Migrations\FreshCommand as BaseFreshCommand;

class FreshCommand extends BaseFreshCommand
{
    /**
     * Execute the console command.
     *
     * Runs the standard migrate:fresh on the default (or --database) connection,
     * then iterates over every connection listed in config('database.refreshable')
     * and performs a db:wipe + migrate cycle on each one.
     */
    public function handle(): int
    {
        $result = parent::handle();

        // If the parent command was aborted (e.g. user refused confirmation in
        // production), do not proceed with the refreshable connections.
        if ($result !== 0 && $result !== null) {
            return (int) $result;
        }

        $connections = config('database.refreshable', []);

        foreach ($connections as $connection) {
            $this->newLine();
            $this->components->info("Refreshing connection: {$connection}");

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
