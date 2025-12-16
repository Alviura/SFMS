<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfmsAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $accounts = [
            // REVENUE ACCOUNTS (4000 series)
            [
                'account_code' => '4100',
                'account_name' => 'Poultry Sales Revenue - Broilers',
                'account_type' => 'Income',
                'description' => 'Revenue from broiler chicken sales',
                'is_pfms_account' => true,
                'pfms_category' => 'revenue',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '4110',
                'account_name' => 'Egg Sales Revenue',
                'account_type' => 'Income',
                'description' => 'Revenue from egg sales (all grades)',
                'is_pfms_account' => true,
                'pfms_category' => 'revenue',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '4115',
                'account_name' => 'Poultry Sales Revenue - Layers',
                'account_type' => 'Income',
                'description' => 'Revenue from layer chicken sales',
                'is_pfms_account' => true,
                'pfms_category' => 'revenue',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '4120',
                'account_name' => 'By-product Sales Revenue',
                'account_type' => 'Income',
                'description' => 'Revenue from poultry by-products (manure, feathers, etc.)',
                'is_pfms_account' => true,
                'pfms_category' => 'revenue',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            
            // COST OF GOODS SOLD / DIRECT COSTS (5000 series)
            [
                'account_code' => '5100',
                'account_name' => 'Feed Costs - Poultry',
                'account_type' => 'Expense',
                'description' => 'Cost of poultry feed (all types)',
                'is_pfms_account' => true,
                'pfms_category' => 'feed_cost',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5105',
                'account_name' => 'Chick Purchase Cost',
                'account_type' => 'Expense',
                'description' => 'Cost of purchasing day-old chicks',
                'is_pfms_account' => true,
                'pfms_category' => 'direct_cost',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5110',
                'account_name' => 'Medication Costs - Poultry',
                'account_type' => 'Expense',
                'description' => 'Cost of medications and drugs for poultry',
                'is_pfms_account' => true,
                'pfms_category' => 'medication_cost',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5115',
                'account_name' => 'Vaccination Costs - Poultry',
                'account_type' => 'Expense',
                'description' => 'Cost of vaccines and vaccination services',
                'is_pfms_account' => true,
                'pfms_category' => 'medication_cost',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5120',
                'account_name' => 'Labor Costs - Poultry Operations',
                'account_type' => 'Expense',
                'description' => 'Direct labor costs for poultry farm operations',
                'is_pfms_account' => true,
                'pfms_category' => 'labor_cost',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5125',
                'account_name' => 'Harvest & Processing Costs',
                'account_type' => 'Expense',
                'description' => 'Costs related to harvesting and processing poultry',
                'is_pfms_account' => true,
                'pfms_category' => 'direct_cost',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            
            // OPERATING EXPENSES (5200 series)
            [
                'account_code' => '5200',
                'account_name' => 'Utilities - Poultry Farm',
                'account_type' => 'Expense',
                'description' => 'Electricity, water, and gas for poultry operations',
                'is_pfms_account' => true,
                'pfms_category' => 'overhead',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5205',
                'account_name' => 'Equipment Depreciation - Poultry',
                'account_type' => 'Expense',
                'description' => 'Depreciation of poultry farm equipment',
                'is_pfms_account' => true,
                'pfms_category' => 'overhead',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5210',
                'account_name' => 'Building Depreciation - Poultry Houses',
                'account_type' => 'Expense',
                'description' => 'Depreciation of poultry houses and structures',
                'is_pfms_account' => true,
                'pfms_category' => 'overhead',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5215',
                'account_name' => 'Maintenance & Repairs - Poultry',
                'account_type' => 'Expense',
                'description' => 'Maintenance and repair costs for poultry facilities',
                'is_pfms_account' => true,
                'pfms_category' => 'overhead',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5220',
                'account_name' => 'Transport & Delivery - Poultry',
                'account_type' => 'Expense',
                'description' => 'Transportation costs for poultry products',
                'is_pfms_account' => true,
                'pfms_category' => 'overhead',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '5225',
                'account_name' => 'Packaging Materials - Poultry',
                'account_type' => 'Expense',
                'description' => 'Cost of egg trays, packaging, and labeling',
                'is_pfms_account' => true,
                'pfms_category' => 'overhead',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            
            // ASSET ACCOUNTS (1000 series)
            [
                'account_code' => '1300',
                'account_name' => 'Poultry Inventory - Live Birds',
                'account_type' => 'Asset',
                'description' => 'Value of live poultry inventory',
                'is_pfms_account' => true,
                'pfms_category' => 'inventory',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '1310',
                'account_name' => 'Feed Inventory',
                'account_type' => 'Asset',
                'description' => 'Value of feed stock on hand',
                'is_pfms_account' => true,
                'pfms_category' => 'inventory',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '1315',
                'account_name' => 'Medication Inventory',
                'account_type' => 'Asset',
                'description' => 'Value of medications and vaccines in stock',
                'is_pfms_account' => true,
                'pfms_category' => 'inventory',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '1320',
                'account_name' => 'Egg Inventory',
                'account_type' => 'Asset',
                'description' => 'Value of eggs in storage awaiting sale',
                'is_pfms_account' => true,
                'pfms_category' => 'inventory',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '1200',
                'account_name' => 'Accounts Receivable - Poultry Customers',
                'account_type' => 'Asset',
                'description' => 'Amounts owed by poultry product customers',
                'is_pfms_account' => true,
                'pfms_category' => 'receivable',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            
            // LIABILITY ACCOUNTS (2000 series)
            [
                'account_code' => '2100',
                'account_name' => 'Accounts Payable - Feed Suppliers',
                'account_type' => 'Liability',
                'description' => 'Amounts owed to feed suppliers',
                'is_pfms_account' => true,
                'pfms_category' => 'payable',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '2105',
                'account_name' => 'Accounts Payable - Chick Suppliers',
                'account_type' => 'Liability',
                'description' => 'Amounts owed to chick suppliers',
                'is_pfms_account' => true,
                'pfms_category' => 'payable',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'account_code' => '2110',
                'account_name' => 'Accounts Payable - Medication Suppliers',
                'account_type' => 'Liability',
                'description' => 'Amounts owed to medication and vaccine suppliers',
                'is_pfms_account' => true,
                'pfms_category' => 'payable',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // Insert accounts, checking if they don't already exist
        foreach ($accounts as $account) {
            DB::table('chart_of_accounts')
                ->updateOrInsert(
                    ['account_code' => $account['account_code']],
                    $account
                );
        }

        $this->command->info('PFMS Chart of Accounts seeded successfully!');
        $this->command->info('Created ' . count($accounts) . ' PFMS-specific accounts.');
    }
}
