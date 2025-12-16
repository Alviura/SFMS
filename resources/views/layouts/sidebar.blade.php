{{-- Professional Modern Farm Management Sidebar --}}
<aside class="main-sidebar sidebar-dark-primary elevation-2" id="professional-sidebar">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('vendor/adminlte/dist/img/AdminLTELogo.png') }}" 
             alt="Zealot Agriworks" 
             class="brand-image img-circle elevation-2" 
             style="opacity: .9">
        <span class="brand-text font-weight-bold">D&P Smart Farm</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar enhanced-sidebar">
        <!-- Enhanced User Panel 
        <div class="user-panel mt-3 pb-3 mb-3 d-flex enhanced-user-panel">
            <div class="image user-avatar">
                <img src="{{ auth()->user()->avatar ? asset('storage/avatars/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                     class="img-circle elevation-3 hover-glow" 
                     alt="User Image">
                <div class="online-indicator"></div>
            </div>
            <div class="info user-info">
                <a href="{{ route('profile.index') }}" class="d-block user-name">
                    {{ Auth::user()->name }}
                    <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                </a>
                <div class="user-role">
                    <span class="role-badge role-{{ Auth::user()->role }}">
                        <i class="fas fa-shield-alt mr-1"></i>
                        {{ Auth::user()->getRoleDisplayName() }}
                    </span>
                </div>
                <small class="text-success user-status">
                    <i class="fas fa-circle text-success mr-1 pulse-dot"></i>
                    Online
                </small>
            </div>
        </div>
