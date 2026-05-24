<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use App\Models\Warehouse;
use App\Models\User;

class SetupMultiDatabase extends Command
{
    protected $signature = 'warehouse:setup-multidb';
    protected $description = 'Setup multi-database architecture and create Kho NN, Kho BT';

    public function handle()
    {
        $this->info('Starting multi-database setup...');

        // 1. Reset current users' active warehouse
        User::query()->update(['current_warehouse_id' => null]);

        // 2. Drop old tenant tables from main DB if they exist
        $oldTables = [
            'warehouse_product_locations',
            'warehouse_products',
            'warehouse_locations',
            'warehouse_categories',
        ];

        foreach ($oldTables as $table) {
            Schema::dropIfExists($table);
        }
        
        // 3. Clear warehouses table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Warehouse::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 4. Create new warehouses
        $warehouses = ['Kho NN', 'Kho BT'];
        foreach ($warehouses as $name) {
            $wh = Warehouse::create(['name' => $name]);
            $dbName = 'printer_wh_' . $wh->id;

            $this->info("Creating database {$dbName} for {$name}...");
            
            // Create database using central connection
            DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // Set tenant config and run migrations
            Config::set('database.connections.tenant.database', $dbName);
            DB::purge('tenant');

            $this->info("Running migrations for {$name}...");
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);
            $this->info(Artisan::output());

            $this->info("Seeding data for {$name}...");
            Artisan::call('db:seed', [
                '--class' => 'WarehouseSeeder',
                '--force' => true,
            ]);
            $this->info(Artisan::output());
        }

        $this->info('Multi-database setup completed successfully!');
    }
}
