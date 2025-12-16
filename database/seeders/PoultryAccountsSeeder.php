<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoultryAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // Get or create parent accounts
            $assetsParent = $this->getOrCreateParentAccount('1000', 'ASSETS', 'asset');
            $liabilitiesParent = $this->getOrCreateParentAccount('2000', 'LIABILITIES', 'liability');
            $equityParent = $this->getOrCreateParentAccount('3000', 'EQUITY', 'equity');
            $incomeParent = $this->getOrCreateParentAccount('4000', 'INCOME', 'income');
            $expensesParent = $this->getOrCreateParentAccount('5000', 'EXPENSES', 'expense');

            // ASSET ACCOUNTS
            $this->createAccount([
                'account_code' => '1200',
                'name' => 'Poultry Operations - Current Assets',
                'type' => 'asset',
                'sub_type' => 'current_asset',
                'parent_id' => $assetsParent->id,
                'description' => 'Current assets related to poultry operations',
                'is_system' => true,
            ]);

            // Inventory - Poultry
            $poultryInventoryParent = $this->createAccount([
                'account_code' => '1210',
                'name' => 'Poultry Inventory',
                'type' => 'asset',
                'sub_type' => 'inventory',
                'parent_id' => $assetsParent->id,
                'description' => 'All poultry-related inventory',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1211',
                'name' => 'Live Birds Inventory',
                'type' => 'asset',
                'sub_type' => 'inventory',
                'parent_id' => $poultryInventoryParent->id,
                'description' => 'Value of live chickens in production',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1212',
                'name' => 'Eggs Inventory',
                'type' => 'asset',
                'sub_type' => 'inventory',
                'parent_id' => $poultryInventoryParent->id,
                'description' => 'Eggs in storage ready for sale',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1213',
                'name' => 'Feed Inventory - Poultry',
                'type' => 'asset',
                'sub_type' => 'inventory',
                'parent_id' => $poultryInventoryParent->id,
                'description' => 'Poultry feed in stock',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1214',
                'name' => 'Medication Inventory - Poultry',
                'type' => 'asset',
                'sub_type' => 'inventory',
                'parent_id' => $poultryInventoryParent->id,
                'description' => 'Veterinary medications and vaccines',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1215',
                'name' => 'Packaging Materials - Poultry',
                'type' => 'asset',
                'sub_type' => 'inventory',
                'parent_id' => $poultryInventoryParent->id,
                'description' => 'Egg trays, cartons, and packaging',
                'is_system' => true,
            ]);

            // Fixed Assets - Poultry
            $poultryFixedAssets = $this->createAccount([
                'account_code' => '1600',
                'name' => 'Poultry Fixed Assets',
                'type' => 'asset',
                'sub_type' => 'fixed_asset',
                'parent_id' => $assetsParent->id,
                'description' => 'Long-term assets for poultry operations',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1610',
                'name' => 'Poultry Houses',
                'type' => 'asset',
                'sub_type' => 'fixed_asset',
                'parent_id' => $poultryFixedAssets->id,
                'description' => 'Buildings and structures for housing poultry',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '1620',
                'name' => 'Poultry Equipment',
                'type' => 'asset',
                'sub_type' => 'fixed_asset',
                'parent_id' => $poultryFixedAssets->id,
                'description' => 'Feeders, drinkers, cages, and other equipment',
                'is_system' => true,
            ]);

            // INCOME ACCOUNTS
            $poultryIncomeParent = $this->createAccount([
                'account_code' => '4200',
                'name' => 'Poultry Sales Revenue',
                'type' => 'income',
                'sub_type' => 'sales',
                'parent_id' => $incomeParent->id,
                'description' => 'Revenue from poultry operations',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '4210',
                'name' => 'Egg Sales Revenue',
                'type' => 'income',
                'sub_type' => 'sales',
                'parent_id' => $poultryIncomeParent->id,
                'description' => 'Revenue from egg sales',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '4220',
                'name' => 'Live Bird Sales Revenue',
                'type' => 'income',
                'sub_type' => 'sales',
                'parent_id' => $poultryIncomeParent->id,
                'description' => 'Revenue from selling live chickens',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '4230',
                'name' => 'Processed Meat Sales Revenue',
                'type' => 'income',
                'sub_type' => 'sales',
                'parent_id' => $poultryIncomeParent->id,
                'description' => 'Revenue from dressed/processed chicken',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '4240',
                'name' => 'Poultry By-Products Revenue',
                'type' => 'income',
                'sub_type' => 'sales',
                'parent_id' => $poultryIncomeParent->id,
                'description' => 'Revenue from manure, feathers, etc.',
                'is_system' => true,
            ]);

            // EXPENSE ACCOUNTS
            $poultryCostOfSales = $this->createAccount([
                'account_code' => '5200',
                'name' => 'Poultry Cost of Sales',
                'type' => 'expense',
                'sub_type' => 'cost_of_sales',
                'parent_id' => $expensesParent->id,
                'description' => 'Direct costs of poultry production',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5210',
                'name' => 'Chick Purchase Cost',
                'type' => 'expense',
                'sub_type' => 'cost_of_sales',
                'parent_id' => $poultryCostOfSales->id,
                'description' => 'Cost of purchasing day-old chicks',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5220',
                'name' => 'Feed Cost - Poultry',
                'type' => 'expense',
                'sub_type' => 'cost_of_sales',
                'parent_id' => $poultryCostOfSales->id,
                'description' => 'Cost of poultry feed consumed',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5230',
                'name' => 'Medication Cost - Poultry',
                'type' => 'expense',
                'sub_type' => 'cost_of_sales',
                'parent_id' => $poultryCostOfSales->id,
                'description' => 'Cost of medications and vaccines',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5240',
                'name' => 'Mortality Cost',
                'type' => 'expense',
                'sub_type' => 'cost_of_sales',
                'parent_id' => $poultryCostOfSales->id,
                'description' => 'Cost of bird mortality/dead birds',
                'is_system' => true,
            ]);

            // Operating Expenses - Poultry
            $poultryOperatingExp = $this->createAccount([
                'account_code' => '5300',
                'name' => 'Poultry Operating Expenses',
                'type' => 'expense',
                'sub_type' => 'operating_expense',
                'parent_id' => $expensesParent->id,
                'description' => 'Operating expenses for poultry division',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5310',
                'name' => 'Labor Cost - Poultry',
                'type' => 'expense',
                'sub_type' => 'operating_expense',
                'parent_id' => $poultryOperatingExp->id,
                'description' => 'Wages and salaries for poultry workers',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5320',
                'name' => 'Utilities - Poultry Houses',
                'type' => 'expense',
                'sub_type' => 'operating_expense',
                'parent_id' => $poultryOperatingExp->id,
                'description' => 'Electricity, water for poultry houses',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5330',
                'name' => 'Repairs & Maintenance - Poultry',
                'type' => 'expense',
                'sub_type' => 'operating_expense',
                'parent_id' => $poultryOperatingExp->id,
                'description' => 'Maintenance of houses and equipment',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5340',
                'name' => 'Cleaning & Disinfection',
                'type' => 'expense',
                'sub_type' => 'operating_expense',
                'parent_id' => $poultryOperatingExp->id,
                'description' => 'Cleaning supplies and disinfectants',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5350',
                'name' => 'Depreciation - Poultry Assets',
                'type' => 'expense',
                'sub_type' => 'depreciation',
                'parent_id' => $poultryOperatingExp->id,
                'description' => 'Depreciation of poultry houses and equipment',
                'is_system' => true,
            ]);

            $this->createAccount([
                'account_code' => '5360',
                'name' => 'Transport & Logistics - Poultry',
                'type' => 'expense',
                'sub_type' => 'operating_expense',
                'parent_id' => $poultryOperatingExp->id,
                'description' => 'Transportation costs for poultry operations',
                'is_system' => true,
            ]);

            DB::commit();

            $this->command->info('Poultry-specific accounts created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error creating poultry accounts: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get or create a parent account
     */
    private function getOrCreateParentAccount(string $code, string $name, string $type): ChartOfAccount
    {
        return ChartOfAccount::firstOrCreate(
            ['account_code' => $code],
            [
                'name' => $name,
                'type' => $type,
                'sub_type' => $type,
                'description' => "Main {$name} account",
                'is_active' => true,
                'is_system' => true,
                'opening_balance' => 0,
                'current_balance' => 0,
            ]
        );
    }

    /**
     * Create an account
     */
    private function createAccount(array $data): ChartOfAccount
    {
        return ChartOfAccount::firstOrCreate(
            ['account_code' => $data['account_code']],
            array_merge([
                'is_active' => true,
                'opening_balance' => 0,
                'current_balance' => 0,
            ], $data)
        );
    }
}
