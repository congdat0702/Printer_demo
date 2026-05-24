<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class MigrateTenants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run migrations for all tenant databases';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $warehouses = Warehouse::all();
        if ($warehouses->isEmpty()) {
            $this->info("No warehouses found in main database.");
            return 0;
        }

        $this->info("Found " . $warehouses->count() . " warehouses. Commencing migrations...");

        foreach ($warehouses as $wh) {
            $dbName = 'printer_wh_' . $wh->id;
            $this->info("---------------------------------------------");
            $this->info("Migrating tenant database: {$dbName} (Warehouse: {$wh->name})...");

            // Configure the tenant connection
            Config::set('database.connections.tenant.database', $dbName);
            DB::purge('tenant');
            DB::reconnect('tenant');

            try {
                Artisan::call('migrate', [
                    '--database' => 'tenant',
                    '--path' => 'database/migrations/tenant',
                    '--force' => true,
                ]);
                $this->info(Artisan::output());
                $this->info("Successfully migrated {$dbName}!");
            } catch (\Exception $e) {
                $this->error("Failed to migrate {$dbName}: " . $e->getMessage());
            }
        }

        $this->info("---------------------------------------------");
        $this->info("All tenant migrations completed successfully!");
        return 0;
    }
}
