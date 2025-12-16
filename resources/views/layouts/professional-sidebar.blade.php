<!-- Professional Sidebar Container -->
<aside class="professional-sidebar">
    <!-- Brand Header -->
    <div class="sidebar-brand">
        <div class="brand-logo">
            <div class="logo-circle">
                <i class="fas fa-leaf"></i>
            </div>
            <div class="brand-text">
                <div class="brand-title">KINGSMART FARM</div>
                <div class="brand-subtitle">CMS</div>
                <div class="brand-description">Farm Management System</div>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="sidebar-search">
        <div class="search-wrapper">
            <input type="text" class="form-control search-input" placeholder="Search..." id="sidebarSearch">
            <i class="fas fa-search search-icon"></i>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <!-- Dashboard -->
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- Livestock Management -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian', 'milker']))
            <li class="nav-item has-submenu {{ request()->is('cows*') || request()->is('milk-records*') || request()->is('health-records*') || request()->is('vaccinations*') || request()->is('inseminations*') || request()->is('calvings*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-cow"></i>
                    <span class="nav-text">Livestock</span>
                    <span class="item-count">{{ $totalCows ?? 0 }}</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('cows') }}" class="nav-link {{ request()->is('cows*') ? 'active' : '' }}">
                            <span class="nav-text">Cows</span>
                        </a>
                    </li>
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                    <li class="nav-item">
                        <a href="{{ url('milk-records') }}" class="nav-link {{ request()->is('milk-records*') && !request()->is('milk-production-analytics') ? 'active' : '' }}">
                            <span class="nav-text">Milk Records</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('milk-production-analytics') }}" class="nav-link {{ request()->is('milk-production-analytics') ? 'active' : '' }}">
                            <span class="nav-text">Milk Analytics</span>
                        </a>
                    </li>
                    @endif
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                    <li class="nav-item">
                        <a href="{{ url('health-records') }}" class="nav-link {{ request()->is('health-records*') ? 'active' : '' }}">
                            <span class="nav-text">Health Records</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('vaccinations') }}" class="nav-link {{ request()->is('vaccinations*') ? 'active' : '' }}">
                            <span class="nav-text">Vaccinations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('inseminations') }}" class="nav-link {{ request()->is('inseminations*') ? 'active' : '' }}">
                            <span class="nav-text">Inseminations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('calvings') }}" class="nav-link {{ request()->is('calvings*') ? 'active' : '' }}">
                            <span class="nav-text">Calvings</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            <!-- Employees -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
            <li class="nav-item has-submenu {{ request()->is('employees*') || request()->is('employee-tasks*') || request()->is('employee-attendances*') || request()->is('employee-payrolls*') || request()->is('employee-trainings*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                    <span class="nav-text">Employees</span>
                    <span class="item-count">{{ $totalEmployees ?? 0 }}</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('employees') }}" class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                            <span class="nav-text">Employees</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('employee-tasks') }}" class="nav-link {{ request()->is('employee-tasks*') ? 'active' : '' }}">
                            <span class="nav-text">Tasks</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('employee-attendances') }}" class="nav-link {{ request()->is('employee-attendances*') ? 'active' : '' }}">
                            <span class="nav-text">Attendance</span>
                        </a>
                    </li>
                    @if(in_array(Auth::user()->role, ['admin', 'accountant']))
                    <li class="nav-item">
                        <a href="{{ url('employee-payrolls') }}" class="nav-link {{ request()->is('employee-payrolls*') ? 'active' : '' }}">
                            <span class="nav-text">Payroll</span>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a href="{{ url('employee-trainings') }}" class="nav-link {{ request()->is('employee-trainings*') ? 'active' : '' }}">
                            <span class="nav-text">Trainings</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Families (Feed Management) -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
            <li class="nav-item has-submenu {{ request()->is('feeds*') || request()->is('feeding-records*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-utensils"></i>
                    <span class="nav-text">Feed Management</span>
                    <span class="item-count">2</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('feeds') }}" class="nav-link {{ request()->is('feeds*') ? 'active' : '' }}">
                            <span class="nav-text">Feeds</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('feeding-records') }}" class="nav-link {{ request()->is('feeding-records*') ? 'active' : '' }}">
                            <span class="nav-text">Feeding Records</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Visitors (Milk Management) -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
            <li class="nav-item has-submenu {{ request()->is('milk-storage*') || request()->is('milk-dispatches*') || request()->is('milk-suppliers*') || request()->is('milk-collections*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-fill-drip"></i>
                    <span class="nav-text">Milk Management</span>
                    <span class="item-count">0</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('milk-storage') }}" class="nav-link {{ request()->is('milk-storage*') ? 'active' : '' }}">
                            <span class="nav-text">Milk Storage</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('milk-dispatches') }}" class="nav-link {{ request()->is('milk-dispatches*') ? 'active' : '' }}">
                            <span class="nav-text">Milk Dispatches</span>
                        </a>
                    </li>
                    @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
                    <li class="nav-item">
                        <a href="{{ url('milk-suppliers') }}" class="nav-link {{ request()->is('milk-suppliers*') ? 'active' : '' }}">
                            <span class="nav-text">Milk Suppliers</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('milk-collections') }}" class="nav-link {{ request()->is('milk-collections*') ? 'active' : '' }}">
                            <span class="nav-text">Milk Collections</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            <!-- Attendance (Field Management) -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
            <li class="nav-item has-submenu {{ request()->is('fields*') || request()->is('crops*') || request()->is('field-activities*') || request()->is('field-harvests*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-seedling"></i>
                    <span class="nav-text">Field Management</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('fields') }}" class="nav-link {{ request()->is('fields*') ? 'active' : '' }}">
                            <span class="nav-text">Fields</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('crops') }}" class="nav-link {{ request()->is('crops*') ? 'active' : '' }}">
                            <span class="nav-text">Crops</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('field-activities') }}" class="nav-link {{ request()->is('field-activities*') ? 'active' : '' }}">
                            <span class="nav-text">Activities</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('field-harvests') }}" class="nav-link {{ request()->is('field-harvests*') ? 'active' : '' }}">
                            <span class="nav-text">Harvests</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Events (Vehicle Management) -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager']))
            <li class="nav-item has-submenu {{ request()->is('vehicles*') || request()->is('milk-transportations*') || request()->is('vehicle-fuel-logs*') || request()->is('vehicle-maintenance-logs*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-truck"></i>
                    <span class="nav-text">Vehicles</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('vehicles') }}" class="nav-link {{ request()->is('vehicles*') ? 'active' : '' }}">
                            <span class="nav-text">Vehicles</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('milk-transportations') }}" class="nav-link {{ request()->is('milk-transportations*') ? 'active' : '' }}">
                            <span class="nav-text">Milk Transportation</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('vehicle-fuel-logs') }}" class="nav-link {{ request()->is('vehicle-fuel-logs*') ? 'active' : '' }}">
                            <span class="nav-text">Fuel Logs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('vehicle-maintenance-logs') }}" class="nav-link {{ request()->is('vehicle-maintenance-logs*') ? 'active' : '' }}">
                            <span class="nav-text">Maintenance Logs</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Meetings (Financial Management) -->
            @if(in_array(Auth::user()->role, ['admin', 'accountant']))
            <li class="nav-item has-submenu {{ request()->is('chart-of-accounts*') || request()->is('journals*') || request()->is('ledgers*') || request()->is('financial-statements*') || request()->is('budgets*') || request()->is('assets*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-money-bill-wave"></i>
                    <span class="nav-text">Finance</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('chart-of-accounts') }}" class="nav-link {{ request()->is('chart-of-accounts*') ? 'active' : '' }}">
                            <span class="nav-text">Chart of Accounts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('journals') }}" class="nav-link {{ request()->is('journals*') ? 'active' : '' }}">
                            <span class="nav-text">Journals</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('ledgers') }}" class="nav-link {{ request()->is('ledgers*') ? 'active' : '' }}">
                            <span class="nav-text">Ledgers</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('financial-statements') }}" class="nav-link {{ request()->is('financial-statements*') ? 'active' : '' }}">
                            <span class="nav-text">Financial Statements</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('budgets') }}" class="nav-link {{ request()->is('budgets*') ? 'active' : '' }}">
                            <span class="nav-text">Budgets</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('assets') }}" class="nav-link {{ request()->is('assets*') ? 'active' : '' }}">
                            <span class="nav-text">Assets</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Insurance -->
            @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
            <li class="nav-item has-submenu {{ request()->is('insurance-providers*') || request()->is('insurance-policies*') || request()->is('insurance-claims*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-shield-alt"></i>
                    <span class="nav-text">Insurance</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ url('insurance-providers') }}" class="nav-link {{ request()->is('insurance-providers*') ? 'active' : '' }}">
                            <span class="nav-text">Providers</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('insurance-policies') }}" class="nav-link {{ request()->is('insurance-policies*') ? 'active' : '' }}">
                            <span class="nav-text">Policies</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('insurance-claims') }}" class="nav-link {{ request()->is('insurance-claims*') ? 'active' : '' }}">
                            <span class="nav-text">Claims</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Home Fellowships (Reports) -->
            <li class="nav-item">
                <a href="{{ url('reports/farm') }}" class="nav-link {{ request()->is('reports*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>

            <!-- Ministries -->
            <li class="nav-item has-submenu {{ request()->is('profile*') || request()->is('change-password*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-cog"></i>
                    <span class="nav-text">Settings</span>
                    <i class="nav-arrow fas fa-chevron-right"></i>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-item">
                        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <span class="nav-text">Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile.change-password') }}" class="nav-link {{ request()->routeIs('profile.change-password') ? 'active' : '' }}">
                            <span class="nav-text">Change Password</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="footer-links">
            <a href="https://www.github.com" target="_blank"><i class="fab fa-github"></i></a>
            <a href="https://www.gitlab.com" target="_blank"><i class="fab fa-gitlab"></i></a>
            <a href="https://www.slack.com" target="_blank"><i class="fab fa-slack"></i></a>
            <a href="https://www.linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
            <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.behance.net" target="_blank"><i class="fab fa-behance"></i></a>
            <a href="https://www.dribbble.com" target="_blank"><i class="fab fa-dribbble"></i></a>
            <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
            <a href="https://www.twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        </div>
        <div class="footer-time">
            <span id="currentTime">11:19 AM</span>
        </div>
    </div>
</aside>

<!-- Sidebar Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
