<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Zealot Agriworks') }} - Register</title>
    
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c7be5;
            --secondary-color: #6c757d;
            --success-color: #00d97e;
            --info-color: #39afd1;
            --warning-color: #f6c343;
            --danger-color: #e63757;
            --light-color: #f9fbfd;
            --dark-color: #12263f;
            --border-color: #edf2f9;
            --shadow-sm: 0 0.125rem 0.25rem rgba(18, 38, 63, 0.075);
            --shadow: 0 0.5rem 1rem rgba(18, 38, 63, 0.15);
            --shadow-lg: 0 1rem 2rem rgba(18, 38, 63, 0.175);
            --font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 20px 0;
        }

        /* Background Animation */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="80" cy="40" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="40" cy="80" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
            animation: float 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .register-container {
            max-width: 1400px;
            width: 100%;
            display: flex;
            box-shadow: var(--shadow-lg);
            border-radius: 20px;
            overflow: hidden;
            background: white;
            margin: 20px;
            animation: slideIn 0.8s ease-out;
            min-height: 700px;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-image {
            flex: 1;
            background: linear-gradient(rgba(44, 123, 229, 0.9), rgba(118, 75, 162, 0.9)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><defs><linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="%234CAF50"/><stop offset="50%" stop-color="%232E7D32"/><stop offset="100%" stop-color="%231B5E20"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23bg)"/><g fill="white" opacity="0.1"><circle cx="200" cy="150" r="80"/><circle cx="800" cy="250" r="60"/><circle cx="400" cy="400" r="100"/><circle cx="1000" cy="150" r="70"/><circle cx="150" cy="600" r="90"/><circle cx="900" cy="600" r="110"/><path d="M100,300 Q300,200 500,300 T900,300 L900,400 Q700,500 500,400 T100,400 Z"/></g></svg>') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
        }

        .register-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(76, 175, 80, 0.1) 0%, rgba(46, 125, 50, 0.2) 100%);
        }

        .image-content {
            text-align: center;
            z-index: 1;
            position: relative;
            padding: 40px;
        }

        .farm-icon {
            font-size: 5rem;
            margin-bottom: 30px;
            color: white;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .image-content h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .image-content .subtitle {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 30px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            font-weight: 300;
        }

        .benefits {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            max-width: 350px;
            margin: 0 auto;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: left;
        }

        .benefit-item:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.2);
        }

        .benefit-item i {
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .benefit-content h4 {
            font-size: 1rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .benefit-content p {
            font-size: 0.85rem;
            opacity: 0.9;
            margin: 0;
        }

        .register-form {
            flex: 1.2;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            overflow-y: auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo i {
            color: var(--success-color);
        }

        .form-header h2 {
            font-size: 1.6rem;
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-header p {
            color: var(--secondary-color);
            font-size: 0.95rem;
        }

        .progress-steps {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--secondary-color);
            transition: var(--transition);
            position: relative;
        }

        .step.active {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        .step.completed {
            background: var(--success-color);
            color: white;
        }

        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -22px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 2px;
            background: var(--border-color);
            transition: var(--transition);
        }

        .step.completed:not(:last-child)::after {
            background: var(--success-color);
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            padding-left: 45px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.95rem;
            transition: var(--transition);
            background: white;
            box-shadow: var(--shadow-sm);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.1);
            outline: none;
            transform: translateY(-1px);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus + .input-icon {
            color: var(--primary-color);
        }

        .role-selection {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .role-option {
            position: relative;
        }

        .role-option input[type="radio"] {
            opacity: 0;
            position: absolute;
        }

        .role-card {
            display: block;
            padding: 20px 15px;
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .role-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .role-option input[type="radio"]:checked + .role-card {
            border-color: var(--primary-color);
            background: rgba(44, 123, 229, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.1);
        }

        .role-card i {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 8px;
            display: block;
        }

        .role-card .title {
            font-weight: 600;
            color: var(--dark-color);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .role-card .description {
            font-size: 0.75rem;
            color: var(--secondary-color);
            line-height: 1.3;
        }

        .form-check {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 25px;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            border: 2px solid var(--border-color);
            transition: var(--transition);
            flex-shrink: 0;
            margin-top: 2px;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            color: var(--secondary-color);
            font-size: 0.9rem;
            cursor: pointer;
            line-height: 1.4;
        }

        .form-check-label a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .form-check-label a:hover {
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color), #1e54c7);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 25px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #1e54c7, var(--primary-color));
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .form-footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .form-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .form-footer a:hover {
            color: var(--dark-color);
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
            padding: 15px 20px;
            border-left: 4px solid;
        }

        .alert-danger {
            background: rgba(230, 55, 87, 0.1);
            color: var(--danger-color);
            border-left-color: var(--danger-color);
        }

        .password-strength {
            margin-top: 8px;
            font-size: 0.8rem;
        }

        .strength-weak { color: var(--danger-color); }
        .strength-medium { color: var(--warning-color); }
        .strength-strong { color: var(--success-color); }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .register-container {
                margin: 10px;
            }
        }

        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
                margin: 10px;
            }

            .register-image {
                min-height: 350px;
            }

            .image-content h1 {
                font-size: 2rem;
            }

            .benefits {
                max-width: 100%;
            }

            .register-form {
                padding: 40px 30px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .role-selection {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .register-form {
                padding: 30px 20px;
            }

            .form-control {
                padding: 12px 16px;
                padding-left: 40px;
            }

            .role-selection {
                grid-template-columns: 1fr;
            }

            .btn-register {
                padding: 14px;
            }
        }

        /* Loading Animation */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading .btn-register {
            position: relative;
        }

        .loading .btn-register::after {
            content: '';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translateY(-50%) rotate(0deg); }
            100% { transform: translateY(-50%) rotate(360deg); }
        }

        .password-match {
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .match-success { color: var(--success-color); }
        .match-error { color: var(--danger-color); }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left Side - Benefits/Branding -->
        <div class="register-image">
            <div class="image-content">
                <div class="farm-icon">
                    <i class="fas fa-tractor"></i>
                </div>
                <h1>Join Zealot Agriworks</h1>
                <p class="subtitle">Transform your dairy & poultry farming with smart technology</p>
                
                <div class="benefits">
                    <div class="benefit-item">
                        <i class="fas fa-cow"></i>
                        <div class="benefit-content">
                            <h4>Dairy Management</h4>
                            <p>Track cattle health and milk production</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-egg"></i>
                        <div class="benefit-content">
                            <h4>Poultry Operations</h4>
                            <p>Manage birds and egg production</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-chart-line"></i>
                        <div class="benefit-content">
                            <h4>Advanced Analytics</h4>
                            <p>Data-driven insights for both operations</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-mobile-alt"></i>
                        <div class="benefit-content">
                            <h4>Mobile Access</h4>
                            <p>Manage your integrated farm anywhere</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-users"></i>
                        <div class="benefit-content">
                            <h4>Team Collaboration</h4>
                            <p>Coordinate with your farm staff</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-dollar-sign"></i>
                        <div class="benefit-content">
                            <h4>Financial Control</h4>
                            <p>Track costs and revenue streams</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="register-form">
            <div class="form-header">
                <div class="logo">
                    <i class="fas fa-feather-alt"></i>
                    <span>Zealot Agriworks</span>
                </div>
                <h2>Create Your Account</h2>
                <p>Start managing your dairy & poultry farm intelligently</p>
            </div>

            <div class="progress-steps">
                <div class="step active">1</div>
                <div class="step">2</div>
                <div class="step">3</div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0" style="list-style: none; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <div style="position: relative;">
                            <input 
                                id="name" 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                name="name" 
                                value="{{ old('name') }}" 
                                required 
                                autocomplete="name"
                                placeholder="Enter your full name"
                            >
                            <i class="input-icon fas fa-user"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div style="position: relative;">
                            <input 
                                id="email" 
                                type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autocomplete="email"
                                placeholder="Enter your email address"
                            >
                            <i class="input-icon fas fa-envelope"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Choose Your Role</label>
                    <div class="role-selection">
                        <div class="role-option">
                            <input type="radio" id="role_admin" name="role" value="admin" {{ old('role') == 'admin' ? 'checked' : '' }}>
                            <label for="role_admin" class="role-card">
                                <i class="fas fa-crown"></i>
                                <div class="title">Administrator</div>
                                <div class="description">Full system access</div>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_farm_manager" name="role" value="farm_manager" {{ old('role') == 'farm_manager' ? 'checked' : '' }}>
                            <label for="role_farm_manager" class="role-card">
                                <i class="fas fa-clipboard-list"></i>
                                <div class="title">Farm Manager</div>
                                <div class="description">Oversee operations</div>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_veterinarian" name="role" value="veterinarian" {{ old('role') == 'veterinarian' ? 'checked' : '' }}>
                            <label for="role_veterinarian" class="role-card">
                                <i class="fas fa-user-md"></i>
                                <div class="title">Veterinarian</div>
                                <div class="description">Animal health care</div>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_dairy_worker" name="role" value="dairy_worker" {{ old('role') == 'dairy_worker' ? 'checked' : '' }}>
                            <label for="role_dairy_worker" class="role-card">
                                <i class="fas fa-fill-drip"></i>
                                <div class="title">Dairy Worker</div>
                                <div class="description">Milk production</div>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_poultry_worker" name="role" value="poultry_worker" {{ old('role') == 'poultry_worker' ? 'checked' : '' }}>
                            <label for="role_poultry_worker" class="role-card">
                                <i class="fas fa-drumstick-bite"></i>
                                <div class="title">Poultry Worker</div>
                                <div class="description">Bird management</div>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_accountant" name="role" value="accountant" {{ old('role') == 'accountant' ? 'checked' : '' }}>
                            <label for="role_accountant" class="role-card">
                                <i class="fas fa-calculator"></i>
                                <div class="title">Accountant</div>
                                <div class="description">Financial management</div>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_user" name="role" value="user" {{ old('role', 'user') == 'user' ? 'checked' : '' }}>
                            <label for="role_user" class="role-card">
                                <i class="fas fa-user"></i>
                                <div class="title">General User</div>
                                <div class="description">Basic access</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div style="position: relative;">
                            <input 
                                id="password" 
                                type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                name="password" 
                                required 
                                autocomplete="new-password"
                                placeholder="Create a secure password"
                            >
                            <i class="input-icon fas fa-lock"></i>
                        </div>
                        <div id="password-strength" class="password-strength"></div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div style="position: relative;">
                            <input 
                                id="password_confirmation" 
                                type="password" 
                                class="form-control" 
                                name="password_confirmation" 
                                required 
                                autocomplete="new-password"
                                placeholder="Confirm your password"
                            >
                            <i class="input-icon fas fa-lock"></i>
                        </div>
                        <div id="password-match" class="password-match"></div>
                    </div>
                </div>

                <div class="form-check">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        name="terms" 
                        id="terms" 
                        required
                    >
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" target="_blank">Terms of Service</a> and 
                        <a href="#" target="_blank">Privacy Policy</a>. I understand that Zealot Agriworks will help me manage my dairy & poultry operations efficiently and securely.
                    </label>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus me-2"></i>
                    Create My Account
                </button>
            </form>

            <div class="form-footer">
                <p style="color: var(--secondary-color); margin-bottom: 15px;">
                    Already have an account? 
                    <a href="{{ route('login') }}">Sign in here</a>
                </p>
                <p style="color: var(--secondary-color); font-size: 0.8rem;">
                    <i class="fas fa-shield-alt me-1"></i>
                    Your data is protected with enterprise-grade security
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form submission loading state
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const form = e.target;
            const button = form.querySelector('.btn-register');
            
            // Add loading class
            form.classList.add('loading');
            button.innerHTML = '<i class="fas fa-spinner me-2"></i>Creating Account...';
            
            // Remove loading state after 10 seconds (in case of issues)
            setTimeout(() => {
                form.classList.remove('loading');
                button.innerHTML = '<i class="fas fa-user-plus me-2"></i>Create My Account';
            }, 10000);
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        const strengthDiv = document.getElementById('password-strength');
        const matchDiv = document.getElementById('password-match');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
                return;
            }
            
            let strengthText = '';
            let strengthClass = '';
            
            if (strength < 3) {
                strengthText = '<i class="fas fa-exclamation-triangle"></i> Weak password';
                strengthClass = 'strength-weak';
            } else if (strength < 5) {
                strengthText = '<i class="fas fa-shield-alt"></i> Medium strength';
                strengthClass = 'strength-medium';
            } else {
                strengthText = '<i class="fas fa-check-circle"></i> Strong password';
                strengthClass = 'strength-strong';
            }
            
            strengthDiv.innerHTML = `<span class="${strengthClass}">${strengthText}</span>`;
        });

        passwordConfirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length === 0) {
                matchDiv.innerHTML = '';
                this.style.borderColor = '';
                return;
            }
            
            if (password === confirmPassword) {
                matchDiv.innerHTML = '<span class="match-success"><i class="fas fa-check"></i> Passwords match</span>';
                this.style.borderColor = 'var(--success-color)';
            } else {
                matchDiv.innerHTML = '<span class="match-error"><i class="fas fa-times"></i> Passwords do not match</span>';
                this.style.borderColor = 'var(--danger-color)';
            }
        });

        function checkPasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            return strength;
        }

        // Progress steps animation
        const steps = document.querySelectorAll('.step');
        let currentStep = 0;

        function updateProgress() {
            steps.forEach((step, index) => {
                if (index < currentStep) {
                    step.classList.remove('active');
                    step.classList.add('completed');
                } else if (index === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
        }

        // Simulate progress steps
        setTimeout(() => {
            currentStep = 1;
            updateProgress();
        }, 1000);

        setTimeout(() => {
            currentStep = 2;
            updateProgress();
        }, 2000);

        // Add focus/blur effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.01)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Role selection animation
        document.querySelectorAll('input[name="role"]').forEach(input => {
            input.addEventListener('change', function() {
                const card = this.nextElementSibling;
                card.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    card.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Add subtle animations on load
        document.addEventListener('DOMContentLoaded', function() {
            // Animate benefit items
            document.querySelectorAll('.benefit-item').forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }, index * 200);
            });

            // Animate role cards
            document.querySelectorAll('.role-card').forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, (index * 100) + 500);
            });
        });

        // Form validation enhancement
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmInput.value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                passwordConfirmInput.focus();
                matchDiv.innerHTML = '<span class="match-error"><i class="fas fa-times"></i> Passwords must match before submitting</span>';
                return false;
            }
            
            if (checkPasswordStrength(password) < 3) {
                e.preventDefault();
                passwordInput.focus();
                strengthDiv.innerHTML = '<span class="strength-weak"><i class="fas fa-exclamation-triangle"></i> Please use a stronger password</span>';
                return false;
            }
        });
    </script>
</body>
</html>
