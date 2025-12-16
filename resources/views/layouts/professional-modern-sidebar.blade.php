{{-- Professional Modern Farm Management Sidebar --}}
<aside class="main-sidebar sidebar-dark-primary elevation-2" id="professional-sidebar">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('vendor/adminlte/dist/img/AdminLTELogo.png') }}" 
             alt="KingSmart Farm" 
             class="brand-image img-circle elevation-2" 
             style="opacity: .9">
        <span class="brand-text font-weight-bold">KingSmart Farm</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}" 
                     class="img-circle elevation-2" 
                     alt="User Image">
            </div>
            <div class="info">
                <a href="{{ route('profile.index') }}" class="d-block">
                    {{ Auth::user()->name }}
                    <small class="d-block text-muted">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</small>
                </a>
            </div>
        </div>

        <!-- Search Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" 
                       type="search" 
                       placeholder="Search menu..." 
                       aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Livestock Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian', 'milker']))
                <li class="nav-item {{ request()->is('livestock*') || request()->is('cows*') || request()->is('health*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') || request()->is('weight*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('livestock*') || request()->is('cows*') || request()->is('health*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') || request()->is('weight*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cow"></i>
                        <p>
                            Livestock
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-success right">{{ \App\Models\Cow::count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('cows.index') }}" class="nav-link {{ request()->routeIs('cows.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cattle Management</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                        <li class="nav-item">
                            <a href="{{ route('health-records.index') }}" class="nav-link {{ request()->routeIs('health-records.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    Health Records
                                    @php $activeHealthIssues = \App\Models\HealthRecord::where('resolved', false)->count(); @endphp
                                    @if($activeHealthIssues > 0)
                                        <span class="badge badge-danger badge-sm">{{ $activeHealthIssues }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vaccinations.index') }}" class="nav-link {{ request()->routeIs('vaccinations.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Vaccinations</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('inseminations.index') }}" class="nav-link {{ request()->routeIs('inseminations.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Breeding & AI</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('calvings.index') }}" class="nav-link {{ request()->routeIs('calvings.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Calvings</p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('weight-records.index') }}" class="nav-link {{ request()->routeIs('weight-records.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Weight Records</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Milk Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                <li class="nav-item {{ request()->is('milk*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('milk*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tint"></i>
                        <p>
                            Milk Management
                            <i class="right fas fa-angle-left"></i>
                            @php 
                                $todayMilkVolume = \App\Models\MilkRecord::whereDate('created_at', today())->sum('morning_milk') + \App\Models\MilkRecord::whereDate('created_at', today())->sum('evening_milk');
                            @endphp
                            <span class="badge badge-info right">{{ number_format($todayMilkVolume, 0) }}L</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('milk-records.records.index') }}" class="nav-link {{ request()->routeIs('milk-records.records.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Production Records</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-records.analytics') }}" class="nav-link {{ request()->routeIs('milk-records.analytics') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Analytics</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-storage.storage.index') }}" class="nav-link {{ request()->routeIs('milk-storage.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Storage</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-dispatches.dispatches.index') }}" class="nav-link {{ request()->routeIs('milk-dispatches.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dispatches</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                        <li class="nav-item">
                            <a href="{{ route('milk-suppliers.suppliers.index') }}" class="nav-link {{ request()->routeIs('milk-suppliers.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Suppliers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-collections.collections.index') }}" class="nav-link {{ request()->routeIs('milk-collections.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Collections</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('milk-transportations.transportations.index') }}" class="nav-link {{ request()->routeIs('milk-transportations.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Transportation</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Feed Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                <li class="nav-item {{ request()->is('feeds*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('feeds*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-seedling"></i>
                        <p>
                            Feed Management
                            <i class="right fas fa-angle-left"></i>
                            @php 
                                $lowStockFeeds = \App\Models\Feed::where('current_stock', '<=', 100)->count();
                            @endphp
                            @if($lowStockFeeds > 0)
                                <span class="badge badge-warning right">{{ $lowStockFeeds }} Low</span>
                            @endif
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('feeds') }}" class="nav-link {{ request()->is('feeds*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Feed Inventory</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('feeding-records.index') }}" class="nav-link {{ request()->routeIs('feeding-records.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Feeding Records</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Human Resources -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
                <li class="nav-item {{ request()->is('employees*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Human Resources
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-primary right">{{ \App\Models\Employee::active()->count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('employees') }}" class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Employees</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee-attendances.index') }}" class="nav-link {{ request()->routeIs('employee-attendances.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Attendance</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee-tasks.index') }}" class="nav-link {{ request()->routeIs('employee-tasks.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    Tasks
                                    @php $pendingTasks = \App\Models\EmployeeTask::where('status', '!=', 'completed')->count(); @endphp
                                    @if($pendingTasks > 0)
                                        <span class="badge badge-warning badge-sm">{{ $pendingTasks }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee-trainings.index') }}" class="nav-link {{ request()->routeIs('employee-trainings.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Training</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                        <li class="nav-item">
                            <a href="{{ route('employee-payrolls.index') }}" class="nav-link {{ request()->routeIs('employee-payrolls.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Payroll</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Agricultural Operations -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                <li class="nav-item {{ request()->is('farming*') || request()->is('fields*') || request()->is('crops*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('farming*') || request()->is('fields*') || request()->is('crops*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-leaf"></i>
                        <p>
                            Agriculture
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-success right">{{ \App\Models\Field::count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('fields.index') }}" class="nav-link {{ request()->routeIs('fields.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Fields</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('crops.index') }}" class="nav-link {{ request()->routeIs('crops.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Crops</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('crop-plantings.index') }}" class="nav-link {{ request()->routeIs('crop-plantings.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Plantings</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('field-activities.index') }}" class="nav-link {{ request()->routeIs('field-activities.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Activities</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('field-harvests.index') }}" class="nav-link {{ request()->routeIs('field-harvests.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Harvests</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Fleet Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                <li class="nav-item {{ request()->is('vehicles*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('vehicles*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>
                            Fleet
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-secondary right">{{ \App\Models\Vehicle::count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('vehicles') }}" class="nav-link {{ request()->is('vehicles*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Vehicles</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vehicle-fuel-logs.index') }}" class="nav-link {{ request()->routeIs('vehicle-fuel-logs.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Fuel Logs</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vehicle-maintenance-logs.index') }}" class="nav-link {{ request()->routeIs('vehicle-maintenance-logs.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Maintenance</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Financial Management -->
                @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                <li class="nav-item {{ request()->is('finance*') || request()->is('chart-*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('budgets*') || request()->is('financial*') || request()->is('assets*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('finance*') || request()->is('chart-*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('budgets*') || request()->is('financial*') || request()->is('assets*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-coins"></i>
                        <p>
                            Finance
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('chart-of-accounts.index') }}" class="nav-link {{ request()->routeIs('chart-of-accounts.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Chart of Accounts</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('journals.index') }}" class="nav-link {{ request()->routeIs('journals.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Journals</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('ledgers.index') }}" class="nav-link {{ request()->routeIs('ledgers.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Ledgers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('budgets.index') }}" class="nav-link {{ request()->routeIs('budgets.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Budgets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('financial-statements.index') }}" class="nav-link {{ request()->routeIs('financial-statements.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Financial Statements</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('assets.index') }}" class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Assets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('asset-categories.index') }}" class="nav-link {{ request()->routeIs('asset-categories.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Asset Categories</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Insurance Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
                <li class="nav-item {{ request()->is('insurance*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('insurance*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>
                            Insurance
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('insurance-providers.providers.index') }}" class="nav-link {{ request()->routeIs('insurance-providers.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Providers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('insurance-policies.policies.index') }}" class="nav-link {{ request()->routeIs('insurance-policies.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Policies</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('insurance-claims.claims.index') }}" class="nav-link {{ request()->routeIs('insurance-claims.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    Claims
                                    @php $pendingClaims = \App\Models\InsuranceClaim::where('status', 'pending')->count(); @endphp
                                    @if($pendingClaims > 0)
                                        <span class="badge badge-warning badge-sm">{{ $pendingClaims }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Divider -->
                <li class="nav-header">REPORTS & SETTINGS</li>

                <!-- Reports & Analytics -->
                <li class="nav-item {{ request()->is('reports*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('reports*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>
                            Reports
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('reports.farm') }}" class="nav-link {{ request()->routeIs('reports.farm') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Farm Overview</p>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                        <li class="nav-item">
                            <a href="{{ route('reports.milk') }}" class="nav-link {{ request()->routeIs('reports.milk') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Milk Production</p>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                        <li class="nav-item">
                            <a href="{{ route('reports.health') }}" class="nav-link {{ request()->routeIs('reports.health') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Health Reports</p>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                        <li class="nav-item">
                            <a href="{{ route('reports.financial') }}" class="nav-link {{ request()->routeIs('reports.financial') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Financial Reports</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>

                <!-- Profile & Settings -->
                <li class="nav-item {{ request()->is('profile*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('profile*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>
                            Settings
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Profile</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('profile.change-password') }}" class="nav-link {{ request()->routeIs('profile.change-password') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Change Password</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="#" class="nav-link text-danger" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Sign Out</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>

{{-- Professional Sidebar Styles --}}
<style>
/* Professional Clean Sidebar Styling */
#professional-sidebar {
    position: fixed;
    height: 100vh;
    overflow: hidden;
}

#professional-sidebar .sidebar {
    height: calc(100vh - 57px);
    overflow-y: auto;
    overflow-x: hidden;
}

/* Clean Scrollbar */
#professional-sidebar .sidebar::-webkit-scrollbar {
    width: 4px;
}

#professional-sidebar .sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

#professional-sidebar .sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 2px;
}

#professional-sidebar .sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Brand Link */
.brand-link {
    padding: 0.8125rem 1rem;
    transition: all 0.15s ease-in-out;
}

.brand-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

/* User Panel */
.user-panel .info a {
    color: #c2c7d0;
    text-decoration: none;
}

.user-panel .info a:hover {
    color: #ffffff;
}

.user-panel .info small {
    font-size: 0.75rem;
    font-weight: 500;
    color: #6c757d;
}

/* Navigation Items */
.nav-pills .nav-link {
    border-radius: 0.25rem;
    margin-bottom: 2px;
    transition: all 0.15s ease-in-out;
}

.nav-pills .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
    color: #ffffff;
}

.nav-pills .nav-link.active {
    background-color: #007bff;
    color: #ffffff;
}

/* Badges */
.nav-link .badge {
    font-size: 0.625rem;
    font-weight: 500;
    padding: 0.25em 0.6em;
}

/* Sub-navigation */
.nav-treeview .nav-link {
    padding-left: 3rem;
    font-size: 0.875rem;
}

.nav-treeview .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.05);
    color: #ffffff;
}

.nav-treeview .nav-link.active {
    background-color: rgba(0, 123, 255, 0.8);
    color: #ffffff;
}

/* Navigation Headers */
.nav-header {
    color: #6c757d;
    font-size: 0.6875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 0.5rem 1rem;
    margin-top: 0.5rem;
}

/* Responsive Styles */
@media (max-width: 768px) {
    #professional-sidebar {
        margin-left: -250px;
        transition: margin-left 0.3s ease-in-out;
    }
    
    #professional-sidebar.sidebar-open {
        margin-left: 0;
    }
    
    .main-content {
        margin-left: 0;
    }
}

/* Clean and professional look */
.nav-link i.nav-icon {
    width: 20px;
    text-align: center;
    margin-right: 0.5rem;
}

.nav-link p {
    margin: 0;
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}

/* Search styling */
.form-control-sidebar {
    background-color: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.form-control-sidebar:focus {
    background-color: rgba(255, 255, 255, 0.15);
    border-color: #007bff;
    color: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-control-sidebar::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.btn-sidebar {
    background-color: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.btn-sidebar:hover {
    background-color: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}
</style>
