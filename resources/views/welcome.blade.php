<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zealot Agriworks - Complete Dairy & Poultry Farm Management System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Particles.js -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --farm-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --poultry-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --dairy-gradient: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #00f2fe;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            --font-primary: 'Poppins', sans-serif;
            --font-secondary: 'Inter', sans-serif;
            
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-2xl: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
            
            --rounded-lg: 1rem;
            --rounded-xl: 1.5rem;
            --rounded-2xl: 2rem;
            
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            --spacing-xl: 3rem;
            --spacing-2xl: 4rem;
            --spacing-3xl: 6rem;
            
            --transition-base: 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: var(--font-secondary);
            line-height: 1.6;
            color: var(--gray-800);
            background: var(--gray-50);
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-lg);
        }

        .text-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-hover {
            transition: all var(--transition-base);
            cursor: pointer;
        }

        .card-hover:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-2xl);
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: var(--rounded-lg);
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: var(--spacing-sm) 0;
            transition: all var(--transition-base);
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow);
        }

        .navbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 var(--spacing-lg);
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            font-family: var(--font-primary);
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--farm-gradient);
            border-radius: var(--rounded-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: var(--spacing-xl);
            align-items: center;
        }

        .nav-link {
            position: relative;
            padding: var(--spacing-xs) var(--spacing-sm);
            color: var(--gray-700);
            text-decoration: none;
            font-weight: 500;
            transition: all var(--transition-base);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: var(--rounded-lg);
            transition: all var(--transition-base);
            transform: translateX(-50%);
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-buttons {
            display: flex;
            gap: var(--spacing-sm);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-xs);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--rounded-lg);
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all var(--transition-base);
            cursor: pointer;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: var(--shadow);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 4px;
            background: none;
            border: none;
            cursor: pointer;
            padding: var(--spacing-xs);
        }

        .mobile-menu-btn span {
            width: 25px;
            height: 3px;
            background: var(--gray-800);
            transition: all var(--transition-base);
            border-radius: var(--rounded-lg);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.1);
            z-index: 1;
        }

        .particles-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-3xl);
            align-items: center;
            min-height: 100vh;
            padding: var(--spacing-3xl) 0;
        }

        .hero-text h1 {
            font-family: var(--font-primary);
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            line-height: 1.1;
            color: white;
            margin-bottom: var(--spacing-md);
        }

        .hero-text .subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: var(--spacing-xl);
            line-height: 1.6;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .stat-card {
            text-align: center;
            padding: var(--spacing-md);
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border-radius: var(--rounded-xl);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all var(--transition-base);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.25);
        }

        .stat-number {
            display: block;
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            font-family: var(--font-primary);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .hero-buttons {
            display: flex;
            gap: var(--spacing-sm);
            flex-wrap: wrap;
        }

        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dashboard-mockup {
            width: 100%;
            max-width: 600px;
            position: relative;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .mockup-window {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(30px);
            border-radius: var(--rounded-2xl);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            box-shadow: var(--shadow-2xl);
        }

        .mockup-header {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            padding: var(--spacing-sm) var(--spacing-md);
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .mockup-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .mockup-dot:nth-child(1) { background: #ff5f56; }
        .mockup-dot:nth-child(2) { background: #ffbd2e; }
        .mockup-dot:nth-child(3) { background: #27ca3f; }

        .mockup-content {
            padding: var(--spacing-lg);
            color: white;
        }

        .mockup-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: var(--spacing-md);
            text-align: center;
        }

        .metric-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--spacing-sm) 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .metric-row:last-child {
            border-bottom: none;
        }

        .metric-info {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
        }

        .metric-icon {
            width: 35px;
            height: 35px;
            border-radius: var(--rounded-lg);
            background: var(--farm-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .metric-value {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .metric-trend {
            font-size: 0.8rem;
            color: var(--success-color);
        }

        /* Features Section */
        .features {
            padding: var(--spacing-3xl) 0;
            background: white;
        }

        .section-header {
            text-align: center;
            margin-bottom: var(--spacing-3xl);
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-title {
            font-family: var(--font-primary);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            margin-bottom: var(--spacing-md);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--spacing-xl);
        }

        .feature-card {
            background: white;
            padding: var(--spacing-xl);
            border-radius: var(--rounded-2xl);
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-100);
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 4px;
            background: var(--primary-gradient);
            transition: all 0.6s ease;
        }

        .feature-card:hover::before {
            left: 0;
        }

        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-2xl);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: var(--rounded-2xl);
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin-bottom: var(--spacing-md);
        }

        .feature-icon.dairy-icon {
            background: var(--dairy-gradient);
        }

        .feature-icon.poultry-icon {
            background: var(--poultry-gradient);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: var(--spacing-sm);
            font-family: var(--font-primary);
        }

        .feature-description {
            color: var(--gray-600);
            line-height: 1.7;
            font-size: 1rem;
        }

        /* Specialty Sections */
        .specialty-section {
            padding: var(--spacing-3xl) 0;
            background: var(--gray-50);
        }

        .specialty-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-3xl);
            align-items: start;
        }

        .specialty-card {
            background: white;
            padding: var(--spacing-xl);
            border-radius: var(--rounded-2xl);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }

        .specialty-header {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-lg);
        }

        .specialty-icon-large {
            width: 70px;
            height: 70px;
            border-radius: var(--rounded-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .specialty-icon-large.dairy {
            background: var(--dairy-gradient);
        }

        .specialty-icon-large.poultry {
            background: var(--poultry-gradient);
        }

        .specialty-title {
            font-size: 2rem;
            font-weight: 800;
            font-family: var(--font-primary);
            color: var(--gray-800);
        }

        .specialty-list {
            list-style: none;
        }

        .specialty-item {
            display: flex;
            align-items: flex-start;
            gap: var(--spacing-md);
            padding: var(--spacing-md);
            margin-bottom: var(--spacing-sm);
            background: var(--gray-50);
            border-radius: var(--rounded-lg);
            transition: all var(--transition-base);
        }

        .specialty-item:hover {
            background: var(--gray-100);
            transform: translateX(10px);
        }

        .specialty-item-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--rounded-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .specialty-item-icon.dairy {
            background: var(--dairy-gradient);
        }

        .specialty-item-icon.poultry {
            background: var(--poultry-gradient);
        }

        .specialty-item-content h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .specialty-item-content p {
            color: var(--gray-600);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Stats Section */
        .stats-section {
            padding: var(--spacing-3xl) 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            position: relative;
            overflow: hidden;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--spacing-xl);
            position: relative;
            z-index: 2;
        }

        .stats-card {
            text-align: center;
            color: white;
        }

        .stats-number {
            font-size: 4rem;
            font-weight: 900;
            font-family: var(--font-primary);
            margin-bottom: var(--spacing-xs);
            display: block;
        }

        .stats-label {
            font-size: 1.1rem;
            font-weight: 500;
            opacity: 0.9;
        }

        /* CTA Section */
        .cta-section {
            padding: var(--spacing-3xl) 0;
            background: var(--dark-gradient);
            color: white;
            text-align: center;
        }

        .cta-title {
            font-size: clamp(2.5rem, 4vw, 3.5rem);
            font-weight: 900;
            font-family: var(--font-primary);
            margin-bottom: var(--spacing-md);
        }

        .cta-subtitle {
            font-size: 1.3rem;
            margin-bottom: var(--spacing-xl);
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: var(--spacing-3xl) 0 var(--spacing-lg);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-xl);
            margin-bottom: var(--spacing-xl);
        }

        .footer-section h4 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: var(--spacing-md);
            font-family: var(--font-primary);
        }

        .footer-section p,
        .footer-section a {
            color: #9ca3af;
            text-decoration: none;
            line-height: 1.8;
            transition: var(--transition-base);
            display: block;
            margin-bottom: var(--spacing-xs);
        }

        .footer-section a:hover {
            color: var(--primary-color);
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: var(--spacing-lg);
            border-top: 1px solid var(--gray-700);
            color: #6b7280;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .nav-menu {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .hero-content, .specialty-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .hero-stats, .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="navbar-content">
            <a href="#home" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <span>Zealot Agriworks</span>
            </a>

            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#features" class="nav-link">Features</a></li>
                <li><a href="#dairy" class="nav-link">Dairy</a></li>
                <li><a href="#poultry" class="nav-link">Poultry</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
            </ul>

            <div class="nav-buttons">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-chart-line"></i>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i>
                            Get Started
                        </a>
                    @endif
                @endauth
            </div>

            <button class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div id="particles-js" class="particles-container"></div>
        
        <div class="container">
            <div class="hero-content">
                <div class="hero-text" data-aos="fade-right">
                    <h1>Transform Your Dairy & Poultry Farm with <span class="text-gradient">Zealot Agriworks</span></h1>
                    <p class="subtitle">
                        The most comprehensive farm management platform designed specifically for dairy and poultry operations. 
                        Increase productivity by 45%, reduce costs by 30%, and make data-driven decisions with our 
                        AI-powered analytics and automation suite.
                    </p>
                    
                    <div class="hero-stats">
                        <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                            <span class="stat-number">2500+</span>
                            <span class="stat-label">Active Farms</span>
                        </div>
                        <div class="stat-card" data-aos="zoom-in" data-aos-delay="400">
                            <span class="stat-number">150K+</span>
                            <span class="stat-label">Animals Managed</span>
                        </div>
                        <div class="stat-card" data-aos="zoom-in" data-aos-delay="600">
                            <span class="stat-number">99.9%</span>
                            <span class="stat-label">Uptime</span>
                        </div>
                    </div>

                    <div class="hero-buttons">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-glass">
                                <i class="fas fa-play"></i>
                                Start Free Trial
                            </a>
                            <a href="#features" class="btn btn-glass">
                                <i class="fas fa-info-circle"></i>
                                Learn More
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}" class="btn btn-glass">
                                <i class="fas fa-tachometer-alt"></i>
                                Access Dashboard
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="hero-visual" data-aos="fade-left" data-aos-delay="300">
                    <div class="dashboard-mockup">
                        <div class="mockup-window">
                            <div class="mockup-header">
                                <div class="mockup-dot"></div>
                                <div class="mockup-dot"></div>
                                <div class="mockup-dot"></div>
                            </div>
                            <div class="mockup-content">
                                <div class="mockup-title">
                                    <i class="fas fa-chart-pie"></i>
                                    Unified Farm Dashboard
                                </div>
                                <div class="metric-row">
                                    <div class="metric-info">
                                        <div class="metric-icon">
                                            <i class="fas fa-cow"></i>
                                        </div>
                                        <span>Dairy Cattle</span>
                                    </div>
                                    <div>
                                        <div class="metric-value">3,247</div>
                                        <div class="metric-trend">+18% this month</div>
                                    </div>
                                </div>
                                <div class="metric-row">
                                    <div class="metric-info">
                                        <div class="metric-icon">
                                            <i class="fas fa-drumstick-bite"></i>
                                        </div>
                                        <span>Poultry Birds</span>
                                    </div>
                                    <div>
                                        <div class="metric-value">45,820</div>
                                        <div class="metric-trend">+12% this month</div>
                                    </div>
                                </div>
                                <div class="metric-row">
                                    <div class="metric-info">
                                        <div class="metric-icon">
                                            <i class="fas fa-egg"></i>
                                        </div>
                                        <span>Daily Egg Production</span>
                                    </div>
                                    <div>
                                        <div class="metric-value">38,450</div>
                                        <div class="metric-trend">+9% this week</div>
                                    </div>
                                </div>
                                <div class="metric-row">
                                    <div class="metric-info">
                                        <div class="metric-icon">
                                            <i class="fas fa-dollar-sign"></i>
                                        </div>
                                        <span>Monthly Revenue</span>
                                    </div>
                                    <div>
                                        <div class="metric-value">$425K</div>
                                        <div class="metric-trend">+28% vs last month</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title text-gradient">Comprehensive Farm Management Features</h2>
                <p class="section-subtitle">
                    Everything you need to run modern, efficient dairy and poultry operations integrated into one powerful platform
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card card-hover" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon dairy-icon">
                        <i class="fas fa-cow"></i>
                    </div>
                    <h3 class="feature-title">Advanced Dairy Management</h3>
                    <p class="feature-description">
                        Complete cattle tracking with individual health records, breeding cycles, milk production analytics, 
                        lactation monitoring, calving management, and automated alerts for optimal herd performance.
                    </p>
                </div>

                <div class="feature-card card-hover" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon poultry-icon">
                        <i class="fas fa-drumstick-bite"></i>
                    </div>
                    <h3 class="feature-title">Complete Poultry Operations</h3>
                    <p class="feature-description">
                        Comprehensive poultry management including flock tracking, egg production monitoring, broiler growth analytics, 
                        feed conversion ratios, mortality tracking, and batch performance analysis.
                    </p>
                </div>

                <div class="feature-card card-hover" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Smart Production Analytics</h3>
                    <p class="feature-description">
                        Real-time production tracking for milk and eggs, quality monitoring, predictive analytics, trend analysis, 
                        and detailed performance reports to maximize yield and maintain premium standards.
                    </p>
                </div>

                <div class="feature-card card-hover" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3 class="feature-title">Health & Veterinary Care</h3>
                    <p class="feature-description">
                        Automated health monitoring for both dairy and poultry, vaccination schedules, treatment tracking, disease outbreak alerts, 
                        veterinary appointment management with comprehensive medical history.
                    </p>
                </div>

                <div class="feature-card card-hover" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3 class="feature-title">Feed & Nutrition Optimization</h3>
                    <p class="feature-description">
                        Intelligent feed management for dairy and poultry, nutritional planning by species and age, inventory tracking, 
                        feed conversion analytics, and cost optimization to ensure optimal nutrition.
                    </p>
                </div>

                <div class="feature-card card-hover" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3 class="feature-title">Financial Management & Reports</h3>
                    <p class="feature-description">
                        Comprehensive financial tracking, automated accounting, profit analysis by operation type, budgeting tools, 
                        expense management, and detailed reporting to optimize profitability.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dairy Farming Specialty Section -->
    <section class="specialty-section" id="dairy">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title text-gradient">Comprehensive Dairy Farming Management</h2>
                <p class="section-subtitle">
                    Advanced tools and features specifically designed for modern dairy operations, from small family farms to large commercial dairies
                </p>
            </div>

            <div class="specialty-content">
                <div class="specialty-card" data-aos="fade-right">
                    <div class="specialty-header">
                        <div class="specialty-icon-large dairy">
                            <i class="fas fa-cow"></i>
                        </div>
                        <div>
                            <h3 class="specialty-title">Dairy Operations</h3>
                            <p style="color: var(--gray-600);">Complete dairy herd management system</p>
                        </div>
                    </div>

                    <ul class="specialty-list">
                        <li class="specialty-item">
                            <div class="specialty-item-icon dairy">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Individual Cattle Tracking</h4>
                                <p>Comprehensive records for each animal including breed, age, weight, health history, lineage, and unique identification with RFID/ear tag integration.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon dairy">
                                <i class="fas fa-fill-drip"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Milk Production Management</h4>
                                <p>Daily milk yield tracking per cow, lactation period monitoring, quality testing records (fat %, protein %, SCC), milking schedule optimization, and production trend analysis.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon dairy">
                                <i class="fas fa-dna"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Breeding & Reproduction</h4>
                                <p>Heat detection alerts, AI/natural breeding records, pregnancy tracking, calving date predictions, breeding performance analytics, and genetic improvement planning.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon dairy">
                                <i class="fas fa-baby"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Calving & Calf Management</h4>
                                <p>Calving alerts, birth weight recording, colostrum feeding tracking, calf health monitoring, weaning management, and young stock development tracking.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon dairy">
                                <i class="fas fa-syringe"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Health & Veterinary Care</h4>
                                <p>Disease tracking, vaccination schedules, treatment protocols, mastitis detection and management, hoof care records, and veterinary visit scheduling.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon dairy">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Nutrition & Feed Planning</h4>
                                <p>Feed ration formulation by lactation stage, TMR (Total Mixed Ration) management, feed quality monitoring, cost per liter optimization, and body condition scoring.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="specialty-card" data-aos="fade-left">
                    <div class="specialty-header">
                        <div class="specialty-icon-large poultry">
                            <i class="fas fa-drumstick-bite"></i>
                        </div>
                        <div>
                            <h3 class="specialty-title">Poultry Operations</h3>
                            <p style="color: var(--gray-600);">Complete poultry flock management system</p>
                        </div>
                    </div>

                    <ul class="specialty-list">
                        <li class="specialty-item">
                            <div class="specialty-item-icon poultry">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Flock & Batch Management</h4>
                                <p>Complete batch tracking for layers and broilers, age group management, housing allocation, flock performance metrics, and batch cost analysis.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon poultry">
                                <i class="fas fa-egg"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Egg Production Tracking</h4>
                                <p>Daily egg collection records by house/batch, egg grading and sorting, quality inspection logs, production rate analysis, hen-day production metrics, and peak production monitoring.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon poultry">
                                <i class="fas fa-weight"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Broiler Growth Management</h4>
                                <p>Weekly weight sampling, average daily gain calculations, feed conversion ratio (FCR) tracking, target weight monitoring, and optimal harvest timing predictions.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon poultry">
                                <i class="fas fa-clinic-medical"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Health & Disease Management</h4>
                                <p>Mortality tracking with cause analysis, vaccination programs, medication records, disease outbreak management, biosecurity protocols, and preventive health measures.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon poultry">
                                <i class="fas fa-wheat-awn"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Feed & Nutrition Control</h4>
                                <p>Feed formulation by bird age and purpose, daily feed consumption tracking, feed conversion optimization, supplement management, and cost per bird analysis.</p>
                            </div>
                        </li>

                        <li class="specialty-item">
                            <div class="specialty-item-icon poultry">
                                <i class="fas fa-temperature-high"></i>
                            </div>
                            <div class="specialty-item-content">
                                <h4>Environmental Control</h4>
                                <p>Temperature and humidity monitoring, ventilation management, lighting program scheduling, litter quality tracking, and optimal housing condition maintenance.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" id="stats">
        <div class="container">
            <div class="section-header" data-aos="fade-up" style="margin-bottom: var(--spacing-xl);">
                <h2 class="section-title" style="color: white;">Proven Results Across Thousands of Farms</h2>
                <p class="section-subtitle" style="color: rgba(255, 255, 255, 0.9);">
                    Join successful farmers who have transformed their operations with Zealot Agriworks
                </p>
            </div>

            <div class="stats-grid">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="100">
                    <span class="stats-number" data-count="45">0</span>
                    <div class="stats-label">% Productivity Increase</div>
                </div>
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="200">
                    <span class="stats-number" data-count="30">0</span>
                    <div class="stats-label">% Cost Reduction</div>
                </div>
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="300">
                    <span class="stats-number" data-count="2500">0</span>
                    <div class="stats-label">+ Active Farms</div>
                </div>
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="400">
                    <span class="stats-number" data-count="24">0</span>
                    <div class="stats-label">/7 Expert Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="cta">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2 class="cta-title">Ready to Transform Your Farm Operations?</h2>
                <p class="cta-subtitle">
                    Join thousands of successful farmers who have revolutionized their dairy and poultry operations with Zealot Agriworks. 
                    Start your journey to increased productivity and profitability today.
                </p>
                
                @guest
                    <a href="{{ route('register') }}" class="btn btn-glass" style="font-size: 1.2rem; padding: var(--spacing-md) var(--spacing-xl);">
                        <i class="fas fa-rocket"></i>
                        Start Free 30-Day Trial - No Credit Card Required
                    </a>
                @else
                    <a href="{{ url('/dashboard') }}" class="btn btn-glass" style="font-size: 1.2rem; padding: var(--spacing-md) var(--spacing-xl);">
                        <i class="fas fa-tachometer-alt"></i>
                        Access Your Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><i class="fas fa-leaf"></i> Zealot Agriworks</h4>
                    <p>Empowering dairy and poultry farmers worldwide with intelligent management solutions for sustainable, profitable, and efficient farm operations.</p>
                    <p style="margin-top: var(--spacing-md);"><i class="fas fa-envelope"></i> info@zealot agriworks.com</p>
                    <p><i class="fas fa-phone"></i> +254 726 628 031</p>
                    <p><i class="fas fa-map-marker-alt"></i> Nairobi, Kenya</p>
                </div>

                <div class="footer-section">
                    <h4>Dairy Features</h4>
                    <a href="#dairy">Cattle Management</a>
                    <a href="#dairy">Milk Production</a>
                    <a href="#dairy">Breeding Records</a>
                    <a href="#dairy">Health Monitoring</a>
                    <a href="#dairy">Feed Management</a>
                    <a href="#dairy">Financial Tracking</a>
                </div>

                <div class="footer-section">
                    <h4>Poultry Features</h4>
                    <a href="#poultry">Flock Management</a>
                    <a href="#poultry">Egg Production</a>
                    <a href="#poultry">Broiler Tracking</a>
                    <a href="#poultry">Health Records</a>
                    <a href="#poultry">Feed Optimization</a>
                    <a href="#poultry">Environmental Control</a>
                </div>

                <div class="footer-section">
                    <h4>Resources & Support</h4>
                    <a href="#">Documentation</a>
                    <a href="#">Video Tutorials</a>
                    <a href="#">Best Practices</a>
                    <a href="#">Community Forum</a>
                    <a href="#">24/7 Live Support</a>
                    <a href="#">Schedule a Demo</a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Zealot Agriworks. All rights reserved. | 
                   <a href="#" style="color: #6b7280;">Privacy Policy</a> | 
                   <a href="#" style="color: #6b7280;">Terms of Service</a>
                </p>
                <p style="margin-top: var(--spacing-xs);">
                    Built with <i class="fas fa-heart" style="color: #f5576c;"></i> for Kenyan Farmers | 
                    Laravel v{{ Illuminate\Foundation\Application::VERSION }}
                </p>
            </div>
        </div>
    </footer>

    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100
        });

        // Initialize Particles.js
        if (typeof particlesJS !== 'undefined') {
            particlesJS('particles-js', {
                particles: {
                    number: { value: 50, density: { enable: true, value_area: 800 } },
                    color: { value: '#ffffff' },
                    shape: { type: 'circle' },
                    opacity: { value: 0.3, random: true },
                    size: { value: 3, random: true },
                    line_linked: { enable: true, distance: 150, color: '#ffffff', opacity: 0.2, width: 1 },
                    move: { enable: true, speed: 1, direction: 'none', random: false, out_mode: 'out' }
                },
                interactivity: {
                    detect_on: 'canvas',
                    events: { onhover: { enable: true, mode: 'repulse' }, resize: true },
                    modes: { repulse: { distance: 200, duration: 0.4 } }
                }
            });
        }

        // Navigation scroll effects
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Stats counter animation
        function animateCounter(element) {
            const target = parseInt(element.getAttribute('data-count'));
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 40);
        }

        // Intersection Observer for stats
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    const counters = entry.target.querySelectorAll('[data-count]');
                    counters.forEach(counter => animateCounter(counter));
                    entry.target.classList.add('animated');
                }
            });
        }, { threshold: 0.3 });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>

</body>
</html>