-->
        <!-- Dashboard Switcher -->
        @php
            $activeDashboard = session('active_dashboard', 'dairy');
        @endphp
        <div class="dashboard-switcher-container mb-3">
            <div class="switcher-label text-center text-white-50 text-xs mb-2">
                <i class="fas fa-exchange-alt mr-1"></i> SWITCH DASHBOARD
            </div>
            <div class="btn-group btn-group-toggle w-100 px-3" data-toggle="buttons">
                <label class="btn btn-switcher {{ $activeDashboard === 'dairy' ? 'active' : '' }}" 
                       onclick="switchDashboard('dairy')">
                    <input type="radio" name="dashboard" id="dairy-dashboard" {{ $activeDashboard === 'dairy' ? 'checked' : '' }}>
                    <i class="fas fa-cow mr-1"></i>
                    <span>Dairy</span>
                </label>
                <label class="btn btn-switcher {{ $activeDashboard === 'poultry' ? 'active' : '' }}"
                       onclick="switchDashboard('poultry')">
                    <input type="radio" name="dashboard" id="poultry-dashboard" {{ $activeDashboard === 'poultry' ? 'checked' : '' }}>
                    <i class="fas fa-egg mr-1"></i>
                    <span>Poultry</span>
                </label>
            </div>
        </div>

        <!-- Enhanced Search Form -->
        <div class="form-inline search-container">
            <div class="input-group enhanced-search" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar search-input" 
                       type="search" 
                       placeholder="Search menu..." 
                       aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar search-btn">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Live Statistics Bar -->
        <div class="live-stats mt-3 mb-3">
            <div class="stats-container">
                @if($activeDashboard === 'dairy')
                    @if(Auth::user()->canAccessMilk())
                    <div class="stat-item">
                        <div class="stat-icon bg-success">
                            <i class="fas fa-tint"></i>
                        </div>
                        <div class="stat-content">
                            @php
                                $todayMilk = \App\Models\MilkRecord::whereDate('record_date', today())->sum('quantity');
                            @endphp
                            <span class="stat-value" id="live-milk">{{ number_format($todayMilk, 0) }}L</span>
                            <span class="stat-label">Today's Milk</span>
                        </div>
                    </div>
                    @endif
                    <div class="stat-item">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-content">
                            @php
                                $dairyAlerts = \App\Models\HealthRecord::whereIn('status', ['pending', 'in_progress'])->count() + 
                                             \App\Models\Feed::where('current_quantity', '<=', 100)->count();
                            @endphp
                            <span class="stat-value">{{ $dairyAlerts }}</span>
                            <span class="stat-label">Dairy Alerts</span>
                        </div>
                    </div>
                @else
                    {{-- Poultry Dashboard Stats --}}
                    <div class="stat-item">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-egg"></i>
                        </div>
                        <div class="stat-content">
                            @php
                                $todayEggs = \App\Models\EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected');
                            @endphp
                            <span class="stat-value">{{ number_format($todayEggs, 0) }}</span>
                            <span class="stat-label">Today's Eggs</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon bg-info">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="stat-content">
                            @php
                                $activeBatches = \App\Models\PoultryBatch::where('status', 'active')->count();
                            @endphp
                            <span class="stat-value">{{ $activeBatches }}</span>
                            <span class="stat-label">Active Batches</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Enhanced Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column enhanced-nav" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Dashboard -->
                <li class="nav-item dashboard-item">
                    @if($activeDashboard === 'dairy')
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} enhanced-nav-link">
                            <div class="nav-icon-container">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <div class="icon-background"></div>
                            </div>
                            <p class="nav-text">
                                Dairy Dashboard
                                <span class="nav-badge badge badge-success">Live</span>
                            </p>
                            <div class="nav-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('poultry.dashboard') }}" class="nav-link {{ request()->routeIs('poultry.dashboard') ? 'active' : '' }} enhanced-nav-link">
                            <div class="nav-icon-container">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <div class="icon-background"></div>
                            </div>
                            <p class="nav-text">
                                Poultry Dashboard
                                <span class="nav-badge badge badge-warning">Live</span>
                            </p>
                            <div class="nav-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </a>
                    @endif
                </li>

                <!-- Livestock Management (Dairy Dashboard Only) -->
                @if($activeDashboard === 'dairy' && Auth::user()->canAccessLivestock())
                <li class="nav-item enhanced-nav-item {{ request()->is('livestock*') || request()->is('cows*') || request()->is('health*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') || request()->is('weight*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('livestock*') || request()->is('cows*') || request()->is('health*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') || request()->is('weight*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-cow"></i>
                            <div class="icon-background bg-primary"></div>
                        </div>
                        <p class="nav-text">
                            Livestock Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                            <span class="nav-badge badge badge-primary">{{ \App\Models\Cow::count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('cows.index') }}" class="nav-link {{ request()->routeIs('cows.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Cattle Management</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                        <li class="nav-item">
                            <a href="{{ route('health-records.index') }}" class="nav-link {{ request()->routeIs('health-records.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Health Records
                                    @php $activeHealthIssues = \App\Models\HealthRecord::whereIn('status', ['pending', 'in_progress'])->count(); @endphp
                                    @if($activeHealthIssues > 0)
                                        <span class="badge badge-danger badge-sm">{{ $activeHealthIssues }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vaccinations.index') }}" class="nav-link {{ request()->routeIs('vaccinations.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Vaccinations</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('inseminations.index') }}" class="nav-link {{ request()->routeIs('inseminations.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Breeding & AI</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('calvings.index') }}" class="nav-link {{ request()->routeIs('calvings.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Calvings</p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('weight-records.index') }}" class="nav-link {{ request()->routeIs('weight-records.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Weight Records</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Milk Management (Dairy Dashboard Only) -->
                @if($activeDashboard === 'dairy' && Auth::user()->canAccessMilk())
                <li class="nav-item enhanced-nav-item {{ request()->is('milk*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('milk*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-tint"></i>
                            <div class="icon-background bg-success"></div>
                        </div>
                        <p class="nav-text">
                            Milk Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                            @php 
                                $totalMilkVolume = \App\Models\MilkRecord::sum('quantity');
                            @endphp
                            <span class="nav-badge badge badge-success">{{ number_format($totalMilkVolume, 0) }}L</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('milk-records.records.index') }}" class="nav-link {{ request()->routeIs('milk-records.records.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Production Records</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-records.analytics') }}" class="nav-link {{ request()->routeIs('milk-records.analytics') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Analytics & Trends
                                    <span class="badge badge-info badge-sm">New</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-storage.storage.index') }}" class="nav-link {{ request()->routeIs('milk-storage.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Storage Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-dispatches.dispatches.index') }}" class="nav-link {{ request()->routeIs('milk-dispatches.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Dispatches</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                        <li class="nav-item">
                            <a href="{{ route('milk-suppliers.suppliers.index') }}" class="nav-link {{ request()->routeIs('milk-suppliers.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Suppliers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-collections.collections.index') }}" class="nav-link {{ request()->routeIs('milk-collections.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Collections</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-transportations.transportations.index') }}" class="nav-link {{ request()->routeIs('milk-transportations.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Transportation</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Feed Management (Dairy Dashboard Only) -->
                @if($activeDashboard === 'dairy' && Auth::user()->canAccessFeed())
                <li class="nav-item enhanced-nav-item {{ request()->is('feeds*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('feeds*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-seedling"></i>
                            <div class="icon-background bg-warning"></div>
                        </div>
                        <p class="nav-text">
                            Feed Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                            @php 
                                $lowStockFeeds = \App\Models\Feed::where('current_quantity', '<=', 100)->count();
                            @endphp
                            @if($lowStockFeeds > 0)
                                <span class="nav-badge badge badge-warning">{{ $lowStockFeeds }} Low</span>
                            @endif
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ url('feeds') }}" class="nav-link {{ request()->is('feeds*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Feed Inventory</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('feeding-records.index') }}" class="nav-link {{ request()->routeIs('feeding-records.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Feeding Records</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Poultry Section (Poultry Dashboard Only) -->
                @if($activeDashboard === 'poultry')
                @php 
                    $activeBatches = \App\Models\PoultryBatch::where('status', 'active')->count();
                @endphp
                
                <!-- Section Divider -->
                <li class="nav-header enhanced-header">
                    <i class="fas fa-egg mr-2"></i>
                    POULTRY OPERATIONS
                </li>

                <!-- Farm Setup & Infrastructure -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/farms*') || request()->is('poultry/houses*') || request()->is('poultry/cycles*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/farms*') || request()->is('poultry/houses*') || request()->is('poultry/cycles*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-warehouse"></i>
                            <div class="icon-background bg-primary"></div>
                        </div>
                        <p class="nav-text">
                            Farm Setup
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.farms.index') }}" class="nav-link {{ request()->routeIs('poultry.farms.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Poultry Farms</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.houses.index') }}" class="nav-link {{ request()->routeIs('poultry.houses.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Houses/Pens</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.cycles.index') }}" class="nav-link {{ request()->routeIs('poultry.cycles.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Production Cycles</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Batch & Production Management -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/batches*') || request()->is('poultry/production-records*') || request()->is('poultry/harvests*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/batches*') || request()->is('poultry/production-records*') || request()->is('poultry/harvests*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-layer-group"></i>
                            <div class="icon-background bg-success"></div>
                        </div>
                        <p class="nav-text">
                            Batch & Production
                            <i class="right fas fa-angle-left nav-expand"></i>
                            <span class="nav-badge badge badge-success">{{ $activeBatches }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.batches.index') }}" class="nav-link {{ request()->routeIs('poultry.batches.index') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Active Batches
                                    <span class="badge badge-success badge-sm">{{ $activeBatches }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.batches.create') }}" class="nav-link {{ request()->routeIs('poultry.batches.create') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Create New Batch</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.production-records.index') }}" class="nav-link {{ request()->routeIs('poultry.production-records.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Production Records</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.harvests.index') }}" class="nav-link {{ request()->routeIs('poultry.harvests.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Harvest Records</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Egg Collection & Feed -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/egg-collections*') || request()->is('poultry/feed-issuances*') || request()->is('poultry/feeds*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/egg-collections*') || request()->is('poultry/feed-issuances*') || request()->is('poultry/feeds*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-egg"></i>
                            <div class="icon-background bg-warning"></div>
                        </div>
                        <p class="nav-text">
                            Daily Operations
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.egg-collections.index') }}" class="nav-link {{ request()->routeIs('poultry.egg-collections.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Egg Collections</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.feed-issuances.index') }}" class="nav-link {{ request()->routeIs('poultry.feed-issuances.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Feed Issuance</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.feeds.index') }}" class="nav-link {{ request()->routeIs('poultry.feeds.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Feed Inventory</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Health & Vaccination -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/health-records*') || request()->is('poultry/vaccination-schedules*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/health-records*') || request()->is('poultry/vaccination-schedules*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-heartbeat"></i>
                            <div class="icon-background bg-danger"></div>
                        </div>
                        <p class="nav-text">
                            Health Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.health-records.index') }}" class="nav-link {{ request()->routeIs('poultry.health-records.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Health Records</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.vaccination-schedules.index') }}" class="nav-link {{ request()->routeIs('poultry.vaccination-schedules.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Vaccination Schedule</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Inventory & Warehouse -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/inventory*') || request()->is('poultry/warehouses*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/inventory*') || request()->is('poultry/warehouses*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-boxes"></i>
                            <div class="icon-background bg-info"></div>
                        </div>
                        <p class="nav-text">
                            Inventory & Storage
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.inventory.index') }}" class="nav-link {{ request()->routeIs('poultry.inventory.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Stock Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.warehouses.index') }}" class="nav-link {{ request()->routeIs('poultry.warehouses.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Warehouses</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Sales & Distribution -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/customers*') || request()->is('poultry/orders*') || request()->is('poultry/invoices*') || request()->is('poultry/payments*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/customers*') || request()->is('poultry/orders*') || request()->is('poultry/invoices*') || request()->is('poultry/payments*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <div class="icon-background bg-success"></div>
                        </div>
                        <p class="nav-text">
                            Sales & Orders
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.customers.index') }}" class="nav-link {{ request()->routeIs('poultry.customers.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Customers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.orders.index') }}" class="nav-link {{ request()->routeIs('poultry.orders.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.invoices.index') }}" class="nav-link {{ request()->routeIs('poultry.invoices.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Invoices</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.payments.index') }}" class="nav-link {{ request()->routeIs('poultry.payments.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Payments</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Financial Tracking -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/batch-costs*') || request()->is('poultry/profitability*') || request()->is('poultry/reports*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/batch-costs*') || request()->is('poultry/profitability*') || request()->is('poultry/reports*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <div class="icon-background bg-warning"></div>
                        </div>
                        <p class="nav-text">
                            Financial Tracking
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.batch-costs.index') }}" class="nav-link {{ request()->routeIs('poultry.batch-costs.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Batch Costs</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.profitability.index') }}" class="nav-link {{ request()->routeIs('poultry.profitability.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Profitability Analysis</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.reports.financial.index') }}" class="nav-link {{ request()->routeIs('poultry.reports.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Financial Reports</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Analytics & Insights -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/analytics*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/analytics*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <div class="icon-background bg-info"></div>
                        </div>
                        <p class="nav-text">
                            Analytics & Insights
                            <i class="right fas fa-angle-left nav-expand"></i>
                            <span class="nav-badge badge badge-info">New</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.analytics.index') }}" class="nav-link {{ request()->routeIs('poultry.analytics.index') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Analytics Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.analytics.production.index') }}" class="nav-link {{ request()->routeIs('poultry.analytics.production.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Production Analytics</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('poultry.analytics.sales') }}" class="nav-link {{ request()->routeIs('poultry.analytics.sales') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Sales Analytics</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Staff Management -->
                <li class="nav-item enhanced-nav-item {{ request()->is('poultry/staff*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('poultry/staff*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <div class="icon-background bg-secondary"></div>
                        </div>
                        <p class="nav-text">
                            Staff Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('poultry.staff.index') }}" class="nav-link {{ request()->routeIs('poultry.staff.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Staff Assignments</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Human Resources -->
                @if(Auth::user()->canAccessHR())
                <li class="nav-item enhanced-nav-item {{ request()->is('employees*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('employees*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-users"></i>
                            <div class="icon-background bg-info"></div>
                        </div>
                        <p class="nav-text">
                            Human Resources
                            <i class="right fas fa-angle-left nav-expand"></i>
                            <span class="nav-badge badge badge-info">{{ \App\Models\Employee::active()->count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ url('employees') }}" class="nav-link {{ request()->is('employees*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Employee Registry</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee-attendances.index') }}" class="nav-link {{ request()->routeIs('employee-attendances.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Attendance</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee-tasks.index') }}" class="nav-link {{ request()->routeIs('employee-tasks.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Task Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee-trainings.index') }}" class="nav-link {{ request()->routeIs('employee-trainings.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Training & Development</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                        <li class="nav-item">
                            <a href="{{ route('employee-payrolls.index') }}" class="nav-link {{ request()->routeIs('employee-payrolls.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Payroll Management</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Agricultural Operations (Dairy Dashboard Only) -->
                @if($activeDashboard === 'dairy' && Auth::user()->canAccessAgriculture())
                <li class="nav-item enhanced-nav-item {{ request()->is('farming*') || request()->is('fields*') || request()->is('crops*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('farming*') || request()->is('fields*') || request()->is('crops*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-leaf"></i>
                            <div class="icon-background bg-success"></div>
                        </div>
                        <p class="nav-text">
                            Agricultural Operations
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('fields.index') }}" class="nav-link {{ request()->routeIs('fields.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Field Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('crops.index') }}" class="nav-link {{ request()->routeIs('crops.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Crop Planning</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('crop-plantings.index') }}" class="nav-link {{ request()->routeIs('crop-plantings.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Plantings</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('field-activities.index') }}" class="nav-link {{ request()->routeIs('field-activities.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Field Activities</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('field-harvests.index') }}" class="nav-link {{ request()->routeIs('field-harvests.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Harvest Records</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Fleet Management (Dairy Dashboard Only) -->
                @if($activeDashboard === 'dairy' && Auth::user()->canAccessFleet())
                <li class="nav-item enhanced-nav-item {{ request()->is('vehicles*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('vehicles*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-truck"></i>
                            <div class="icon-background bg-primary"></div>
                        </div>
                        <p class="nav-text">
                            Fleet Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                            <span class="nav-badge badge badge-primary">{{ \App\Models\Vehicle::count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ url('vehicles') }}" class="nav-link {{ request()->is('vehicles*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Vehicle Registry</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vehicle-fuel-logs.index') }}" class="nav-link {{ request()->routeIs('vehicle-fuel-logs.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Fuel Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vehicle-maintenance-logs.index') }}" class="nav-link {{ request()->routeIs('vehicle-maintenance-logs.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Maintenance Logs</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Financial Management -->
                @if(Auth::user()->canAccessFinance())
                <li class="nav-item enhanced-nav-item {{ request()->is('finance*') || request()->is('chart-*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('budgets*') || request()->is('financial*') || request()->is('assets*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('finance*') || request()->is('chart-*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('budgets*') || request()->is('financial*') || request()->is('assets*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-coins"></i>
                            <div class="icon-background bg-warning"></div>
                        </div>
                        <p class="nav-text">
                            Financial Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('chart-of-accounts.index') }}" class="nav-link {{ request()->routeIs('chart-of-accounts.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Chart of Accounts</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('journals.index') }}" class="nav-link {{ request()->routeIs('journals.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Journal Entries</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('ledgers.index') }}" class="nav-link {{ request()->routeIs('ledgers.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>General Ledger</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('budgets.index') }}" class="nav-link {{ request()->routeIs('budgets.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Budget Planning</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('financial-statements.index') }}" class="nav-link {{ request()->routeIs('financial-statements.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Financial Statements</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('assets.index') }}" class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Asset Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('asset-categories.index') }}" class="nav-link {{ request()->routeIs('asset-categories.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Asset Categories</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Insurance Management -->
                @if(Auth::user()->canAccessInsurance())
                <li class="nav-item enhanced-nav-item {{ request()->is('insurance*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('insurance*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-shield-alt"></i>
                            <div class="icon-background bg-info"></div>
                        </div>
                        <p class="nav-text">
                            Insurance Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('insurance-providers.index') }}" class="nav-link {{ request()->routeIs('insurance-providers.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Insurance Providers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('insurance-policies.index') }}" class="nav-link {{ request()->routeIs('insurance-policies.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Policy Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('insurance-claims.index') }}" class="nav-link {{ request()->routeIs('insurance-claims.*') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Claims Management</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Section Divider -->
                <li class="nav-header enhanced-header">
                    <i class="fas fa-chart-line mr-2"></i>
                    ANALYTICS & REPORTING
                </li>

                <!-- Reports & Analytics -->
                <li class="nav-item enhanced-nav-item {{ request()->is('reports*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('reports*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <div class="icon-background bg-success"></div>
                        </div>
                        <p class="nav-text">
                            Reports & Analytics
                            <i class="right fas fa-angle-left nav-expand"></i>
                            <span class="nav-badge badge badge-success">Hot</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                        <li class="nav-item">
                            <a href="{{ route('reports.farm') }}" class="nav-link {{ request()->routeIs('reports.farm') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Farm Overview</p>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                        <li class="nav-item">
                            <a href="{{ route('reports.milk') }}" class="nav-link {{ request()->routeIs('reports.milk') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Milk Production</p>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                        <li class="nav-item">
                            <a href="{{ route('reports.health') }}" class="nav-link {{ request()->routeIs('reports.health') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Health & Veterinary</p>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                        <li class="nav-item">
                            <a href="{{ route('reports.financial') }}" class="nav-link {{ request()->routeIs('reports.financial') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Financial Reports</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>

                <!-- Help Center -->
                <li class="nav-item enhanced-nav-item">
                    <a href="{{ route('help-center.index') }}" class="nav-link {{ request()->routeIs('help-center.*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-question-circle"></i>
                            <div class="icon-background bg-info"></div>
                        </div>
                        <p class="nav-text">
                            Help Center
                            <span class="nav-badge badge badge-info">24/7</span>
                        </p>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                <!-- Section Divider -->
                <li class="nav-header enhanced-header">
                    <i class="fas fa-cog mr-2"></i>
                    SYSTEM SETTINGS
                </li>

                <!-- User Management (Main Admin Only) -->
                @if(Auth::user()->isMainAdmin())
                <li class="nav-item enhanced-nav-item {{ request()->is('user-management*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('user-management*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <div class="icon-background bg-danger"></div>
                        </div>
                        <p class="nav-text">
                            User Management
                            <i class="right fas fa-angle-left nav-expand"></i>
                            @php 
                                $pendingCount = \App\Models\User::where('approval_status', 'pending')->where('is_main_admin', false)->count();
                            @endphp
                            @if($pendingCount > 0)
                                <span class="nav-badge badge badge-warning">{{ $pendingCount }} Pending</span>
                            @endif
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('user-management.index') }}" class="nav-link {{ request()->routeIs('user-management.index') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>All Users
                                    @php 
                                        $totalUsers = \App\Models\User::where('is_main_admin', false)->count();
                                    @endphp
                                    <span class="badge badge-info badge-sm">{{ $totalUsers }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user-management.index') }}#pending" class="nav-link submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Pending Approvals
                                    @if($pendingCount > 0)
                                        <span class="badge badge-warning badge-sm">{{ $pendingCount }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user-management.create') }}" class="nav-link {{ request()->routeIs('user-management.create') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Create New User</p>
                            </a>
                        </li>                    
                       
                    </ul>
                </li>
                @endif

                <!-- Profile & Settings -->
                <li class="nav-item enhanced-nav-item {{ request()->is('profile*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('profile*') ? 'active' : '' }} enhanced-nav-link">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <div class="icon-background bg-secondary"></div>
                        </div>
                        <p class="nav-text">
                            Profile & Settings
                            <i class="right fas fa-angle-left nav-expand"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview enhanced-submenu">
                        <li class="nav-item">
                            <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.index') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Profile Settings</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('profile.change-password') }}" class="nav-link {{ request()->routeIs('profile.change-password') ? 'active' : '' }} submenu-link">
                                <div class="submenu-indicator"></div>
                                <i class="far fa-circle nav-icon submenu-icon"></i>
                                <p>Change Password</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Quick Stats Footer -->
                <li class="nav-header enhanced-header">
                    <i class="fas fa-info-circle mr-2"></i>
                    QUICK STATS
                </li>

                <!-- System Status -->
                <li class="nav-item system-status">
                    <div class="nav-link system-info">
                        <div class="system-metrics">
                            <div class="metric-row">
                                <div class="metric-item">
                                    <i class="fas fa-server text-success mr-2"></i>
                                    <small>System Status</small>
                                    <span class="badge badge-success badge-sm ml-auto">Online</span>
                                </div>
                            </div>
                            <div class="metric-row">
                                <div class="metric-item">
                                    <i class="fas fa-clock text-info mr-2"></i>
                                    <small>Uptime</small>
                                    <span class="text-muted ml-auto">{{ rand(99, 100) }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Logout -->
                <li class="nav-item logout-item">
                    <a href="#" class="nav-link logout-link" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <div class="nav-icon-container">
                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                            <div class="icon-background bg-danger"></div>
                        </div>
                        <p class="nav-text text-danger">
                            Sign Out
                        </p>
                        <div class="nav-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>
    </div>
    <!-- /.sidebar -->
</aside>

<style>
/* Enhanced Sidebar Styles */
#main-sidebar {
    height: 100vh;
    overflow: hidden;
}

#main-sidebar .sidebar {
    height: calc(100vh - 57px); /* Subtract brand height */
    overflow-y: auto;
    overflow-x: hidden;
}

/* Custom Scrollbar */
#main-sidebar .sidebar::-webkit-scrollbar {
    width: 6px;
}

#main-sidebar .sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

#main-sidebar .sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 3px;
}

#main-sidebar .sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

.enhanced-brand {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    padding: 0.6rem 1rem;
    min-height: 57px;
    flex-shrink: 0;
}

.enhanced-brand:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.brand-logo-container {
    position: relative;
    margin-right: 10px;
}

.animated-logo {
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
}

.logo-pulse {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    transform: translate(-50%, -50%);
    animation: pulse-ring 2s infinite;
    z-index: 1;
}

@keyframes pulse-ring {
    0% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.3;
    }
    100% {
        transform: translate(-50%, -50%) scale(1.8);
        opacity: 0;
    }
}

.brand-main {
    color: #fff;
    font-size: 1.2rem;
    font-weight: 700;
}

.brand-sub {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1rem;
    font-weight: 300;
}

.brand-status {
    margin-left: auto;
}

.pulse-dot {
    animation: pulse-dot 2s infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Enhanced User Panel */
.enhanced-user-panel {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
    padding: 12px;
    margin: 10px 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.enhanced-user-panel:hover {
    background: rgba(255, 255, 255, 0.08);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.user-avatar {
    position: relative;
}

.hover-glow:hover {
    box-shadow: 0 0 20px rgba(102, 126, 234, 0.6);
}

.online-indicator {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 12px;
    height: 12px;
    background: #28a745;
    border: 2px solid #343a40;
    border-radius: 50%;
    animation: pulse-indicator 2s infinite;
}

@keyframes pulse-indicator {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

.user-name {
    color: #fff !important;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.user-name:hover {
    color: #667eea !important;
    text-decoration: none;
}

.role-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 500;
    margin: 5px 0;
}

.role-admin {
    background: linear-gradient(45deg, #dc3545, #bd2130);
    color: white;
}

.role-farm_manager {
    background: linear-gradient(45deg, #28a745, #1e7e34);
    color: white;
}

.role-accountant {
    background: linear-gradient(45deg, #ffc107, #e0a800);
    color: #212529;
}

.role-veterinarian {
    background: linear-gradient(45deg, #17a2b8, #117a8b);
    color: white;
}

.role-milker {
    background: linear-gradient(45deg, #6f42c1, #5a2d91);
    color: white;
}

/* Enhanced Search */
.search-container {
    padding: 0 12px;
    margin-bottom: 10px;
}

.enhanced-search {
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.search-input {
    border: none;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    border-radius: 25px 0 0 25px;
}

.search-input::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.search-input:focus {
    background: rgba(255, 255, 255, 0.15);
    box-shadow: none;
    border: none;
}

.search-btn {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: none;
    color: white;
    border-radius: 0 25px 25px 0;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: linear-gradient(45deg, #764ba2, #667eea);
    transform: scale(1.05);
}

/* Live Statistics */
.live-stats {
    padding: 0 12px;
    margin-bottom: 15px;
}

.stats-container {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.08) 100%);
    border-radius: 10px;
    padding: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.stats-container:hover {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.12) 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.stat-item {
    display: flex;
    align-items: center;
    padding: 8px;
    border-radius: 8px;
    margin-bottom: 6px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: rgba(255, 255, 255, 0.12);
    transform: translateX(3px);
}

.stat-item:last-child {
    margin-bottom: 0;
}

.stat-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    font-size: 0.85rem;
    color: white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}

.stat-icon:hover {
    transform: scale(1.1);
}

.stat-content {
    display: flex;
    flex-direction: column;
    flex: 1;
}

.stat-value {
    font-weight: 700;
    font-size: 1rem;
    color: #ffffff;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    margin-bottom: 2px;
}

.stat-label {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Enhanced Navigation */
.enhanced-nav .enhanced-nav-link {
    position: relative;
    margin: 1px 6px;
    border-radius: 8px;
    padding: 8px 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    background: transparent;
    border: 1px solid transparent;
    min-height: 40px;
}

.enhanced-nav .enhanced-nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
    transform: translateX(5px);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
}

.enhanced-nav .enhanced-nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    border-color: #667eea;
}

.nav-icon-container {
    position: relative;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    flex-shrink: 0;
}

.nav-icon-container .nav-icon {
    font-size: 1rem;
    z-index: 2;
    transition: all 0.3s ease;
}

.icon-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 8px;
    opacity: 0;
    transition: all 0.3s ease;
    transform: scale(0.8);
}

.enhanced-nav-link:hover .icon-background {
    opacity: 0.2;
    transform: scale(1);
}

.enhanced-nav-link.active .icon-background {
    opacity: 0.3;
    transform: scale(1);
}

.nav-text {
    flex: 1;
    margin: 0;
    font-weight: 500;
    font-size: 0.85rem;
    line-height: 1.2;
}

.nav-badge {
    font-size: 0.6rem;
    padding: 1px 4px;
    border-radius: 8px;
    margin-left: 4px;
    flex-shrink: 0;
}

.nav-expand {
    transition: all 0.3s ease;
    margin-left: auto;
}

.menu-open .nav-expand {
    transform: rotate(-90deg);
}

.nav-arrow {
    opacity: 0;
    transform: translateX(-10px);
    transition: all 0.3s ease;
    margin-left: auto;
}

.enhanced-nav-link:hover .nav-arrow {
    opacity: 1;
    transform: translateX(0);
}

/* Enhanced Submenu */
.enhanced-submenu {
    background: rgba(0, 0, 0, 0.2);
    border-radius: 0 0 8px 8px;
    margin: 0 6px 3px 6px;
    padding: 3px 0;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-top: none;
}

.submenu-link {
    position: relative;
    margin: 1px 8px;
    border-radius: 6px;
    padding: 6px 12px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    min-height: 32px;
}

.submenu-link:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateX(5px);
    color: #667eea;
}

.submenu-link.active {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.submenu-indicator {
    position: absolute;
    left: -5px;
    top: 50%;
    width: 3px;
    height: 0;
    background: #667eea;
    border-radius: 2px;
    transform: translateY(-50%);
    transition: all 0.3s ease;
}

.submenu-link:hover .submenu-indicator,
.submenu-link.active .submenu-indicator {
    height: 20px;
}

.submenu-icon {
    margin-right: 8px;
    font-size: 0.7rem;
    opacity: 0.7;
    flex-shrink: 0;
}

/* Enhanced Headers */
.enhanced-header {
    color: rgba(255, 255, 255, 0.8);
    font-weight: 600;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 15px;
    margin-bottom: 8px;
    padding: 6px 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

/* System Status */
.system-status .system-info {
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    margin: 5px 8px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.metric-row {
    margin-bottom: 8px;
}

.metric-row:last-child {
    margin-bottom: 0;
}

.metric-item {
    display: flex;
    align-items: center;
    font-size: 0.8rem;
}

.metric-item small {
    color: rgba(255, 255, 255, 0.7);
}

/* Logout Item */
.logout-item .logout-link {
    margin: 10px 8px;
    border-radius: 10px;
    padding: 12px 15px;
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    transition: all 0.3s ease;
}

.logout-item .logout-link:hover {
    background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
}

/* Animation Delays for Staggered Effect */
.enhanced-nav-item:nth-child(1) .enhanced-nav-link { animation-delay: 0.1s; }
.enhanced-nav-item:nth-child(2) .enhanced-nav-link { animation-delay: 0.15s; }
.enhanced-nav-item:nth-child(3) .enhanced-nav-link { animation-delay: 0.2s; }
.enhanced-nav-item:nth-child(4) .enhanced-nav-link { animation-delay: 0.25s; }
.enhanced-nav-item:nth-child(5) .enhanced-nav-link { animation-delay: 0.3s; }
.enhanced-nav-item:nth-child(6) .enhanced-nav-link { animation-delay: 0.35s; }
.enhanced-nav-item:nth-child(7) .enhanced-nav-link { animation-delay: 0.4s; }
.enhanced-nav-item:nth-child(8) .enhanced-nav-link { animation-delay: 0.45s; }

/* Loading Animation */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.enhanced-nav-item {
    animation: slideInLeft 0.6s ease forwards;
}

/* Dashboard Switcher Styles */
.dashboard-switcher-container {
    padding: 0 12px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 10px;
    padding: 10px 12px;
    margin: 0 12px 15px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.switcher-label {
    font-weight: 600;
    letter-spacing: 0.5px;
}

.btn-switcher {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: rgba(255, 255, 255, 0.8);
    padding: 8px 12px;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 6px;
    cursor: pointer;
}

.btn-switcher:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.btn-switcher.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: #fff;
    box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
}

.btn-switcher input[type="radio"] {
    display: none;
}

.btn-group-toggle .btn-switcher:first-child {
    border-radius: 6px 0 0 6px;
}

.btn-group-toggle .btn-switcher:last-child {
    border-radius: 0 6px 6px 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .enhanced-brand {
        padding: 0.5rem;
    }
    
    .brand-text {
        font-size: 0.9rem;
    }
    
    .enhanced-user-panel {
        margin: 10px;
        padding: 10px;
    }
    
    .stats-container {
        padding: 8px;
    }
    
    .stat-item {
        padding: 6px 0;
    }
    
    .nav-text {
        font-size: 0.85rem;
    }
    
    .btn-switcher {
        font-size: 0.75rem;
        padding: 6px 8px;
    }
}
</style>

<script>
function switchDashboard(dashboardType) {
    // Show loading indicator
    const switcher = document.querySelector('.dashboard-switcher-container');
    const originalContent = switcher.innerHTML;
    switcher.innerHTML = '<div class="text-center text-white-50"><i class="fas fa-spinner fa-spin mr-2"></i>Switching...</div>';
    
    // Send request to update session
    fetch('{{ route("dashboard.switch") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ dashboard: dashboardType })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to appropriate dashboard
            if (dashboardType === 'dairy') {
                window.location.href = '{{ route("dashboard") }}';
            } else {
                window.location.href = '{{ route("poultry.dashboard") }}';
            }
        } else {
            // Restore original content on error
            switcher.innerHTML = originalContent;
            alert('Failed to switch dashboard. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        switcher.innerHTML = originalContent;
        alert('An error occurred. Please try again.');
    });
}
</script>
