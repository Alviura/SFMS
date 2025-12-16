<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard') | KingSmart Farm</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Professional Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/professional-dashboard.css') }}">
    
    @yield('css')
</head>
<body class="professional-dashboard-body">
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        @include('layouts.professional-sidebar')
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="header-left">
                    <button class="sidebar-toggle btn btn-link" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
                </div>
                
                <div class="header-right">
                    <!-- Notifications -->
                    <div class="header-item">
                        <button class="btn btn-link position-relative" id="notificationDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                0
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <div class="dropdown-header">
                                <i class="fas fa-bell me-2"></i>Notifications
                            </div>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-item-text text-center py-3">
                                <i class="fas fa-bell-slash text-muted fa-2x mb-2"></i>
                                <p class="text-muted mb-0">No new notifications</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Messages -->
                    <div class="header-item">
                        <button class="btn btn-link position-relative" id="messageDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-envelope"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end message-dropdown">
                            <div class="dropdown-header">
                                <i class="fas fa-envelope me-2"></i>Messages
                            </div>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-item-text text-center py-3">
                                <i class="fas fa-inbox text-muted fa-2x mb-2"></i>
                                <p class="text-muted mb-0">No new messages</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Profile -->
                    <div class="header-item user-profile">
                        <button class="btn btn-link d-flex align-items-center" id="userDropdown" data-bs-toggle="dropdown">
                            <div class="user-avatar me-2">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="user-name">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end user-dropdown">
                            <div class="dropdown-header">
                                <div class="user-info">
                                    <div class="user-avatar-large">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="user-details">
                                        <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                                        <small class="text-muted">{{ ucfirst(Auth::user()->role) }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('profile.index') }}">
                                <i class="fas fa-user me-2"></i>Profile
                            </a>
                            <a class="dropdown-item" href="{{ route('profile.change-password') }}">
                                <i class="fas fa-lock me-2"></i>Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <div class="page-content">
                @yield('content')
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Professional Dashboard JS -->
    <script src="{{ asset('js/professional-dashboard.js') }}"></script>
    
    @yield('js')
</body>
</html>
