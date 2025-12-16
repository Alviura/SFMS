<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'KingSmart Farm') }} - Forgot Password</title>
    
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
            padding: 20px;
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

        .forgot-container {
            max-width: 1000px;
            width: 100%;
            display: flex;
            box-shadow: var(--shadow-lg);
            border-radius: 20px;
            overflow: hidden;
            background: white;
            margin: 20px;
            animation: slideIn 0.8s ease-out;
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

        .forgot-image {
            flex: 1;
            background: linear-gradient(rgba(44, 123, 229, 0.85), rgba(118, 75, 162, 0.85)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><defs><linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="%234CAF50"/><stop offset="50%" stop-color="%232E7D32"/><stop offset="100%" stop-color="%231B5E20"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23bg)"/><g fill="white" opacity="0.1"><circle cx="300" cy="200" r="120"/><circle cx="900" cy="300" r="80"/><circle cx="200" cy="600" r="100"/><circle cx="1000" cy="600" r="90"/><path d="M100,400 Q400,300 700,400 T1100,400 L1100,500 Q800,600 500,500 T100,500 Z"/><polygon points="150,150 250,100 350,150 300,250 200,250"/><polygon points="800,100 900,50 1000,100 950,200 850,200"/></g></svg>') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
        }

        .forgot-image::before {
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
            padding: 50px;
        }

        .recovery-icon {
            font-size: 4rem;
            margin-bottom: 30px;
            color: white;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            animation: pulse 2.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .image-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .image-content .subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 30px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            font-weight: 300;
            line-height: 1.6;
        }

        .recovery-steps {
            display: grid;
            gap: 20px;
            max-width: 400px;
            margin: 0 auto;
        }

        .recovery-step {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .recovery-step:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.2);
        }

        .step-number {
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step-content h4 {
            font-size: 1rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .step-content p {
            font-size: 0.85rem;
            opacity: 0.9;
            margin: 0;
            line-height: 1.4;
        }

        .forgot-form {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo i {
            color: var(--success-color);
        }

        .form-header h2 {
            font-size: 1.8rem;
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--secondary-color);
            font-size: 1rem;
            line-height: 1.5;
        }

        .progress-indicator {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .step-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--border-color);
            transition: var(--transition);
        }

        .step-indicator.active {
            background: var(--primary-color);
            transform: scale(1.2);
        }

        .step-indicator.completed {
            background: var(--success-color);
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            padding-left: 50px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            transition: var(--transition);
            background: white;
            box-shadow: var(--shadow-sm);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .form-control:focus + .input-icon {
            color: var(--primary-color);
        }

        .btn-send {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-color), #1e54c7);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 30px;
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #1e54c7, var(--primary-color));
        }

        .btn-send:active {
            transform: translateY(0);
        }

        .form-footer {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
        }

        .form-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
            margin: 0 10px;
        }

        .form-footer a:hover {
            color: var(--dark-color);
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 25px;
            padding: 16px 20px;
            border-left: 4px solid;
        }

        .alert-danger {
            background: rgba(230, 55, 87, 0.1);
            color: var(--danger-color);
            border-left-color: var(--danger-color);
        }

        .alert-success {
            background: rgba(0, 217, 126, 0.1);
            color: var(--success-color);
            border-left-color: var(--success-color);
        }

        .info-box {
            background: rgba(57, 175, 209, 0.1);
            border: 1px solid rgba(57, 175, 209, 0.2);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid var(--info-color);
        }

        .info-box h4 {
            color: var(--info-color);
            font-size: 1rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .info-box p {
            color: var(--secondary-color);
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }

        .email-example {
            background: rgba(44, 123, 229, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .email-example h5 {
            color: var(--primary-color);
            font-size: 0.9rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .email-example .example-email {
            color: var(--secondary-color);
            font-style: italic;
            font-family: monospace;
            background: white;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .forgot-container {
                flex-direction: column;
                margin: 15px;
            }

            .forgot-image {
                min-height: 300px;
            }

            .image-content h1 {
                font-size: 2rem;
            }

            .forgot-form {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .forgot-form {
                padding: 30px 20px;
            }

            .form-control {
                padding: 14px 16px;
                padding-left: 45px;
            }

            .btn-send {
                padding: 16px;
            }
        }

        /* Loading Animation */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading .btn-send {
            position: relative;
        }

        .loading .btn-send::after {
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

        .security-notice {
            background: rgba(230, 55, 87, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.85rem;
            border: 1px solid rgba(230, 55, 87, 0.1);
        }

        .security-notice h5 {
            color: var(--danger-color);
            font-size: 0.9rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .security-notice ul {
            margin: 0;
            padding-left: 20px;
            color: var(--secondary-color);
        }

        .security-notice li {
            margin-bottom: 5px;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <!-- Left Side - Recovery Process -->
        <div class="forgot-image">
            <div class="image-content">
                <div class="recovery-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h1>Password Recovery</h1>
                <p class="subtitle">Don't worry! We'll help you regain access to your KingSmart Farm account quickly and securely.</p>
                
                <div class="recovery-steps">
                    <div class="recovery-step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Enter Your Email</h4>
                            <p>Provide the email address associated with your account</p>
                        </div>
                    </div>
                    <div class="recovery-step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Check Your Inbox</h4>
                            <p>We'll send you a secure password reset link</p>
                        </div>
                    </div>
                    <div class="recovery-step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Create New Password</h4>
                            <p>Follow the link to set up a new secure password</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Recovery Form -->
        <div class="forgot-form">
            <div class="form-header">
                <div class="logo">
                    <i class="fas fa-seedling"></i>
                    <span>KingSmart</span>
                </div>
                <h2>Forgot Your Password?</h2>
                <p>Enter your email address and we'll send you a link to reset your password</p>
            </div>

            <div class="progress-indicator">
                <div class="step-indicator active"></div>
                <div class="step-indicator"></div>
                <div class="step-indicator"></div>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0" style="list-style: none; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="info-box">
                <h4><i class="fas fa-info-circle me-2"></i>Account Recovery Instructions</h4>
                <p>Enter the email address you used when registering your KingSmart Farm account. We'll send you a secure link to create a new password.</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" id="forgotForm">
                @csrf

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
                            autofocus
                        >
                        <i class="input-icon fas fa-envelope"></i>
                    </div>

                    <div class="email-example">
                        <h5>Email Format Example:</h5>
                        <div class="example-email">farmer@example.com</div>
                    </div>
                </div>

                <button type="submit" class="btn-send">
                    <i class="fas fa-paper-plane me-2"></i>
                    Send Reset Link
                </button>
            </form>

            <div class="security-notice">
                <h5><i class="fas fa-shield-alt me-2"></i>Security Notice</h5>
                <ul>
                    <li>Reset links expire in 60 minutes for your security</li>
                    <li>Check your spam folder if you don't see the email</li>
                    <li>Only the most recent reset link will be valid</li>
                    <li>Contact support if you continue having issues</li>
                </ul>
            </div>

            <div class="form-footer">
                <p style="color: var(--secondary-color); margin-bottom: 15px;">
                    <a href="{{ route('login') }}">
                        <i class="fas fa-arrow-left me-1"></i>
                        Back to Login
                    </a>
                    |
                    <a href="{{ route('register') }}">
                        <i class="fas fa-user-plus me-1"></i>
                        Create Account
                    </a>
                </p>
                <p style="color: var(--secondary-color); font-size: 0.85rem;">
                    <i class="fas fa-clock me-1"></i>
                    Reset links are sent immediately and remain valid for 1 hour
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form submission loading state
        document.getElementById('forgotForm').addEventListener('submit', function(e) {
            const form = e.target;
            const button = form.querySelector('.btn-send');
            
            // Add loading class
            form.classList.add('loading');
            button.innerHTML = '<i class="fas fa-spinner me-2"></i>Sending Reset Link...';
            
            // Remove loading state after 10 seconds (in case of issues)
            setTimeout(() => {
                form.classList.remove('loading');
                button.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Reset Link';
            }, 10000);
        });

        // Email validation and formatting
        const emailInput = document.getElementById('email');

        emailInput.addEventListener('input', function() {
            const email = this.value.toLowerCase();
            this.value = email;
            
            // Real-time validation feedback
            if (email.length > 0) {
                if (isValidEmail(email)) {
                    this.style.borderColor = 'var(--success-color)';
                    this.style.boxShadow = '0 0 0 3px rgba(0, 217, 126, 0.1)';
                } else {
                    this.style.borderColor = 'var(--warning-color)';
                    this.style.boxShadow = '0 0 0 3px rgba(246, 195, 67, 0.1)';
                }
            } else {
                this.style.borderColor = '';
                this.style.boxShadow = '';
            }
        });

        // Add focus/blur effects
        emailInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        emailInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
            
            // Final validation on blur
            const email = this.value;
            if (email.length > 0 && !isValidEmail(email)) {
                this.style.borderColor = 'var(--danger-color)';
                this.style.boxShadow = '0 0 0 3px rgba(230, 55, 87, 0.1)';
            }
        });

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Form validation before submission
        document.getElementById('forgotForm').addEventListener('submit', function(e) {
            const email = emailInput.value;
            
            if (!email || email.length === 0) {
                e.preventDefault();
                emailInput.focus();
                emailInput.style.borderColor = 'var(--danger-color)';
                emailInput.style.boxShadow = '0 0 0 3px rgba(230, 55, 87, 0.1)';
                return false;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                emailInput.focus();
                emailInput.style.borderColor = 'var(--danger-color)';
                emailInput.style.boxShadow = '0 0 0 3px rgba(230, 55, 87, 0.1)';
                return false;
            }
        });

        // Auto-focus email input when page loads
        window.addEventListener('load', function() {
            emailInput.focus();
        });
    </script>
</body>
</html>
