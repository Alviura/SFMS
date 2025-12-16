<?php

namespace App\Console\Commands;

use App\Models\PoultryWarehouse;
use Illuminate\Console\Command;

class UpdateWarehouseUtilization extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'warehouses:update-utilization';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update utilization rates for all warehouses based on current inventory';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating warehouse utilization rates...');

        $warehouses = PoultryWarehouse::all();
        $updated = 0;

        foreach ($warehouses as $warehouse) {
            $inventoryCount = $warehouse->inventory()->count();
            $totalQuantity = $warehouse->inventory()->sum('current_quantity');
            $oldRate = $warehouse->current_utilization;
            $newRate = $warehouse->updateUtilizationRate();

            $this->line("{$warehouse->warehouse_name}: {$inventoryCount} items, {$totalQuantity} qty, capacity {$warehouse->total_capacity}, rate {$oldRate}% → {$newRate}%");

            if ($oldRate != $newRate) {
                $updated++;
            }
        }

        $this->info("Updated {$updated} out of {$warehouses->count()} warehouses.");
    }
}
