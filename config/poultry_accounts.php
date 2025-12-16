<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Poultry Account Mappings
    |--------------------------------------------------------------------------
    |
    | This configuration maps poultry transactions to specific chart of accounts.
    | These account codes correspond to the accounts created by PoultryAccountsSeeder.
    |
    */

    'accounts' => [
        
        // ASSET ACCOUNTS
        'assets' => [
            'live_birds_inventory' => '1211',
            'eggs_inventory' => '1212',
            'feed_inventory' => '1213',
            'medication_inventory' => '1214',
            'packaging_inventory' => '1215',
            'poultry_houses' => '1610',
            'poultry_equipment' => '1620',
        ],

        // INCOME ACCOUNTS
        'income' => [
            'egg_sales' => '4210',
            'live_bird_sales' => '4220',
            'processed_meat_sales' => '4230',
            'by_products' => '4240',
        ],

        // COST OF SALES / DIRECT COSTS
        'cost_of_sales' => [
            'chick_purchase' => '5210',
            'feed_cost' => '5220',
            'medication_cost' => '5230',
            'mortality_cost' => '5240',
        ],

        // OPERATING EXPENSES
        'operating_expenses' => [
            'labor' => '5310',
            'utilities' => '5320',
            'repairs_maintenance' => '5330',
            'cleaning_disinfection' => '5340',
            'depreciation' => '5350',
            'transport' => '5360',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Transaction Type Mappings
    |--------------------------------------------------------------------------
    |
    | Maps transaction types to debit and credit accounts
    |
    */

    'transaction_mappings' => [
        
        // BATCH CREATION
        'batch_created' => [
            'debit' => '1211', // Live Birds Inventory
            'credit' => '2100', // Accounts Payable (if on credit) or Cash
            'description' => 'Purchase of day-old chicks for Batch #{batch_number}',
        ],

        // FEED PURCHASE
        'feed_purchased' => [
            'debit' => '1213', // Feed Inventory
            'credit' => '2100', // Accounts Payable or Cash
            'description' => 'Purchase of poultry feed',
        ],

        // FEED ISSUANCE
        'feed_issued' => [
            'debit' => '5220', // Feed Cost
            'credit' => '1213', // Feed Inventory
            'description' => 'Feed issued to Batch #{batch_number}',
        ],

        // MEDICATION PURCHASE
        'medication_purchased' => [
            'debit' => '1214', // Medication Inventory
            'credit' => '2100', // Accounts Payable or Cash
            'description' => 'Purchase of medications/vaccines',
        ],

        // MEDICATION USAGE
        'medication_used' => [
            'debit' => '5230', // Medication Cost
            'credit' => '1214', // Medication Inventory
            'description' => 'Medication used for Batch #{batch_number}',
        ],

        // EGG COLLECTION
        'eggs_collected' => [
            'debit' => '1212', // Eggs Inventory
            'credit' => '1211', // Live Birds Inventory (production value transfer)
            'description' => 'Eggs collected from Batch #{batch_number}',
        ],

        // EGG SALES
        'eggs_sold' => [
            // Revenue recognition
            'revenue' => [
                'debit' => '1100', // Accounts Receivable or Cash
                'credit' => '4210', // Egg Sales Revenue
                'description' => 'Sale of eggs to {customer_name}',
            ],
            // COGS
            'cogs' => [
                'debit' => '5200', // Cost of Goods Sold
                'credit' => '1212', // Eggs Inventory
                'description' => 'Cost of eggs sold',
            ],
        ],

        // LIVE BIRD SALES
        'live_birds_sold' => [
            // Revenue
            'revenue' => [
                'debit' => '1100', // Accounts Receivable or Cash
                'credit' => '4220', // Live Bird Sales Revenue
                'description' => 'Sale of live birds to {customer_name}',
            ],
            // COGS
            'cogs' => [
                'debit' => '5200', // Cost of Goods Sold
                'credit' => '1211', // Live Birds Inventory
                'description' => 'Cost of live birds sold',
            ],
        ],

        // PAYMENT RECEIVED
        'payment_received' => [
            'debit' => '1000', // Cash/Bank
            'credit' => '1100', // Accounts Receivable
            'description' => 'Payment received from {customer_name} - Invoice {invoice_number}',
        ],

        // MORTALITY
        'mortality_recorded' => [
            'debit' => '5240', // Mortality Cost
            'credit' => '1211', // Live Birds Inventory
            'description' => 'Mortality of {count} birds in Batch #{batch_number}',
        ],

        // LABOR COST
        'labor_paid' => [
            'debit' => '5310', // Labor Cost - Poultry
            'credit' => '1000', // Cash/Bank
            'description' => 'Payment of wages for poultry workers',
        ],

        // UTILITIES
        'utilities_paid' => [
            'debit' => '5320', // Utilities - Poultry Houses
            'credit' => '1000', // Cash/Bank
            'description' => 'Payment of utilities for poultry operations',
        ],

        // DEPRECIATION
        'depreciation_recorded' => [
            'debit' => '5350', // Depreciation Expense
            'credit' => '1650', // Accumulated Depreciation
            'description' => 'Monthly depreciation of poultry assets',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cost Allocation Settings
    |--------------------------------------------------------------------------
    |
    | Settings for how costs are allocated to batches
    |
    */

    'cost_allocation' => [
        'methods' => [
            'feed' => 'actual', // direct/actual consumption
            'medication' => 'actual',
            'labor' => 'birds_ratio', // based on bird count
            'utilities' => 'house_ratio', // based on house occupancy
            'depreciation' => 'house_ratio',
            'overhead' => 'birds_ratio',
        ],

        'overhead_rate' => 0.15, // 15% overhead allocation
    ],

    /*
    |--------------------------------------------------------------------------
    | Valuation Methods
    |--------------------------------------------------------------------------
    |
    | Inventory valuation methods
    |
    */

    'valuation' => [
        'inventory_method' => 'weighted_average', // FIFO, LIFO, weighted_average
        'live_birds_unit' => 'per_bird',
        'eggs_unit' => 'per_dozen',
        'feed_unit' => 'per_kg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-posting Settings
    |--------------------------------------------------------------------------
    |
    | Control which transactions automatically post to GL
    |
    */

    'auto_posting' => [
        'enabled' => env('POULTRY_AUTO_POSTING', true),
        
        'post_on' => [
            'batch_created' => true,
            'feed_issued' => true,
            'medication_used' => true,
            'eggs_collected' => false, // manual at end of day
            'sales_recorded' => true,
            'payment_received' => true,
            'mortality_recorded' => true,
        ],

        'require_approval' => [
            'batch_created' => false,
            'large_transactions' => true, // transactions over threshold
            'reversals' => true,
        ],

        'approval_threshold' => env('POULTRY_APPROVAL_THRESHOLD', 100000), // KES
    ],

    /*
    |--------------------------------------------------------------------------
    | Financial Periods
    |--------------------------------------------------------------------------
    |
    | Settings for financial period management
    |
    */

    'periods' => [
        'close_period_on_batch_completion' => false,
        'batch_is_cost_center' => true,
        'farm_is_profit_center' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Reporting Settings
    |--------------------------------------------------------------------------
    |
    | Settings for financial reporting
    |
    */

    'reporting' => [
        'cost_per_kg_calculation' => 'total_cost_divided_by_live_weight',
        'profitability_by' => ['batch', 'farm', 'product_type'],
        'include_depreciation_in_batch_cost' => true,
        'allocate_overhead_to_batch' => true,
    ],
];
