<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Farm Management System') }}</title>
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #1e3a5f;
            --secondary-color: #2c5282;
            --accent-color: #4299e1;
            --text-light: #ffffff;
            --sidebar-width: 260px;
            --topbar-height: 70px;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        
        /* Topbar Styles */
        .modern-topbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            padding: 0 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .topbar-logo {
            color: var(--text-light);
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .topbar-search {
            flex: 1;
            max-width: 500px;
            margin: 0 2rem;
        }
        
        .topbar-search input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--text-light);
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            width: 100%;
        }
        
        .topbar-search input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .topbar-icon {
            color: var(--text-light);
            font-size: 1.2rem;
            cursor: pointer;
            position: relative;
            transition: transform 0.2s;
        }
        
        .topbar-icon:hover {
            transform: scale(1.1);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e53e3e;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Sidebar Styles */
        .modern-sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            width: var(--sidebar-width);
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            bottom: 0;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 999;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .menu-section-title {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            padding: 1rem 1.5rem 0.5rem;
            letter-spacing: 1px;
        }
        
        .menu-item {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            border-left-color: var(--accent-color);
        }
        
        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: var(--text-light);
            border-left-color: var(--accent-color);
        }
        
        .menu-item i {
            width: 20px;
            font-size: 1.1rem;
        }
        
        .menu-submenu {
            padding-left: 3rem;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 2rem;
            min-height: calc(100vh - var(--topbar-height));
        }
        
        /* Card Styles */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        
        .stat-card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-card-title {
            color: #718096;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        
        .stat-card-value {
            color: #2d3748;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-card-footer {
            color: #718096;
            font-size: 0.875rem;
        }
        
        .bg-blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .bg-green {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
        }
        
        .bg-orange {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
        }
        
        .bg-purple {
            background: linear-gradient(135deg, #9f7aea 0%, #805ad5 100%);
            color: white;
        }
        
        /* Section Card */
        .section-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        /* Table Styles */
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .modern-table thead th {
            background: #f7fafc;
            color: #4a5568;
            font-weight: 600;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
            font-size: 0.875rem;
            text-transform: uppercase;
        }
        
        .modern-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            color: #2d3748;
        }
        
        .modern-table tbody tr:hover {
            background: #f7fafc;
        }
        
        /* Alert Styles */
        .alert-item {
            padding: 1rem;
            border-left: 4px solid;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .alert-warning {
            border-left-color: #ed8936;
            background: #fffaf0;
        }
        
        .alert-danger {
            border-left-color: #f56565;
            background: #fff5f5;
        }
        
        .alert-info {
            border-left-color: #4299e1;
            background: #ebf8ff;
        }
        
        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        /* Scrollbar Styling */
        .modern-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .modern-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .modern-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        
        .modern-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Modern Topbar -->
    <div class="modern-topbar">
        <a href="{{ route('dashboard') }}" class="topbar-logo">
            <i class="fas fa-seedling"></i>
            <span>Farm Management System</span>
        </a>
        
        <div class="topbar-search">
            <input type="text" class="form-control" placeholder="Search farms, batches, reports...">
        </div>
        
        <div class="topbar-actions">
            <div class="topbar-icon">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">5</span>
            </div>
            <div class="topbar-icon">
                <i class="fas fa-envelope"></i>
                <span class="notification-badge">3</span>
            </div>
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="d-none d-md-block">
                    <div style="color: white; font-size: 0.9rem;">{{ auth()->user()->name }}</div>
                    <div style="color: rgba(255,255,255,0.6); font-size: 0.75rem;">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </div>
            <div class="topbar-icon">
                <i class="fas fa-cog"></i>
            </div>
        </div>
    </div>
    
    <!-- Modern Sidebar -->
    <div class="modern-sidebar">
        <div class="sidebar-menu">
            <!-- Dashboard Section -->
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <!-- Poultry Management -->
            <div class="menu-section-title">Poultry Management</div>
            <a href="{{ route('poultry.farms.index') }}" class="menu-item {{ request()->routeIs('poultry.farms.*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i>
                <span>Farms & Houses</span>
            </a>
            <a href="{{ route('poultry.batches.index') }}" class="menu-item {{ request()->routeIs('poultry.batches.*') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i>
                <span>Batches</span>
            </a>
            <a href="{{ route('poultry.egg-collections.index') }}" class="menu-item {{ request()->routeIs('poultry.egg-collections.*') ? 'active' : '' }}">
                <i class="fas fa-egg"></i>
                <span>Egg Production</span>
            </a>
            <a href="{{ route('poultry.health-records.index') }}" class="menu-item {{ request()->routeIs('poultry.health-records.*') ? 'active' : '' }}">
                <i class="fas fa-notes-medical"></i>
                <span>Health Records</span>
            </a>
            <a href="{{ route('poultry.feeds.index') }}" class="menu-item {{ request()->routeIs('poultry.feeds.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i>
                <span>Feed & Inventory</span>
            </a>
            
            <!-- Dairy Management -->
            <div class="menu-section-title">Dairy Management</div>
            <a href="{{ url('/cows') }}" class="menu-item">
                <i class="fas fa-cow"></i>
                <span>Cattle Management</span>
            </a>
            <a href="{{ url('/milk-records') }}" class="menu-item">
                <i class="fas fa-glass-whiskey"></i>
                <span>Milk Production</span>
            </a>
            <a href="{{ url('/health-records') }}" class="menu-item">
                <i class="fas fa-heartbeat"></i>
                <span>Health Records</span>
            </a>
            <a href="{{ url('/feeds') }}" class="menu-item">
                <i class="fas fa-seedling"></i>
                <span>Feed Management</span>
            </a>
            
            <!-- Financial Management -->
            <div class="menu-section-title">Finance</div>
            <a href="{{ route('poultry.invoices.index') }}" class="menu-item {{ request()->routeIs('poultry.invoices.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Invoices</span>
            </a>
            <a href="{{ route('poultry.payments.index') }}" class="menu-item {{ request()->routeIs('poultry.payments.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payments</span>
            </a>
            <a href="{{ route('poultry.profitability.index') }}" class="menu-item {{ request()->routeIs('poultry.profitability.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Profitability</span>
            </a>
            <a href="{{ route('poultry.budgets.index') }}" class="menu-item {{ request()->routeIs('poultry.budgets.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i>
                <span>Budgets</span>
            </a>
            
            <!-- Analytics & Reports -->
            <div class="menu-section-title">Analytics</div>
            <a href="{{ route('poultry.analytics.production.index') }}" class="menu-item {{ request()->routeIs('poultry.analytics.production.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Production Analytics</span>
            </a>
            <a href="{{ route('poultry.analytics.financial.index') }}" class="menu-item {{ request()->routeIs('poultry.analytics.financial.*') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Financial Analytics</span>
            </a>
            <a href="{{ route('poultry.reports.cost.index') }}" class="menu-item {{ request()->routeIs('poultry.reports.cost.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i>
                <span>Cost Reports</span>
            </a>
            <a href="{{ route('poultry.reports.builder.index') }}" class="menu-item {{ request()->routeIs('poultry.reports.builder.*') ? 'active' : '' }}">
                <i class="fas fa-tools"></i>
                <span>Report Builder</span>
            </a>
            
            <!-- Settings -->
            <div class="menu-section-title">Settings</div>
            <a href="#" class="menu-item">
                <i class="fas fa-user-shield"></i>
                <span>User Management</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-cog"></i>
                <span>System Settings</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content Area -->
    <div class="main-content">
        @yield('content')
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    
    @yield('scripts')
</body>
</html>
