<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user) {
            if (!$user->current_warehouse_id) {
                $firstWh = \App\Models\Warehouse::first();
                if ($firstWh) {
                    $user->current_warehouse_id = $firstWh->id;
                    $user->save();
                    // Reload relation
                    $user->load('currentWarehouse');
                }
            }

            if ($user->current_warehouse_id) {
                $warehouse = $user->currentWarehouse;
                if ($warehouse) {
                    $dbName = 'printer_wh_' . $warehouse->id;
                    Config::set('database.connections.tenant.database', $dbName);
                    DB::purge('tenant');
                    DB::reconnect('tenant');
                }
            }
        }

        return $next($request);
    }
}
