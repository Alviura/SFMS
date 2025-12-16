<!-- Modern Sidebar -->
<aside class="modern-sidebar" id="modern-sidebar">
    <!-- Brand Section -->
    <div class="sidebar-brand">
        <div class="brand-logo">
            <img src="{{ asset('images/logo.png') }}" alt="KingSmart Farm" class="brand-image">
            <div class="brand-text">
                <h3>KingSmart</h3>
                <span>Farm</span>
            </div>
        </div>
        <button class="sidebar-close" id="sidebar-close">
            <i class="feather" data-feather="x"></i>
        </button>
    </div>

    <!-- User Profile Section -->
    <div class="sidebar-user">
        <div class="user-avatar-container">
            <img src="{{ asset('images/default-avatar.png') }}" alt="{{ Auth::user()->name }}" class="user-avatar">
            <div class="user-status online"></div>
        </div>
        <div class="user-details">
            <h4>{{ Auth::user()->name }}</h4>
            <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-navigation">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="nav-item-icon">
                    <i class="feather" data-feather="home"></i>
                </div>
                <span class="nav-item-text">Dashboard</span>
                <div class="nav-item-indicator"></div>
            </a>
        </div>

        <!-- Livestock Management Section -->
        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian', 'milker']))
        <div class="nav-section">
            <div class="nav-section-title">Livestock</div>
            
            <div class="nav-group {{ request()->is('cows*') || request()->is('milk-records*') || request()->is('health-records*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="heart"></i>
                    </div>
                    <span class="nav-item-text">Livestock Management</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('cows') }}" class="nav-sub-item {{ request()->is('cows*') ? 'active' : '' }}">
                        <i class="feather" data-feather="user"></i>
                        <span>Cows</span>
                    </a>
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                    <a href="{{ url('milk-records') }}" class="nav-sub-item {{ request()->is('milk-records*') && !request()->is('milk-production-analytics') ? 'active' : '' }}">
                        <i class="feather" data-feather="droplet"></i>
                        <span>Milk Records</span>
                    </a>
                    <a href="{{ url('milk-production-analytics') }}" class="nav-sub-item {{ request()->is('milk-production-analytics') ? 'active' : '' }}">
                        <i class="feather" data-feather="bar-chart-2"></i>
                        <span>Milk Analytics</span>
                    </a>
                    @endif
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                    <a href="{{ url('health-records') }}" class="nav-sub-item {{ request()->is('health-records*') ? 'active' : '' }}">
                        <i class="feather" data-feather="activity"></i>
                        <span>Health Records</span>
                    </a>
                    <a href="{{ url('vaccinations') }}" class="nav-sub-item {{ request()->is('vaccinations*') ? 'active' : '' }}">
                        <i class="feather" data-feather="shield"></i>
                        <span>Vaccinations</span>
                    </a>
                    <a href="{{ url('inseminations') }}" class="nav-sub-item {{ request()->is('inseminations*') ? 'active' : '' }}">
                        <i class="feather" data-feather="zap"></i>
                        <span>Inseminations</span>
                    </a>
                    <a href="{{ url('calvings') }}" class="nav-sub-item {{ request()->is('calvings*') ? 'active' : '' }}">
                        <i class="feather" data-feather="baby"></i>
                        <span>Calvings</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Milk Management Section -->
        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
        <div class="nav-section">
            <div class="nav-section-title">Milk Operations</div>
            
            <div class="nav-group {{ request()->is('milk-storage*') || request()->is('milk-dispatches*') || request()->is('milk-suppliers*') || request()->is('milk-collections*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="droplet"></i>
                    </div>
                    <span class="nav-item-text">Milk Management</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('milk-storage') }}" class="nav-sub-item {{ request()->is('milk-storage*') ? 'active' : '' }}">
                        <i class="feather" data-feather="package"></i>
                        <span>Milk Storage</span>
                    </a>
                    <a href="{{ url('milk-dispatches') }}" class="nav-sub-item {{ request()->is('milk-dispatches*') ? 'active' : '' }}">
                        <i class="feather" data-feather="send"></i>
                        <span>Milk Dispatches</span>
                    </a>
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                    <a href="{{ url('milk-suppliers') }}" class="nav-sub-item {{ request()->is('milk-suppliers*') ? 'active' : '' }}">
                        <i class="feather" data-feather="users"></i>
                        <span>Milk Suppliers</span>
                    </a>
                    <a href="{{ url('milk-collections') }}" class="nav-sub-item {{ request()->is('milk-collections*') ? 'active' : '' }}">
                        <i class="feather" data-feather="truck"></i>
                        <span>Milk Collections</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Feed Management Section -->
        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
        <div class="nav-section">
            <div class="nav-section-title">Feed & Nutrition</div>
            
            <div class="nav-group {{ request()->is('feeds*') || request()->is('feeding-records*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="coffee"></i>
                    </div>
                    <span class="nav-item-text">Feed Management</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('feeds') }}" class="nav-sub-item {{ request()->is('feeds*') ? 'active' : '' }}">
                        <i class="feather" data-feather="layers"></i>
                        <span>Feeds</span>
                    </a>
                    <a href="{{ url('feeding-records') }}" class="nav-sub-item {{ request()->is('feeding-records*') ? 'active' : '' }}">
                        <i class="feather" data-feather="list"></i>
                        <span>Feeding Records</span>
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Human Resources Section -->
        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
        <div class="nav-section">
            <div class="nav-section-title">Human Resources</div>
            
            <div class="nav-group {{ request()->is('employees*') || request()->is('employee-tasks*') || request()->is('employee-attendances*') || request()->is('employee-payrolls*') || request()->is('employee-trainings*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="users"></i>
                    </div>
                    <span class="nav-item-text">Employee Management</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('employees') }}" class="nav-sub-item {{ request()->is('employees*') ? 'active' : '' }}">
                        <i class="feather" data-feather="user"></i>
                        <span>Employees</span>
                    </a>
                    <a href="{{ url('employee-tasks') }}" class="nav-sub-item {{ request()->is('employee-tasks*') ? 'active' : '' }}">
                        <i class="feather" data-feather="check-square"></i>
                        <span>Tasks</span>
                    </a>
                    <a href="{{ url('employee-attendances') }}" class="nav-sub-item {{ request()->is('employee-attendances*') ? 'active' : '' }}">
                        <i class="feather" data-feather="calendar"></i>
                        <span>Attendance</span>
                    </a>
                    @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                    <a href="{{ url('employee-payrolls') }}" class="nav-sub-item {{ request()->is('employee-payrolls*') ? 'active' : '' }}">
                        <i class="feather" data-feather="dollar-sign"></i>
                        <span>Payroll</span>
                    </a>
                    @endif
                    <a href="{{ url('employee-trainings') }}" class="nav-sub-item {{ request()->is('employee-trainings*') ? 'active' : '' }}">
                        <i class="feather" data-feather="book-open"></i>
                        <span>Trainings</span>
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Farm Operations Section -->
        @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
        <div class="nav-section">
            <div class="nav-section-title">Farm Operations</div>
            
            <div class="nav-group {{ request()->is('fields*') || request()->is('crops*') || request()->is('field-activities*') || request()->is('field-harvests*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="map"></i>
                    </div>
                    <span class="nav-item-text">Field Management</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('fields') }}" class="nav-sub-item {{ request()->is('fields*') ? 'active' : '' }}">
                        <i class="feather" data-feather="map-pin"></i>
                        <span>Fields</span>
                    </a>
                    <a href="{{ url('crops') }}" class="nav-sub-item {{ request()->is('crops*') ? 'active' : '' }}">
                        <i class="feather" data-feather="sun"></i>
                        <span>Crops</span>
                    </a>
                    <a href="{{ url('field-activities') }}" class="nav-sub-item {{ request()->is('field-activities*') ? 'active' : '' }}">
                        <i class="feather" data-feather="activity"></i>
                        <span>Activities</span>
                    </a>
                    <a href="{{ url('field-harvests') }}" class="nav-sub-item {{ request()->is('field-harvests*') ? 'active' : '' }}">
                        <i class="feather" data-feather="package"></i>
                        <span>Harvests</span>
                    </a>
                </div>
            </div>

            <div class="nav-group {{ request()->is('vehicles*') || request()->is('milk-transportations*') || request()->is('vehicle-fuel-logs*') || request()->is('vehicle-maintenance-logs*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="truck"></i>
                    </div>
                    <span class="nav-item-text">Vehicle Management</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('vehicles') }}" class="nav-sub-item {{ request()->is('vehicles*') ? 'active' : '' }}">
                        <i class="feather" data-feather="truck"></i>
                        <span>Vehicles</span>
                    </a>
                    <a href="{{ url('milk-transportations') }}" class="nav-sub-item {{ request()->is('milk-transportations*') ? 'active' : '' }}">
                        <i class="feather" data-feather="navigation"></i>
                        <span>Milk Transportation</span>
                    </a>
                    <a href="{{ url('vehicle-fuel-logs') }}" class="nav-sub-item {{ request()->is('vehicle-fuel-logs*') ? 'active' : '' }}">
                        <i class="feather" data-feather="zap"></i>
                        <span>Fuel Logs</span>
                    </a>
                    <a href="{{ url('vehicle-maintenance-logs') }}" class="nav-sub-item {{ request()->is('vehicle-maintenance-logs*') ? 'active' : '' }}">
                        <i class="feather" data-feather="tool"></i>
                        <span>Maintenance Logs</span>
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Financial Management Section -->
        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
        <div class="nav-section">
            <div class="nav-section-title">Financial</div>
            
            <div class="nav-group {{ request()->is('chart-of-accounts*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('financial-statements*') || request()->is('budgets*') || request()->is('assets*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="dollar-sign"></i>
                    </div>
                    <span class="nav-item-text">Finance & Accounting</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('chart-of-accounts') }}" class="nav-sub-item {{ request()->is('chart-of-accounts*') ? 'active' : '' }}">
                        <i class="feather" data-feather="list"></i>
                        <span>Chart of Accounts</span>
                    </a>
                    <a href="{{ url('journals') }}" class="nav-sub-item {{ request()->is('journals*') ? 'active' : '' }}">
                        <i class="feather" data-feather="book"></i>
                        <span>Journals</span>
                    </a>
                    <a href="{{ url('ledgers') }}" class="nav-sub-item {{ request()->is('ledgers*') ? 'active' : '' }}">
                        <i class="feather" data-feather="layers"></i>
                        <span>Ledgers</span>
                    </a>
                    <a href="{{ url('financial-statements') }}" class="nav-sub-item {{ request()->is('financial-statements*') ? 'active' : '' }}">
                        <i class="feather" data-feather="file-text"></i>
                        <span>Financial Statements</span>
                    </a>
                    <a href="{{ url('budgets') }}" class="nav-sub-item {{ request()->is('budgets*') ? 'active' : '' }}">
                        <i class="feather" data-feather="pie-chart"></i>
                        <span>Budgets</span>
                    </a>
                    <a href="{{ url('assets') }}" class="nav-sub-item {{ request()->is('assets*') ? 'active' : '' }}">
                        <i class="feather" data-feather="home"></i>
                        <span>Assets</span>
                    </a>
                </div>
            </div>

            <!-- Insurance Management -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
            <div class="nav-group {{ request()->is('insurance-providers*') || request()->is('insurance-policies*') || request()->is('insurance-claims*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="shield"></i>
                    </div>
                    <span class="nav-item-text">Insurance</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('insurance-providers') }}" class="nav-sub-item {{ request()->is('insurance-providers*') ? 'active' : '' }}">
                        <i class="feather" data-feather="users"></i>
                        <span>Providers</span>
                    </a>
                    <a href="{{ url('insurance-policies') }}" class="nav-sub-item {{ request()->is('insurance-policies*') ? 'active' : '' }}">
                        <i class="feather" data-feather="file-text"></i>
                        <span>Policies</span>
                    </a>
                    <a href="{{ url('insurance-claims') }}" class="nav-sub-item {{ request()->is('insurance-claims*') ? 'active' : '' }}">
                        <i class="feather" data-feather="alert-triangle"></i>
                        <span>Claims</span>
                    </a>
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- Reports Section -->
        <div class="nav-section">
            <div class="nav-section-title">Analytics</div>
            
            <div class="nav-group {{ request()->is('reports*') ? 'expanded' : '' }}">
                <button class="nav-group-toggle">
                    <div class="nav-item-icon">
                        <i class="feather" data-feather="bar-chart-2"></i>
                    </div>
                    <span class="nav-item-text">Reports</span>
                    <i class="feather nav-group-arrow" data-feather="chevron-down"></i>
                </button>
                <div class="nav-group-items">
                    <a href="{{ url('reports/farm') }}" class="nav-sub-item {{ request()->is('reports/farm*') ? 'active' : '' }}">
                        <i class="feather" data-feather="home"></i>
                        <span>Farm Report</span>
                    </a>
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                    <a href="{{ url('reports/milk') }}" class="nav-sub-item {{ request()->is('reports/milk*') ? 'active' : '' }}">
                        <i class="feather" data-feather="droplet"></i>
                        <span>Milk Report</span>
                    </a>
                    @endif
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                    <a href="{{ url('reports/health') }}" class="nav-sub-item {{ request()->is('reports/health*') ? 'active' : '' }}">
                        <i class="feather" data-feather="activity"></i>
                        <span>Health Report</span>
                    </a>
                    @endif
                    @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                    <a href="{{ url('reports/financial') }}" class="nav-sub-item {{ request()->is('reports/financial*') ? 'active' : '' }}">
                        <i class="feather" data-feather="trending-up"></i>
                        <span>Financial Report</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Settings Section -->
        <div class="nav-section">
            <div class="nav-section-title">Settings</div>
            
            <a href="{{ route('profile') }}" class="nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                <div class="nav-item-icon">
                    <i class="feather" data-feather="user"></i>
                </div>
                <span class="nav-item-text">Profile</span>
                <div class="nav-item-indicator"></div>
            </a>

            <a href="{{ route('change-password') }}" class="nav-item {{ request()->routeIs('change-password') ? 'active' : '' }}">
                <div class="nav-item-icon">
                    <i class="feather" data-feather="lock"></i>
                </div>
                <span class="nav-item-text">Change Password</span>
                <div class="nav-item-indicator"></div>
            </a>
        </div>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <button class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="feather" data-feather="log-out"></i>
            <span>Sign Out</span>
        </button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</aside>

<!-- Sidebar Overlay (for mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>
