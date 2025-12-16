<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'KingSmart Farm') | Farm Management System</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('css/responsive-dashboard.css') }}">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- ApexCharts for modern charts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    @yield('css')
</head>
<body class="dashboard-body">
    <div class="dashboard-wrapper">
        <!-- Mobile Header -->
        <div class="mobile-header d-lg-none">
            <div class="mobile-header-content">
                <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div class="mobile-brand">
                    <img src="{{ asset('vendor/adminlte/dist/img/AdminLTELogo.png') }}" alt="Logo" class="mobile-logo">
                    <span class="mobile-brand-text">KingSmart Farm</span>
                </div>
                <div class="mobile-user">
                    <div class="dropdown">
                        <button class="mobile-user-btn" type="button" data-bs-toggle="dropdown">
                            <img src="{{ asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}" alt="User" class="mobile-user-avatar">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fas fa-user"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay d-lg-none" id="sidebar-overlay"></div>

        <!-- Sidebar -->
        @include('layouts.responsive-sidebar')

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Desktop Header -->
            <header class="main-header d-none d-lg-flex">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="breadcrumb-container">
                        @yield('breadcrumbs')
                    </div>
                </div>
                <div class="header-center">
                    <div class="search-container">
                        <div class="search-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="search-input" placeholder="Search animals, records, employees...">
                            <kbd class="search-shortcut">Ctrl + K</kbd>
                        </div>
                    </div>
                </div>
                <div class="header-right">
                    <!-- Notifications -->
                    <div class="header-item dropdown">
                        <button class="header-btn" type="button" data-bs-toggle="dropdown">
                            <i class="far fa-bell"></i>
                            <span class="badge badge-danger">{{ $notifications ?? 3 }}</span>
                        </button>
                        <div class="dropdown-menu notification-dropdown">
                            <div class="notification-header">
                                <h6>Notifications</h6>
                                <span class="badge">{{ $notifications ?? 3 }} new</span>
                            </div>
                            <div class="notification-list">
                                @if(isset($recentNotifications) && count($recentNotifications) > 0)
                                    @foreach($recentNotifications as $notification)
                                        <a href="{{ $notification->link }}" class="notification-item">
                                            <div class="notification-icon {{ $notification->type }}">
                                                <i class="fas {{ $notification->icon }}"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">{{ $notification->title }}</div>
                                                <div class="notification-message">{{ $notification->message }}</div>
                                                <div class="notification-time">{{ $notification->time }}</div>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="notification-item">
                                        <div class="notification-icon info">
                                            <i class="fas fa-cow"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title">Milk Production Alert</div>
                                            <div class="notification-message">Daily milk target achieved</div>
                                            <div class="notification-time">2 minutes ago</div>
                                        </div>
                                    </div>
                                    <div class="notification-item">
                                        <div class="notification-icon warning">
                                            <i class="fas fa-heartbeat"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title">Health Check Due</div>
                                            <div class="notification-message">5 animals need health checkup</div>
                                            <div class="notification-time">1 hour ago</div>
                                        </div>
                                    </div>
                                    <div class="notification-item">
                                        <div class="notification-icon success">
                                            <i class="fas fa-seedling"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title">Feed Inventory</div>
                                            <div class="notification-message">Feed stock replenished successfully</div>
                                            <div class="notification-time">3 hours ago</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="notification-footer">
                                <a href="#" class="view-all-btn">View All Notifications</a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="header-item dropdown">
                        <button class="header-btn" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="dropdown-menu quick-actions-dropdown">
                            <div class="quick-actions-header">
                                <h6>Quick Actions</h6>
                            </div>
                            <div class="quick-actions-grid">
                                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian', 'milker']))
                                <a href="{{ url('cows/create') }}" class="quick-action-item">
                                    <i class="fas fa-cow"></i>
                                    <span>Add Cow</span>
                                </a>
                                @endif
                                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'milker']))
                                <a href="{{ url('milk-records/create') }}" class="quick-action-item">
                                    <i class="fas fa-fill-drip"></i>
                                    <span>Record Milk</span>
                                </a>
                                @endif
                                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'veterinarian']))
                                <a href="{{ url('health-records/create') }}" class="quick-action-item">
                                    <i class="fas fa-heartbeat"></i>
                                    <span>Health Record</span>
                                </a>
                                @endif
                                @if(in_array(Auth::user()->role, ['admin', 'farm_manager', 'accountant']))
                                <a href="{{ url('employees/create') }}" class="quick-action-item">
                                    <i class="fas fa-user-plus"></i>
                                    <span>Add Employee</span>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="header-item dropdown user-dropdown">
                        <button class="user-btn" type="button" data-bs-toggle="dropdown">
                            <img src="{{ asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}" alt="User" class="user-avatar">
                            <div class="user-info">
                                <div class="user-name">{{ Auth::user()->name }}</div>
                                <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                            </div>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu user-menu">
                            <div class="user-menu-header">
                                <img src="{{ asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}" alt="User" class="user-menu-avatar">
                                <div class="user-menu-info">
                                    <div class="user-menu-name">{{ Auth::user()->name }}</div>
                                    <div class="user-menu-email">{{ Auth::user()->email }}</div>
                                </div>
                            </div>
                            <div class="user-menu-body">
                                <a href="{{ route('profile.index') }}" class="user-menu-item">
                                    <i class="fas fa-user"></i>
                                    <span>Profile Settings</span>
                                </a>
                                <a href="{{ route('profile.change-password') }}" class="user-menu-item">
                                    <i class="fas fa-lock"></i>
                                    <span>Change Password</span>
                                </a>
                                <a href="#" class="user-menu-item">
                                    <i class="fas fa-cog"></i>
                                    <span>Preferences</span>
                                </a>
                            </div>
                            <div class="user-menu-footer">
                                <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Sign Out</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="page-content">
                <!-- Page Header -->
                @hasSection('page_header')
                <div class="page-header">
                    <div class="page-header-content">
                        @yield('page_header')
                    </div>
                </div>
                @endif

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-modern alert-dismissible">
                        <div class="alert-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title">Success!</div>
                            <div class="alert-message">{{ session('success') }}</div>
                        </div>
                        <button type="button" class="alert-close" data-bs-dismiss="alert">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-modern alert-dismissible">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title">Error!</div>
                            <div class="alert-message">{{ session('error') }}</div>
                        </div>
                        <button type="button" class="alert-close" data-bs-dismiss="alert">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                <!-- Main Content -->
                <div class="content-container">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- SCRIPTS -->
    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Responsive JS -->
    <script src="{{ asset('js/responsive-dashboard.js') }}"></script>
    
    @yield('js')
</body>
</html>
