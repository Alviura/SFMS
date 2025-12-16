<!-- Responsive Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-content">
        <!-- Brand / Logo -->
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="{{ asset('vendor/adminlte/dist/img/AdminLTELogo.png') }}" alt="KingSmart Farm Logo" class="brand-logo">
                <div class="brand-text">
                    <div class="brand-title">KingSmart</div>
                    <div class="brand-subtitle">Farm</div>
                </div>
            </a>
        </div>

        <!-- User Panel -->
        <div class="sidebar-user-panel">
            <div class="user-info">
                <div class="user-avatar">
                    <img src="{{ asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}" alt="User Image">
                    <div class="status-indicator online"></div>
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                </div>
            </div>
            <a href="{{ route('profile.index') }}" class="user-settings">
                <i class="fas fa-cog"></i>
            </a>
        </div>

        <!-- Search Bar -->
        <div class="sidebar-search">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search menu..." class="search-input" id="sidebar-search">
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <div class="nav-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <span class="nav-text">Dashboard</span>
                        <div class="nav-indicator"></div>
                    </a>
                </li>

                <!-- Livestock Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian', 'milker']))
                <li class="nav-item has-submenu {{ request()->is('cows*') || request()->is('milk-records*') || request()->is('health-records*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-cow"></i>
                        </div>
                        <span class="nav-text">Livestock</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('livestock/cows') }}" class="submenu-link {{ request()->is('livestock/cows*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Cattle Management</span>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                        <li class="submenu-item">
                            <a href="{{ url('milk/records') }}" class="submenu-link {{ request()->is('milk/records*') && !request()->is('milk/analytics') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Milk Records</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('milk/analytics') }}" class="submenu-link {{ request()->is('milk/analytics') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Milk Analytics</span>
                                <span class="submenu-badge new">New</span>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                        <li class="submenu-item">
                            <a href="{{ url('livestock/health-records') }}" class="submenu-link {{ request()->is('livestock/health-records*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Health Records</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('livestock/vaccinations') }}" class="submenu-link {{ request()->is('livestock/vaccinations*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Vaccinations</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('livestock/inseminations') }}" class="submenu-link {{ request()->is('livestock/inseminations*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Breeding</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('livestock/calvings') }}" class="submenu-link {{ request()->is('livestock/calvings*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Calvings</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Milk Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                <li class="nav-item has-submenu {{ request()->is('milk-storage*') || request()->is('milk-dispatches*') || request()->is('milk-suppliers*') || request()->is('milk-collections*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-fill-drip"></i>
                        </div>
                        <span class="nav-text">Milk Management</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('milk/storage') }}" class="submenu-link {{ request()->is('milk/storage*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Storage</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('milk/dispatches') }}" class="submenu-link {{ request()->is('milk/dispatches*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Dispatches</span>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                        <li class="submenu-item">
                            <a href="{{ url('milk/suppliers') }}" class="submenu-link {{ request()->is('milk/suppliers*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Suppliers</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('milk/collections') }}" class="submenu-link {{ request()->is('milk/collections*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Collections</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Feed Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                <li class="nav-item has-submenu {{ request()->is('feeds*') || request()->is('feeding-records*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <span class="nav-text">Feed Management</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('feeds') }}" class="submenu-link {{ request()->is('feeds*') && !request()->is('feeds/records*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Feed Inventory</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('feeds/records') }}" class="submenu-link {{ request()->is('feeds/records*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Feeding Records</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Human Resources -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
                <li class="nav-item has-submenu {{ request()->is('employees*') || request()->is('employee-tasks*') || request()->is('employee-attendances*') || request()->is('employee-payrolls*') || request()->is('employee-trainings*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="nav-text">Human Resources</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('employees') }}" class="submenu-link {{ request()->is('employees*') && !request()->is('employees/tasks*') && !request()->is('employees/attendances*') && !request()->is('employees/payrolls*') && !request()->is('employees/trainings*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Employees</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('employees/tasks') }}" class="submenu-link {{ request()->is('employees/tasks*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Task Management</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('employees/attendances') }}" class="submenu-link {{ request()->is('employees/attendances*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Attendance</span>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                        <li class="submenu-item">
                            <a href="{{ url('employees/payrolls') }}" class="submenu-link {{ request()->is('employees/payrolls*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Payroll</span>
                            </a>
                        </li>
                        @endif
                        <li class="submenu-item">
                            <a href="{{ url('employees/trainings') }}" class="submenu-link {{ request()->is('employees/trainings*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Training & Development</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Agricultural Operations -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                <li class="nav-item has-submenu {{ request()->is('fields*') || request()->is('crops*') || request()->is('field-activities*') || request()->is('field-harvests*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <span class="nav-text">Agriculture</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('fields') }}" class="submenu-link {{ request()->is('fields*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Field Management</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('crops') }}" class="submenu-link {{ request()->is('crops*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Crop Planning</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('field-activities') }}" class="submenu-link {{ request()->is('field-activities*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Field Activities</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('field-harvests') }}" class="submenu-link {{ request()->is('field-harvests*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Harvest Records</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Fleet Management -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                <li class="nav-item has-submenu {{ request()->is('vehicles*') || request()->is('milk-transportations*') || request()->is('vehicle-fuel-logs*') || request()->is('vehicle-maintenance-logs*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <span class="nav-text">Fleet Management</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('vehicles') }}" class="submenu-link {{ request()->is('vehicles*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Vehicle Registry</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('milk-transportations') }}" class="submenu-link {{ request()->is('milk-transportations*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Transportation</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('vehicle-fuel-logs') }}" class="submenu-link {{ request()->is('vehicle-fuel-logs*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Fuel Management</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('vehicle-maintenance-logs') }}" class="submenu-link {{ request()->is('vehicle-maintenance-logs*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Maintenance</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Financial Management -->
                @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                <li class="nav-item has-submenu {{ request()->is('chart-of-accounts*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('financial-statements*') || request()->is('budgets*') || request()->is('assets*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <span class="nav-text">Finance</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('chart-of-accounts') }}" class="submenu-link {{ request()->is('chart-of-accounts*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Chart of Accounts</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('journals') }}" class="submenu-link {{ request()->is('journals*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Journal Entries</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('ledgers') }}" class="submenu-link {{ request()->is('ledgers*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>General Ledger</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('financial-statements') }}" class="submenu-link {{ request()->is('financial-statements*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Financial Statements</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('budgets') }}" class="submenu-link {{ request()->is('budgets*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Budget Planning</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('assets') }}" class="submenu-link {{ request()->is('assets*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Asset Management</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Insurance -->
                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
                <li class="nav-item has-submenu {{ request()->is('insurance-providers*') || request()->is('insurance-policies*') || request()->is('insurance-claims*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span class="nav-text">Insurance</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('insurance-providers') }}" class="submenu-link {{ request()->is('insurance-providers*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Providers</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('insurance-policies') }}" class="submenu-link {{ request()->is('insurance-policies*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Policies</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ url('insurance-claims') }}" class="submenu-link {{ request()->is('insurance-claims*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Claims Management</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                <!-- Divider -->
                <li class="nav-divider">
                    <span>Analytics & Reports</span>
                </li>

                <!-- Reports -->
                <li class="nav-item has-submenu {{ request()->is('reports*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span class="nav-text">Reports & Analytics</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ url('reports/farm') }}" class="submenu-link {{ request()->is('reports/farm*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Farm Overview</span>
                            </a>
                        </li>
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                        <li class="submenu-item">
                            <a href="{{ url('reports/milk') }}" class="submenu-link {{ request()->is('reports/milk*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Milk Production</span>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                        <li class="submenu-item">
                            <a href="{{ url('reports/health') }}" class="submenu-link {{ request()->is('reports/health*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Health & Veterinary</span>
                            </a>
                        </li>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                        <li class="submenu-item">
                            <a href="{{ url('reports/financial') }}" class="submenu-link {{ request()->is('reports/financial*') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Financial Reports</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>

                <!-- Divider -->
                <li class="nav-divider">
                    <span>System</span>
                </li>

                <!-- Settings -->
                <li class="nav-item has-submenu {{ request()->is('profile*') || request()->is('change-password*') ? 'active open' : '' }}">
                    <a href="#" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <span class="nav-text">Settings</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="nav-indicator"></div>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ route('profile.index') }}" class="submenu-link {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Profile Settings</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('profile.change-password') }}" class="submenu-link {{ request()->routeIs('profile.change-password') ? 'active' : '' }}">
                                <i class="fas fa-circle submenu-icon"></i>
                                <span>Security</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- Quick Stats -->
        <div class="sidebar-stats">
            <div class="stats-header">
                <h6>Today's Overview</h6>
                <button class="stats-refresh" title="Refresh">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon milk">
                        <i class="fas fa-fill-drip"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value">1,247L</div>
                        <div class="stat-label">Milk Collected</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon health">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value">23</div>
                        <div class="stat-label">Health Checks</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon feed">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value">5.2T</div>
                        <div class="stat-label">Feed Used</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="sidebar-footer">
            <div class="footer-content">
                <div class="app-version">
                    <span>v2.1.0</span>
                </div>
                <div class="footer-links">
                    <a href="#" title="Help">
                        <i class="fas fa-question-circle"></i>
                    </a>
                    <a href="#" title="Support">
                        <i class="fas fa-headset"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</aside>
