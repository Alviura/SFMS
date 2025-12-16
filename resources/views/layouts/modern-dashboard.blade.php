<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'KingSmart Farm') | Farm Management System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.css">
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('css/modern-dashboard.css') }}">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @yield('css')
</head>
<body class="modern-dashboard">
    <div class="dashboard-container">
        <!-- Include Modern Sidebar -->
        @include('layouts.modern-sidebar')

        <!-- Main Content -->
        <main class="main-content" id="main-content">
            <!-- Top Navigation Bar -->
            <header class="top-navbar">
                <div class="navbar-content">
                    <!-- Left Section -->
                    <div class="navbar-left">
                        <button class="sidebar-toggle" id="sidebar-toggle">
                            <i class="feather" data-feather="menu"></i>
                        </button>
                        <div class="breadcrumb-section">
                            <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
                            <nav class="breadcrumb">
                                @yield('breadcrumb')
                            </nav>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="navbar-right">
                        <!-- Search -->
                        <div class="search-container">
                            <div class="search-box">
                                <i class="feather" data-feather="search"></i>
                                <input type="text" placeholder="Search...">
                            </div>
                        </div>

                        <!-- Notifications -->
                        <div class="notification-dropdown">
                            <button class="notification-btn">
                                <i class="feather" data-feather="bell"></i>
                                <span class="notification-badge">{{ $notifications ?? 0 }}</span>
                            </button>
                            <div class="notification-menu">
                                <div class="notification-header">
                                    <h3>Notifications</h3>
                                    <span class="notification-count">{{ $notifications ?? 0 }}</span>
                                </div>
                                <div class="notification-list">
                                    @if(isset($recentNotifications) && count($recentNotifications) > 0)
                                        @foreach($recentNotifications as $notification)
                                            <a href="{{ $notification->link }}" class="notification-item">
                                                <div class="notification-icon">
                                                    <i class="fas {{ $notification->icon }}"></i>
                                                </div>
                                                <div class="notification-content">
                                                    <p>{{ $notification->message }}</p>
                                                    <span>{{ $notification->time }}</span>
                                                </div>
                                            </a>
                                        @endforeach
                                    @else
                                        <div class="notification-empty">
                                            <i class="feather" data-feather="bell-off"></i>
                                            <p>No new notifications</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="notification-footer">
                                    <a href="#">View all notifications</a>
                                </div>
                            </div>
                        </div>

                        <!-- User Profile -->
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <img src="{{ asset('images/default-avatar.png') }}" alt="User Avatar" class="user-avatar">
                                <div class="user-info">
                                    <span class="user-name">{{ Auth::user()->name }}</span>
                                    <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
                                </div>
                                <i class="feather" data-feather="chevron-down"></i>
                            </button>
                            <div class="user-menu">
                                <a href="{{ route('profile') }}" class="user-menu-item">
                                    <i class="feather" data-feather="user"></i>
                                    Profile
                                </a>
                                <a href="{{ route('change-password') }}" class="user-menu-item">
                                    <i class="feather" data-feather="lock"></i>
                                    Change Password
                                </a>
                                <div class="user-menu-divider"></div>
                                <a href="#" class="user-menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="feather" data-feather="log-out"></i>
                                    Sign out
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Page Header -->
                @hasSection('content_header')
                <div class="page-header">
                    @yield('content_header')
                </div>
                @endif

                <!-- Main Content -->
                <div class="main-wrapper">
                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="feather" data-feather="check-circle"></i>
                            {{ session('success') }}
                            <button type="button" class="alert-close">
                                <i class="feather" data-feather="x"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-error">
                            <i class="feather" data-feather="alert-circle"></i>
                            {{ session('error') }}
                            <button type="button" class="alert-close">
                                <i class="feather" data-feather="x"></i>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-error">
                            <i class="feather" data-feather="alert-triangle"></i>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="alert-close">
                                <i class="feather" data-feather="x"></i>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            <footer class="main-footer">
                <div class="footer-content">
                    <p>&copy; {{ date('Y') }} KingSmart Farm. All rights reserved.</p>
                    <p>Farm Management System v2.0</p>
                </div>
            </footer>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.js"></script>
    <script src="{{ asset('js/modern-dashboard.js') }}"></script>
    
    @yield('js')

    <script>
        // Initialize Feather Icons
        feather.replace();

        // Initialize modern dashboard functionality
        document.addEventListener('DOMContentLoaded', function() {
            ModernDashboard.init();
        });
    </script>
</body>
</html>
