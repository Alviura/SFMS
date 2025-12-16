<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Zealot Agriworks') }} - Reset Password</title>
    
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

        .reset-container {
            max-width: 1100px;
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

        .reset-image {
            flex: 1;
            background: linear-gradient(rgba(44, 123, 229, 0.85), rgba(118, 75, 162, 0.85)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><defs><linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="%234CAF50"/><stop offset="50%" stop-color="%232E7D32"/><stop offset="100%" stop-color="%231B5E20"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23bg)"/><g fill="white" opacity="0.1"><circle cx="300" cy="200" r="120"/><circle cx="900" cy="300" r="80"/><circle cx="200" cy="600" r="100"/><circle cx="1000" cy="600" r="90"/><path d="M100,400 Q400,300 700,400 T1100,400 L1100,500 Q800,600 500,500 T100,500 Z"/><polygon points="150,150 250,100 350,150 300,250 200,250"/><polygon points="800,100 900,50 1000,100 950,200 850,200"/></g></svg>') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
        }

        .reset-image::before {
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

        .security-icon {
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

        .security-features {
            display: grid;
            gap: 20px;
            max-width: 400px;
            margin: 0 auto;
        }

        .security-item {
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

        .security-item:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.2);
        }

        .security-item i {
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .security-content h4 {
            font-size: 1rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .security-content p {
            font-size: 0.85rem;
            opacity: 0.9;
            margin: 0;
            line-height: 1.4;
        }

        .reset-form {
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

        .password-strength {
            margin-top: 10px;
            font-size: 0.85rem;
        }

        .strength-weak { color: var(--danger-color); }
        .strength-medium { color: var(--warning-color); }
        .strength-strong { color: var(--success-color); }

        .password-match {
            font-size: 0.85rem;
            margin-top: 8px;
        }

        .match-success { color: var(--success-color); }
        .match-error { color: var(--danger-color); }

        .btn-reset {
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

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #1e54c7, var(--primary-color));
        }

        .btn-reset:active {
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .reset-container {
                flex-direction: column;
                margin: 15px;
            }

            .reset-image {
                min-height: 300px;
            }

            .image-content h1 {
                font-size: 2rem;
            }

            .reset-form {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .reset-form {
                padding: 30px 20px;
            }

            .form-control {
                padding: 14px 16px;
                padding-left: 45px;
            }

            .btn-reset {
                padding: 16px;
            }
        }

        /* Loading Animation */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading .btn-reset {
            position: relative;
        }

        .loading .btn-reset::after {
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

        .password-requirements {
            background: rgba(44, 123, 229, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
            font-size: 0.85rem;
        }

        .password-requirements h5 {
            color: var(--primary-color);
            font-size: 0.9rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .requirements-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .requirements-list li {
            padding: 3px 0;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .requirements-list li i {
            font-size: 0.8rem;
            width: 12px;
        }

        .requirements-list li.valid {
            color: var(--success-color);
        }

        .requirements-list li.invalid {
            color: var(--danger-color);
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <!-- Left Side - Security/Branding -->
        <div class="reset-image">
            <div class="image-content">
                <div class="security-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>Secure Password Reset</h1>
                <p class="subtitle">Your farm data security is our top priority. Follow these steps to create a new, strong password.</p>
                
                <div class="security-features">
                    <div class="security-item">
                        <i class="fas fa-lock"></i>
                        <div class="security-content">
                            <h4>End-to-End Encryption</h4>
                            <p>All password data is encrypted during transmission</p>
                        </div>
                    </div>
                    <div class="security-item">
                        <i class="fas fa-key"></i>
                        <div class="security-content">
                            <h4>Secure Token Validation</h4>
                            <p>Time-limited tokens ensure maximum security</p>
                        </div>
                    </div>
                    <div class="security-item">
                        <i class="fas fa-user-shield"></i>
                        <div class="security-content">
                            <h4>Identity Protection</h4>
                            <p>Your account data remains completely private</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Reset Form -->
        <div class="reset-form">
            <div class="form-header">
                <div class="logo">
                    <i class="fas fa-feather-alt"></i>
                    <span>Zealot Agriworks</span>
                </div>
                <h2>Reset Your Password</h2>
                <p>Create a new secure password for your Zealot Agriworks account</p>
            </div>

            <div class="progress-indicator">
                <div class="step-indicator completed"></div>
                <div class="step-indicator completed"></div>
                <div class="step-indicator active"></div>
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

            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                </div>
            @endif

            <div class="info-box">
                <h4><i class="fas fa-info-circle me-2"></i>Password Reset Instructions</h4>
                <p>Choose a strong password that you haven't used before. Your new password will be used to access all dairy & poultry farm management features securely.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" id="resetForm">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div style="position: relative;">
                        <input 
                            id="email" 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ $email ?? old('email') }}" 
                            required 
                            autocomplete="email" 
                            readonly
                            style="background-color: #f8f9fa;"
                        >
                        <i class="input-icon fas fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <div style="position: relative;">
                        <input 
                            id="password" 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            placeholder="Enter your new password"
                        >
                        <i class="input-icon fas fa-lock"></i>
                    </div>
                    <div id="password-strength" class="password-strength"></div>
                    <div class="password-requirements">
                        <h5>Password Requirements:</h5>
                        <ul class="requirements-list">
                            <li id="req-length"><i class="fas fa-times"></i> At least 8 characters long</li>
                            <li id="req-lowercase"><i class="fas fa-times"></i> Contains lowercase letter (a-z)</li>
                            <li id="req-uppercase"><i class="fas fa-times"></i> Contains uppercase letter (A-Z)</li>
                            <li id="req-number"><i class="fas fa-times"></i> Contains number (0-9)</li>
                            <li id="req-special"><i class="fas fa-times"></i> Contains special character (!@#$%^&*)</li>
                        </ul>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <div style="position: relative;">
                        <input 
                            id="password_confirmation" 
                            type="password" 
                            class="form-control" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            placeholder="Confirm your new password"
                        >
                        <i class="input-icon fas fa-lock"></i>
                    </div>
                    <div id="password-match" class="password-match"></div>
                </div>

                <button type="submit" class="btn-reset">
                    <i class="fas fa-key me-2"></i>
                    Reset Password
                </button>
            </form>

            <div class="form-footer">
                <p style="color: var(--secondary-color); margin-bottom: 15px;">
                    Remember your password? 
                    <a href="{{ route('login') }}">Back to Login</a>
                </p>
                <p style="color: var(--secondary-color); font-size: 0.85rem;">
                    <i class="fas fa-shield-alt me-1"></i>
                    This password reset link will expire in 60 minutes for security
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form submission loading state
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const form = e.target;
            const button = form.querySelector('.btn-reset');
            
            // Add loading class
            form.classList.add('loading');
            button.innerHTML = '<i class="fas fa-spinner me-2"></i>Resetting Password...';
            
            // Remove loading state after 10 seconds (in case of issues)
            setTimeout(() => {
                form.classList.remove('loading');
                button.innerHTML = '<i class="fas fa-key me-2"></i>Reset Password';
            }, 10000);
        });

        // Password strength and validation
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        const strengthDiv = document.getElementById('password-strength');
        const matchDiv = document.getElementById('password-match');

        const requirements = {
            length: document.getElementById('req-length'),
            lowercase: document.getElementById('req-lowercase'),
            uppercase: document.getElementById('req-uppercase'),
            number: document.getElementById('req-number'),
            special: document.getElementById('req-special')
        };

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            // Update requirements
            updateRequirement(requirements.length, password.length >= 8);
            updateRequirement(requirements.lowercase, /[a-z]/.test(password));
            updateRequirement(requirements.uppercase, /[A-Z]/.test(password));
            updateRequirement(requirements.number, /[0-9]/.test(password));
            updateRequirement(requirements.special, /[!@#$%^&*(),.?":{}|<>]/.test(password));
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
                return;
            }
            
            let strengthText = '';
            let strengthClass = '';
            
            if (strength < 3) {
                strengthText = '<i class="fas fa-exclamation-triangle"></i> Weak password';
                strengthClass = 'strength-weak';
            } else if (strength < 4) {
                strengthText = '<i class="fas fa-shield-alt"></i> Medium strength';
                strengthClass = 'strength-medium';
            } else {
                strengthText = '<i class="fas fa-check-circle"></i> Strong password';
                strengthClass = 'strength-strong';
            }
            
            strengthDiv.innerHTML = `<span class="${strengthClass}">${strengthText}</span>`;
            
            // Check password match if confirm field has value
            if (passwordConfirmInput.value) {
                checkPasswordMatch();
            }
        });

        passwordConfirmInput.addEventListener('input', checkPasswordMatch);

        function updateRequirement(element, isValid) {
            if (isValid) {
                element.classList.remove('invalid');
                element.classList.add('valid');
                element.querySelector('i').className = 'fas fa-check';
            } else {
                element.classList.remove('valid');
                element.classList.add('invalid');
                element.querySelector('i').className = 'fas fa-times';
            }
        }

        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmInput.value;
            
            if (confirmPassword.length === 0) {
                matchDiv.innerHTML = '';
                passwordConfirmInput.style.borderColor = '';
                return;
            }
            
            if (password === confirmPassword) {
                matchDiv.innerHTML = '<span class="match-success"><i class="fas fa-check"></i> Passwords match perfectly</span>';
                passwordConfirmInput.style.borderColor = 'var(--success-color)';
            } else {
                matchDiv.innerHTML = '<span class="match-error"><i class="fas fa-times"></i> Passwords do not match</span>';
                passwordConfirmInput.style.borderColor = 'var(--danger-color)';
            }
        }

        function checkPasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;
            return strength;
        }

        // Add focus/blur effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                if (!this.readOnly) {
                    this.parentElement.style.transform = 'scale(1.02)';
                }
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Form validation before submission
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmInput.value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                passwordConfirmInput.focus();
                matchDiv.innerHTML = '<span class="match-error"><i class="fas fa-times"></i> Passwords must match before submitting</span>';
                return false;
            }
            
            const strength = checkPasswordStrength(password);
            if (strength < 4) {
                e.preventDefault();
                passwordInput.focus();
                strengthDiv.innerHTML = '<span class="strength-weak"><i class="fas fa-exclamation-triangle"></i> Please use a stronger password</span>';
                return false;
            }
        });
    </script>
</body>
</html>
