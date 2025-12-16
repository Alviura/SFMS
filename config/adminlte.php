<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'KingSmart Farm',
    'title_prefix' => '',
    'title_postfix' => ' - Dairy Farm Management',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    |
    | Here you can allow or not the use of external google fonts. Disabling the
    | google fonts may be useful if your admin panel internet access is
    | restricted somehow.
    |
    | For detailed instructions you can look the google fonts section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo' => '<b>KingSmart</b>Farm',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'KingSmart Farm Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup an alternative logo to use on your login and register
    | screens. When disabled, the admin panel logo will be used instead.
    |
    | For detailed instructions you can look the auth logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    |
    | Here you can change the preloader animation configuration. Currently, two
    | modes are supported: 'fullscreen' for a fullscreen preloader animation
    | and 'cwrapper' to attach the preloader animation into the content-wrapper
    | element and avoid overlapping it with the sidebars and the top navbar.
    |
    | For detailed instructions you can look the preloader section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'KingSmart Farm Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => true,
    'usermenu_desc' => true,
    'usermenu_profile_url' => true,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => true,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => 'dashboard',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => 'profile',
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Asset Bundling option for the admin panel.
    | Currently, the next modes are supported: 'mix', 'vite' and 'vite_js_only'.
    | When using 'vite_js_only', it's expected that your CSS is imported using
    | JavaScript. Typically, in your application's 'resources/js/app.js' file.
    | If you are not using any of these, leave it as 'false'.
    |
    | For detailed instructions you can look the asset bundling section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'laravel_asset_bundling' => 'vite',
    'laravel_css_path' => 'resources/css/app.css',
    'laravel_js_path' => 'resources/js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
        // Navbar items:
        [
            'type'         => 'navbar-search',
            'text'         => 'search',
            'topnav_right' => true,
        ],
        [
            'type'         => 'fullscreen-widget',
            'topnav_right' => true,
        ],

        // Sidebar items:
        [
            'type' => 'sidebar-menu-search',
            'text' => 'search',
        ],
        [
            'text' => 'Inventory',
            'icon' => 'fas fa-fw fa-boxes',
            'submenu' => [
                [
                    'text' => 'Warehouses',
                    'url' => 'poultry/warehouses',
                    'icon' => 'fas fa-fw fa-warehouse',
                ],
                [
                    'text' => 'Feed Inventory',
                    'url' => 'poultry/feeds',
                    'icon' => 'fas fa-fw fa-wheat',
                ],
                [
                    'text' => 'Stock Management',
                    'url' => 'poultry/inventory',
                    'icon' => 'fas fa-fw fa-inventory',
                ],
            ],
        ],
        [
            'text' => 'Milk Production',
            'icon' => 'fas fa-fw fa-fill-drip',
            'submenu' => [
                [
                    'text' => 'Milk Records',
                    'url'  => 'milk-records',
                    'icon' => 'fas fa-fw fa-clipboard-list',
                ],
                [
                    'text' => 'Record Production',
                    'url'  => 'milk-records/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Milk Sales',
                    'url'  => 'milk-sales',
                    'icon' => 'fas fa-fw fa-money-bill',
                ],
                [
                    'text' => 'Milk Storage',
                    'url'  => 'milk-storage',
                    'icon' => 'fas fa-fw fa-database',
                ],
            ],
        ],
        [
            'text' => 'Health & Veterinary',
            'icon' => 'fas fa-fw fa-heartbeat',
            'submenu' => [
                [
                    'text' => 'Health Records',
                    'url'  => 'health-records',
                    'icon' => 'fas fa-fw fa-notes-medical',
                ],
                [
                    'text' => 'Treatments',
                    'url'  => 'health-records/create',
                    'icon' => 'fas fa-fw fa-first-aid',
                ],
                [
                    'text' => 'Vaccinations',
                    'url'  => 'vaccinations',
                    'icon' => 'fas fa-fw fa-syringe',
                ],
            ],
        ],
        [
            'text' => 'Reproduction',
            'icon' => 'fas fa-fw fa-venus-mars',
            'submenu' => [
                [
                    'text' => 'Inseminations',
                    'url'  => 'inseminations',
                    'icon' => 'fas fa-fw fa-syringe',
                ],
                [
                    'text' => 'Pregnancies',
                    'url'  => 'pregnancies',
                    'icon' => 'fas fa-fw fa-baby',
                ],
                [
                    'text' => 'Calvings',
                    'url'  => 'calvings',
                    'icon' => 'fas fa-fw fa-baby-carriage',
                ],
            ],
        ],
        [
            'text' => 'Dairy Procurement',
            'icon' => 'fas fa-fw fa-truck-loading',
            'submenu' => [
                [
                    'text' => 'Milk Suppliers',
                    'url'  => 'milk-suppliers',
                    'icon' => 'fas fa-fw fa-users',
                ],
                [
                    'text' => 'Milk Collections',
                    'url'  => 'milk-collections',
                    'icon' => 'fas fa-fw fa-truck-pickup',
                ],
                [
                    'text' => 'Supplier Payments',
                    'url'  => 'supplier-payments',
                    'icon' => 'fas fa-fw fa-money-bill',
                ],
            ],
        ],
        
        ['header' => 'POULTRY FARM MANAGEMENT'],
        [
            'text' => 'Poultry Dashboard',
            'url'  => 'poultry',
            'icon' => 'fas fa-fw fa-egg',
        ],
        [
            'text' => 'Farm Setup',
            'icon' => 'fas fa-fw fa-warehouse',
            'submenu' => [
                [
                    'text' => 'Poultry Farms',
                    'url'  => 'poultry/farms',
                    'icon' => 'fas fa-fw fa-building',
                ],
                [
                    'text' => 'Houses/Pens',
                    'url'  => 'poultry/houses',
                    'icon' => 'fas fa-fw fa-home',
                ],
                [
                    'text' => 'Production Cycles',
                    'url'  => 'poultry/cycles',
                    'icon' => 'fas fa-fw fa-sync',
                ],
            ],
        ],
        [
            'text' => 'Batch Management',
            'icon' => 'fas fa-fw fa-layer-group',
            'submenu' => [
                [
                    'text' => 'Active Batches',
                    'url'  => 'poultry/batches',
                    'icon' => 'fas fa-fw fa-dove',
                ],
                [
                    'text' => 'Create New Batch',
                    'url'  => 'poultry/batches/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Harvest Records',
                    'url'  => 'poultry/harvests',
                    'icon' => 'fas fa-fw fa-check-circle',
                ],
            ],
        ],
        [
            'text' => 'Daily Operations',
            'icon' => 'fas fa-fw fa-clipboard-list',
            'submenu' => [
                [
                    'text' => 'Production Records',
                    'url'  => 'poultry/production-records',
                    'icon' => 'fas fa-fw fa-chart-line',
                ],
                [
                    'text' => 'Egg Collections',
                    'url'  => 'poultry/egg-collections',
                    'icon' => 'fas fa-fw fa-egg',
                ],
                [
                    'text' => 'Feed Issuance',
                    'url'  => 'poultry/feed-issuances',
                    'icon' => 'fas fa-fw fa-seedling',
                ],
            ],
        ],
        [
            'text' => 'Health Management',
            'icon' => 'fas fa-fw fa-heartbeat',
            'submenu' => [
                [
                    'text' => 'Health Records',
                    'url'  => 'poultry/health-records',
                    'icon' => 'fas fa-fw fa-notes-medical',
                ],
                [
                    'text' => 'Vaccination Schedule',
                    'url'  => 'poultry/vaccination-schedules',
                    'icon' => 'fas fa-fw fa-syringe',
                ],
            ],
        ],
        [
            'text' => 'Inventory',
            'icon' => 'fas fa-fw fa-boxes',
            'submenu' => [
                [
                    'text' => 'Feed Inventory',
                    'url'  => 'poultry/feeds',
                    'icon' => 'fas fa-fw fa-wheat',
                ],
                [
                    'text' => 'Warehouses',
                    'url'  => 'poultry/warehouses',
                    'icon' => 'fas fa-fw fa-warehouse',
                ],
                [
                    'text' => 'Stock Management',
                    'url'  => 'poultry/inventory',
                    'icon' => 'fas fa-fw fa-inventory',
                ],
            ],
        ],
        [
            'text' => 'Sales & Distribution',
            'icon' => 'fas fa-fw fa-shopping-cart',
            'submenu' => [
                [
                    'text' => 'Customers',
                    'url'  => 'poultry/customers',
                    'icon' => 'fas fa-fw fa-users',
                ],
                [
                    'text' => 'Orders',
                    'url'  => 'poultry/orders',
                    'icon' => 'fas fa-fw fa-file-invoice',
                ],
                [
                    'text' => 'Invoices',
                    'url'  => 'poultry/invoices',
                    'icon' => 'fas fa-fw fa-file-invoice-dollar',
                ],
                [
                    'text' => 'Payments',
                    'url'  => 'poultry/payments',
                    'icon' => 'fas fa-fw fa-money-bill-wave',
                ],
            ],
        ],
        [
            'text' => 'Cost Management',
            'icon' => 'fas fa-fw fa-calculator',
            'submenu' => [
                [
                    'text' => 'Batch Costs',
                    'url'  => 'poultry/batch-costs',
                    'icon' => 'fas fa-fw fa-dollar-sign',
                ],
                [
                    'text' => 'Profitability Analysis',
                    'url'  => 'poultry/reports/profitability',
                    'icon' => 'fas fa-fw fa-chart-pie',
                ],
            ],
        ],
        [
            'text' => 'Financial Reports',
            'icon' => 'fas fa-fw fa-file-invoice-dollar',
            'submenu' => [
                [
                    'text' => 'Reports Dashboard',
                    'url'  => 'poultry/reports/financial',
                    'icon' => 'fas fa-fw fa-th-large',
                ],
                [
                    'text' => 'Trial Balance',
                    'url'  => 'poultry/reports/trial-balance',
                    'icon' => 'fas fa-fw fa-balance-scale',
                ],
                [
                    'text' => 'Income Statement',
                    'url'  => 'poultry/reports/income-statement',
                    'icon' => 'fas fa-fw fa-chart-line',
                ],
                [
                    'text' => 'Balance Sheet',
                    'url'  => 'poultry/reports/balance-sheet',
                    'icon' => 'fas fa-fw fa-chart-pie',
                ],
                [
                    'text' => 'Cash Flow Statement',
                    'url'  => 'poultry/reports/cash-flow',
                    'icon' => 'fas fa-fw fa-money-bill-wave',
                ],
            ],
        ],
        [
            'text' => 'Analytics',
            'icon' => 'fas fa-fw fa-chart-line',
            'submenu' => [
                [
                    'text' => 'Analytics Dashboard',
                    'url'  => 'poultry/analytics',
                    'icon' => 'fas fa-fw fa-th-large',
                ],
                [
                    'text' => 'Production Analytics',
                    'url'  => 'poultry/analytics/production',
                    'icon' => 'fas fa-fw fa-industry',
                ],
                [
                    'text' => 'Sales Analytics',
                    'url'  => 'poultry/analytics/sales',
                    'icon' => 'fas fa-fw fa-shopping-cart',
                ],
                [
                    'text' => 'Financial KPIs',
                    'url'  => 'poultry/analytics/financial',
                    'icon' => 'fas fa-fw fa-dollar-sign',
                ],
            ],
        ],
        [
            'text' => 'Poultry Staff',
            'url'  => 'poultry/staff',
            'icon' => 'fas fa-fw fa-user-tie',
        ],
        
        ['header' => 'CROP & FIELD MANAGEMENT'],
        [
            'text' => 'Fields Management',
            'icon' => 'fas fa-fw fa-map-marked-alt',
            'submenu' => [
                [
                    'text' => 'All Fields',
                    'url' => 'fields',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Add New Field',
                    'url' => 'fields/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Field Equipment',
                    'url' => 'field-equipment',
                    'icon' => 'fas fa-fw fa-tractor',
                ],
            ],
        ],
        [
            'text' => 'Crop Production',
            'icon' => 'fas fa-fw fa-seedling',
            'submenu' => [
                [
                    'text' => 'Crops',
                    'url' => 'crops',
                    'icon' => 'fas fa-fw fa-spa',
                ],
                [
                    'text' => 'Crop Plantings',
                    'url' => 'crop-plantings',
                    'icon' => 'fas fa-fw fa-leaf',
                ],
                [
                    'text' => 'Field Activities',
                    'url' => 'field-activities',
                    'icon' => 'fas fa-fw fa-tasks',
                ],
                [
                    'text' => 'Harvests',
                    'url' => 'field-harvests',
                    'icon' => 'fas fa-fw fa-cut',
                ],
            ],
        ],
        [
            'text' => 'Feed Inventory',
            'icon' => 'fas fa-fw fa-boxes',
            'submenu' => [
                [
                    'text' => 'All Feed Stock',
                    'url' => 'feeds',
                    'icon' => 'fas fa-fw fa-warehouse',
                ],
                [
                    'text' => 'Add New Feed',
                    'url' => 'feeds/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Feeding Records',
                    'url' => 'feeding-records',
                    'icon' => 'fas fa-fw fa-clipboard-list',
                ],
            ],
        ],
        
        ['header' => 'HUMAN RESOURCES'],
        [
            'text' => 'Employee Management',
            'icon' => 'fas fa-fw fa-users',
            'submenu' => [
                [
                    'text' => 'All Employees',
                    'url' => 'employees',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Add New Employee',
                    'url' => 'employees/create',
                    'icon' => 'fas fa-fw fa-user-plus',
                ],
                [
                    'text' => 'Attendance',
                    'url' => 'employee-attendances',
                    'icon' => 'fas fa-fw fa-calendar-check',
                ],
                [
                    'text' => 'Payroll',
                    'url' => 'employee-payrolls',
                    'icon' => 'fas fa-fw fa-money-check-alt',
                ],
            ],
        ],
        [
            'text' => 'Tasks & Training',
            'icon' => 'fas fa-fw fa-tasks',
            'submenu' => [
                [
                    'text' => 'Task Assignment',
                    'url' => 'employee-tasks',
                    'icon' => 'fas fa-fw fa-clipboard-list',
                ],
                [
                    'text' => 'Training Records',
                    'url' => 'employee-trainings',
                    'icon' => 'fas fa-fw fa-graduation-cap',
                ],
            ],
        ],
        
        ['header' => 'VEHICLE & EQUIPMENT'],
        [
            'text' => 'Vehicle Management',
            'icon' => 'fas fa-fw fa-truck',
            'submenu' => [
                [
                    'text' => 'All Vehicles',
                    'url' => 'vehicles',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Add New Vehicle',
                    'url' => 'vehicles/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Fuel Logs',
                    'url' => 'vehicle-fuel-logs',
                    'icon' => 'fas fa-fw fa-gas-pump',
                ],
                [
                    'text' => 'Maintenance',
                    'url' => 'vehicle-maintenance-logs',
                    'icon' => 'fas fa-fw fa-tools',
                ],
                [
                    'text' => 'Milk Transportation',
                    'url' => 'milk-transportations',
                    'icon' => 'fas fa-fw fa-route',
                ],
            ],
        ],
        
        ['header' => 'FINANCIAL MANAGEMENT'],
        [
            'text' => 'Accounting',
            'icon' => 'fas fa-fw fa-calculator',
            'submenu' => [
                [
                    'text' => 'Chart of Accounts',
                    'url' => 'chart-of-accounts',
                    'icon' => 'fas fa-fw fa-list-ol',
                ],
                [
                    'text' => 'Journal Entries',
                    'url' => 'journals',
                    'icon' => 'fas fa-fw fa-book',
                ],
                [
                    'text' => 'General Ledger',
                    'url' => 'ledgers',
                    'icon' => 'fas fa-fw fa-file-invoice',
                ],
                [
                    'text' => 'Financial Statements',
                    'url' => 'financial-statements',
                    'icon' => 'fas fa-fw fa-file-contract',
                ],
            ],
        ],
        [
            'text' => 'Budgeting',
            'icon' => 'fas fa-fw fa-piggy-bank',
            'submenu' => [
                [
                    'text' => 'All Budgets',
                    'url' => 'budgets',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Create Budget',
                    'url' => 'budgets/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Budget Items',
                    'url' => 'budget-items',
                    'icon' => 'fas fa-fw fa-list-alt',
                ],
            ],
        ],
        [
            'text' => 'Asset Management',
            'icon' => 'fas fa-fw fa-building',
            'submenu' => [
                [
                    'text' => 'Asset Categories',
                    'url' => 'asset-categories',
                    'icon' => 'fas fa-fw fa-tags',
                ],
                [
                    'text' => 'All Assets',
                    'url' => 'assets',
                    'icon' => 'fas fa-fw fa-cubes',
                ],
                [
                    'text' => 'Add New Asset',
                    'url' => 'assets/create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
                [
                    'text' => 'Depreciation',
                    'url' => 'asset-depreciations',
                    'icon' => 'fas fa-fw fa-chart-line',
                ],
                [
                    'text' => 'Maintenance',
                    'url' => 'asset-maintenance',
                    'icon' => 'fas fa-fw fa-wrench',
                ],
            ],
        ],
        
        ['header' => 'REPORTS & ANALYTICS', 'can' => ['admin', 'farm_manager', 'accountant']],
        [
            'text' => 'Milk Production',
            'url' => 'reports/milk-production',
            'icon' => 'fas fa-fw fa-chart-line',
            'can' => ['admin', 'farm_manager'],
        ],
        [
            'text' => 'Cow Performance',
            'url' => 'reports/cow-performance',
            'icon' => 'fas fa-fw fa-chart-bar',
            'can' => ['admin', 'farm_manager', 'veterinarian'],
        ],
        [
            'text' => 'Health & Treatment',
            'url' => 'reports/health-treatment',
            'icon' => 'fas fa-fw fa-heartbeat',
            'can' => ['admin', 'farm_manager', 'veterinarian'],
        ],
        [
            'text' => 'Reproduction',
            'url' => 'reports/reproduction',
            'icon' => 'fas fa-fw fa-venus-mars',
            'can' => ['admin', 'farm_manager', 'veterinarian'],
        ],
        [
            'text' => 'Feed Efficiency',
            'url' => 'reports/feed-efficiency',
            'icon' => 'fas fa-fw fa-balance-scale',
            'can' => ['admin', 'farm_manager'],
        ],
        [
            'text' => 'Financial Reports',
            'url' => 'reports/financial',
            'icon' => 'fas fa-fw fa-file-invoice-dollar',
            'can' => ['admin', 'accountant'],
        ],
        
        // System Settings
        ['header' => 'SYSTEM SETTINGS', 'can' => ['admin']],
        [
            'text' => 'User Management',
            'icon' => 'fas fa-fw fa-users-cog',
            'can' => ['admin'],
            'submenu' => [
                [
                    'text' => 'All Users',
                    'url' => 'users',
                    'icon' => 'fas fa-fw fa-user-friends',
                ],
                [
                    'text' => 'Add New User',
                    'url' => 'users/create',
                    'icon' => 'fas fa-fw fa-user-plus',
                ],
                [
                    'text' => 'Activity Logs',
                    'url' => 'activity-logs',
                    'icon' => 'fas fa-fw fa-history',
                ],
            ],
        ],
        [
            'text' => 'System Configuration',
            'url' => 'settings',
            'icon' => 'fas fa-fw fa-cogs',
            'can' => ['admin'],
        ],
        [
            'text' => 'Backup & Restore',
            'url' => 'backups',
            'icon' => 'fas fa-fw fa-database',
            'can' => ['admin'],
        ],
        
        // User Account
        ['header' => 'ACCOUNT'],
        [
            'text' => 'Profile',
            'url' => 'profile',
            'icon' => 'fas fa-fw fa-user',
        ],
        [
            'text' => 'Change Password',
            'url' => 'change-password',
            'icon' => 'fas fa-fw fa-lock',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [],
        ],
        'Select2' => [
            'active' => true,
            'files' => [],
        ],
        'Chartjs' => [
            'active' => true,
            'files' => [],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [],
        ],
        'Pace' => [
            'active' => true,
            'files' => [],
        ],
    ],
];
