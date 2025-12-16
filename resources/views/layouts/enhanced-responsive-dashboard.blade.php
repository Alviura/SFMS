<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'KingSmart Farm') | Enhanced Farm Management System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Enhanced Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('css/enhanced-responsive-dashboard.css') }}">
    
    <!-- Chart Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
    
    @yield('css')
    
    <style>
        /* Toast Notifications Styles */
        .toast-container {
            position: fixed;
            top: var(--space-4);
            right: var(--space-4);
            z-index: var(--z-tooltip);
            max-width: 400px;
        }
        
        .toast-notification {
            display: flex;
            align-items: flex-start;
            gap: var(--space-3);
            padding: var(--space-4);
            margin-bottom: var(--space-2);
            background: var(--color-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border-left: 4px solid var(--color-primary);
            transform: translateX(100%);
            transition: var(--transition-all);
        }
        
        .toast-notification.show {
            transform: translateX(0);
        }
        
        .toast-success {
            border-left-color: var(--color-emerald-500);
        }
        
        .toast-error {
            border-left-color: var(--color-rose-500);
        }
        
        .toast-warning {
            border-left-color: var(--color-amber-500);
        }
        
        .toast-info {
            border-left-color: var(--color-cyan-500);
        }
        
        .toast-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: var(--radius-full);
            flex-shrink: 0;
        }
        
        .toast-success .toast-icon {
            background: var(--color-emerald-50);
            color: var(--color-emerald-600);
        }
        
        .toast-error .toast-icon {
            background: var(--color-rose-50);
            color: var(--color-rose-600);
        }
        
        .toast-warning .toast-icon {
            background: var(--color-amber-50);
            color: var(--color-amber-600);
        }
        
        .toast-info .toast-icon {
            background: var(--color-cyan-50);
            color: var(--color-cyan-600);
        }
        
        .toast-content {
            flex: 1;
            min-width: 0;
        }
        
        .toast-message {
            font-size: var(--font-size-sm);
            color: var(--color-gray-800);
            line-height: 1.4;
        }
        
        .toast-close {
            background: transparent;
            border: none;
            padding: var(--space-1);
            margin: -var(--space-1);
            color: var(--color-gray-400);
            cursor: pointer;
            transition: var(--transition-colors);
            border-radius: var(--radius-sm);
        }
        
        .toast-close:hover {
            background: var(--color-gray-100);
            color: var(--color-gray-600);
        }
        
        /* Scroll to Top Button */
        .scroll-to-top-btn {
            position: fixed;
            bottom: var(--space-6);
            right: var(--space-6);
            width: 48px;
            height: 48px;
            background: var(--gradient-primary);
            color: var(--color-white);
            border: none;
            border-radius: var(--radius-full);
            box-shadow: var(--shadow-lg);
            cursor: pointer;
            transition: var(--transition-all);
            z-index: var(--z-fixed);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
        }
        
        .scroll-to-top-btn.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .scroll-to-top-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }
        
        /* Enhanced Theme Toggle */
        .theme-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background: transparent;
            border: none;
            border-radius: var(--radius-md);
            color: var(--color-gray-500);
            cursor: pointer;
            transition: var(--transition-all);
        }
        
        .theme-toggle:hover {
            background: var(--color-gray-100);
            color: var(--color-gray-700);
        }
        
        /* Header scrolled state */
        .main-header.scrolled {
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        /* Page loaded animation */
        body.page-loaded {
            animation: pageLoad 0.5s ease-out;
        }
        
        @keyframes pageLoad {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Animation classes */
        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out;
        }
        
        .animate-slideUp {
            animation: slideUp 0.6s ease-out;
        }
        
        .animate-slideLeft {
            animation: slideLeft 0.6s ease-out;
        }
        
        .animate-slideRight {
            animation: slideRight 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Dark Theme Variables */
        [data-theme="dark"] {
            --color-white: #1F2937;
            --bg-primary: #1F2937;
            --bg-secondary: #111827;
            --bg-sidebar: #1F2937;
            --color-gray-50: #374151;
            --color-gray-100: #4B5563;
            --color-gray-200: #6B7280;
            --color-gray-800: #F9FAFB;
            --color-gray-600: #D1D5DB;
            --color-gray-500: #9CA3AF;
            --color-gray-700: #E5E7EB;
        }
        
        /* Loading skeleton improvements */
        .skeleton.loaded {
            animation: skeletonFadeOut 0.3s ease-out forwards;
        }
        
        @keyframes skeletonFadeOut {
            to {
                opacity: 0;
                transform: scale(0.95);
            }
        }
        
        /* Enhanced button hover effects */
        .btn-modern:hover {
            transform: translateY(-1px);
        }
        
        .btn-modern:active {
            transform: translateY(0);
        }
        
        /* Enhanced card animations */
        .dashboard-card,
        .metric-card {
            animation: cardEntry 0.6s ease-out;
        }
        
        @keyframes cardEntry {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="dashboard-body">
    <div class="dashboard-wrapper">
        <!-- Mobile Header -->
        <div class="mobile-header d-lg-none">
            <div class="mobile-header-content">
                <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle mobile menu">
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
                        <button class="mobile-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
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

        <!-- Enhanced Sidebar -->
        @include('layouts.responsive-sidebar')

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Enhanced Desktop Header -->
            <header class="main-header d-none d-lg-flex">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="breadcrumb-container">
                        @hasSection('breadcrumbs')
                            @yield('breadcrumbs')
                        @else
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Home')</li>
                                </ol>
                            </nav>
                        @endif
                    </div>
                </div>
                
                <div class="header-center">
                    <div class="search-container">
                        <div class="search-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="search-input" placeholder="Search animals, records, employees..." aria-label="Global search">
                            <kbd class="search-shortcut">Ctrl + K</kbd>
                        </div>
                    </div>
                </div>
                
                <div class="header-right">
                    <!-- Theme Toggle -->
                    <div class="header-item">
                        <button class="theme-toggle" id="theme-toggle" title="Toggle theme" aria-label="Toggle dark/light theme">
                            <i class="fas fa-moon"></i>
                        </button>
                    </div>

                    <!-- Notifications -->
                    <div class="header-item dropdown">
                        <button class="header-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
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
                        <button class="header-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Quick actions">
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
                        <button class="user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                <div class="page-header" data-animate="slideUp">
                    <div class="page-header-content">
                        @yield('page_header')
                    </div>
                </div>
                @endif

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-modern alert-dismissible" data-autohide="true">
                        <div class="alert-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title">Success!</div>
                            <div class="alert-message">{{ session('success') }}</div>
                        </div>
                        <button type="button" class="alert-close" data-bs-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-modern alert-dismissible" data-autohide="true">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title">Error!</div>
                            <div class="alert-message">{{ session('error') }}</div>
                        </div>
                        <button type="button" class="alert-close" data-bs-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-modern alert-dismissible" data-autohide="true">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title">Warning!</div>
                            <div class="alert-message">{{ session('warning') }}</div>
                        </div>
                        <button type="button" class="alert-close" data-bs-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-modern alert-dismissible" data-autohide="true">
                        <div class="alert-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title">Info!</div>
                            <div class="alert-message">{{ session('info') }}</div>
                        </div>
                        <button type="button" class="alert-close" data-bs-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                <!-- Main Content -->
                <div class="content-container" data-animate="fadeIn">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Loading Overlay (Optional) -->
    <div id="loading-overlay" class="loading-overlay" style="display: none;">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <div class="loading-text">Loading...</div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Enhanced Responsive Dashboard JS -->
    <script src="{{ asset('js/enhanced-responsive-dashboard.js') }}"></script>
    
    <!-- Custom Page Scripts -->
    @yield('js')
    
    <!-- Additional inline styles for loading overlay -->
    <style>
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .loading-spinner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-4);
        }
        
        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid var(--color-gray-200);
            border-top: 4px solid var(--color-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-text {
            font-size: var(--font-size-sm);
            font-weight: var(--font-weight-medium);
            color: var(--color-gray-600);
        }
        
        /* Breadcrumb Styling */
        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
            font-size: var(--font-size-sm);
        }
        
        .breadcrumb-item {
            color: var(--color-gray-500);
        }
        
        .breadcrumb-item a {
            color: var(--color-gray-600);
            text-decoration: none;
            transition: var(--transition-colors);
        }
        
        .breadcrumb-item a:hover {
            color: var(--color-primary);
        }
        
        .breadcrumb-item.active {
            color: var(--color-gray-800);
            font-weight: var(--font-weight-medium);
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: '/';
            color: var(--color-gray-400);
        }
    </style>
</body>
</html>
