@extends('layouts.dashboard')

@section('title', 'Change Password')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-key mr-2"></i>Change Password</h1>
            <p class="text-muted mb-0">Update your account password and enhance security settings</p>
        </div>
        <div>
            <a href="{{ route('profile.index') }}" class="btn btn-info mr-2">
                <i class="fas fa-arrow-left mr-2"></i>Back to Profile
            </a>
            <button class="btn btn-primary" onclick="generatePassword()">
                <i class="fas fa-random mr-2"></i>Generate Password
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-shield-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Password Strength</span>
                    <span class="info-box-number">Strong</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        Secure Password
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Last Changed</span>
                    <span class="info-box-number">45 Days</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-clock"></i>
                        </span>
                        Recently updated
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Password Expiry</span>
                    <span class="info-box-number">45 Days</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 50%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i>
                        </span>
                        Until expiry
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-user-lock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Security Score</span>
                    <span class="info-box-number">92%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-star"></i>
                        </span>
                        Excellent rating
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Change Password Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-key mr-1"></i>
                        Update Password
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" onclick="togglePasswordVisibility()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('profile.update-password') }}" method="POST" id="changePasswordForm">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="current_password">
                                <i class="fas fa-lock mr-1"></i>Current Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" name="current_password" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fas fa-eye" onclick="togglePasswordField('current_password')"></i>
                                    </span>
                                </div>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-key mr-1"></i>New Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fas fa-eye" onclick="togglePasswordField('password')"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mt-2">
                                <div class="password-strength">
                                    <small class="text-muted">Password strength:</small>
                                    <div class="progress mt-1" style="height: 6px;">
                                        <div class="progress-bar" id="passwordStrengthBar" style="width: 0%"></div>
                                    </div>
                                    <small id="passwordStrengthText" class="text-muted">Enter a password to see strength</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">
                                <i class="fas fa-check-double mr-1"></i>Confirm New Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" name="password_confirmation" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fas fa-eye" onclick="togglePasswordField('password_confirmation')"></i>
                                    </span>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="logout_other_devices">
                                <label class="custom-control-label" for="logout_other_devices">
                                    Log out from all other devices after changing password
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i>Update Password
                                </button>
                                <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times mr-1"></i>Cancel
                                </a>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" class="btn btn-outline-info" onclick="generatePassword()">
                                    <i class="fas fa-random mr-1"></i>Generate Strong Password
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Password Requirements -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-check mr-1"></i>
                        Password Requirements
                    </h3>
                </div>
                <div class="card-body">
                    <div class="password-requirements">
                        <div class="requirement-item d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success mr-2" id="length-check"></i>
                            <span>At least 8 characters long</span>
                        </div>
                        <div class="requirement-item d-flex align-items-center mb-2">
                            <i class="fas fa-times-circle text-danger mr-2" id="uppercase-check"></i>
                            <span>Contains at least one uppercase letter</span>
                        </div>
                        <div class="requirement-item d-flex align-items-center mb-2">
                            <i class="fas fa-times-circle text-danger mr-2" id="lowercase-check"></i>
                            <span>Contains at least one lowercase letter</span>
                        </div>
                        <div class="requirement-item d-flex align-items-center mb-2">
                            <i class="fas fa-times-circle text-danger mr-2" id="number-check"></i>
                            <span>Contains at least one number</span>
                        </div>
                        <div class="requirement-item d-flex align-items-center">
                            <i class="fas fa-times-circle text-danger mr-2" id="special-check"></i>
                            <span>Contains at least one special character (!@#$%^&*)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Security Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Security Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="security-tips">
                        <div class="tip-item mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; min-width: 30px;">
                                    <i class="fas fa-shield-alt text-white" style="font-size: 12px;"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">Use Strong Passwords</div>
                                    <div class="text-muted small">Create passwords with a mix of letters, numbers, and symbols</div>
                                </div>
                            </div>
                        </div>
                        <div class="tip-item mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-start">
                                <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; min-width: 30px;">
                                    <i class="fas fa-sync-alt text-white" style="font-size: 12px;"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">Regular Updates</div>
                                    <div class="text-muted small">Change your password every 90 days for better security</div>
                                </div>
                            </div>
                        </div>
                        <div class="tip-item mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-start">
                                <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; min-width: 30px;">
                                    <i class="fas fa-user-secret text-white" style="font-size: 12px;"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">Keep It Private</div>
                                    <div class="text-muted small">Never share your password with anyone or write it down</div>
                                </div>
                            </div>
                        </div>
                        <div class="tip-item">
                            <div class="d-flex align-items-start">
                                <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; min-width: 30px;">
                                    <i class="fas fa-mobile-alt text-white" style="font-size: 12px;"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">Enable 2FA</div>
                                    <div class="text-muted small">Use two-factor authentication for additional security</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password History -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Recent Changes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-primary">This Month</span>
                        </div>
                        <div>
                            <i class="fas fa-key bg-success"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 45 days ago</span>
                                <h3 class="timeline-header">Password Changed</h3>
                                <div class="timeline-body">
                                    Successfully updated account password
                                </div>
                            </div>
                        </div>
                        <div class="time-label">
                            <span class="bg-secondary">Last Quarter</span>
                        </div>
                        <div>
                            <i class="fas fa-shield-alt bg-info"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 3 months ago</span>
                                <h3 class="timeline-header">2FA Enabled</h3>
                                <div class="timeline-body">
                                    Two-factor authentication was enabled
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        Password expires in 45 days
                    </small>
                </div>
            </div>

            <!-- Security Score -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Security Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">Strong</h5>
                                <span class="description-text">STRENGTH</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">92%</h5>
                                <span class="description-text">SCORE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">45</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">45</h5>
                                <span class="description-text">EXPIRES</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    // Password strength checker
    $('#password').on('input', function() {
        checkPasswordStrength($(this).val());
        checkPasswordRequirements($(this).val());
    });

    // Form validation
    $('#changePasswordForm').on('submit', function(e) {
        const password = $('#password').val();
        const confirmPassword = $('#password_confirmation').val();
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
        
        if (!isPasswordStrong(password)) {
            e.preventDefault();
            alert('Password does not meet the minimum requirements!');
            return false;
        }
    });
});

function checkPasswordStrength(password) {
    let strength = 0;
    let strengthText = '';
    let strengthColor = '';
    
    if (password.length >= 8) strength += 20;
    if (password.match(/[a-z]/)) strength += 20;
    if (password.match(/[A-Z]/)) strength += 20;
    if (password.match(/[0-9]/)) strength += 20;
    if (password.match(/[^a-zA-Z0-9]/)) strength += 20;
    
    if (strength < 40) {
        strengthText = 'Weak';
        strengthColor = 'bg-danger';
    } else if (strength < 80) {
        strengthText = 'Medium';
        strengthColor = 'bg-warning';
    } else {
        strengthText = 'Strong';
        strengthColor = 'bg-success';
    }
    
    $('#passwordStrengthBar').css('width', strength + '%').removeClass().addClass('progress-bar ' + strengthColor);
    $('#passwordStrengthText').text(strengthText).removeClass().addClass('text-' + strengthColor.replace('bg-', ''));
}

function checkPasswordRequirements(password) {
    const requirements = {
        'length-check': password.length >= 8,
        'uppercase-check': /[A-Z]/.test(password),
        'lowercase-check': /[a-z]/.test(password),
        'number-check': /[0-9]/.test(password),
        'special-check': /[^a-zA-Z0-9]/.test(password)
    };
    
    Object.keys(requirements).forEach(function(id) {
        const icon = $('#' + id);
        if (requirements[id]) {
            icon.removeClass('fas fa-times-circle text-danger').addClass('fas fa-check-circle text-success');
        } else {
            icon.removeClass('fas fa-check-circle text-success').addClass('fas fa-times-circle text-danger');
        }
    });
}

function isPasswordStrong(password) {
    return password.length >= 8 &&
           /[a-z]/.test(password) &&
           /[A-Z]/.test(password) &&
           /[0-9]/.test(password) &&
           /[^a-zA-Z0-9]/.test(password);
}

function togglePasswordField(fieldId) {
    const field = $('#' + fieldId);
    const icon = field.next('.input-group-append').find('i');
    
    if (field.attr('type') === 'password') {
        field.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        field.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
}

function generatePassword() {
    const length = 12;
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    let password = "";
    
    // Ensure at least one character from each required type
    password += "abcdefghijklmnopqrstuvwxyz"[Math.floor(Math.random() * 26)]; // lowercase
    password += "ABCDEFGHIJKLMNOPQRSTUVWXYZ"[Math.floor(Math.random() * 26)]; // uppercase
    password += "0123456789"[Math.floor(Math.random() * 10)]; // number
    password += "!@#$%^&*"[Math.floor(Math.random() * 8)]; // special
    
    // Fill the rest randomly
    for (let i = password.length; i < length; i++) {
        password += charset[Math.floor(Math.random() * charset.length)];
    }
    
    // Shuffle the password
    password = password.split('').sort(() => Math.random() - 0.5).join('');
    
    $('#password').val(password);
    $('#password_confirmation').val('');
    
    checkPasswordStrength(password);
    checkPasswordRequirements(password);
    
    alert('Strong password generated! Please confirm it in the confirmation field.');
}

function togglePasswordVisibility() {
    const currentType = $('#password').attr('type');
    const newType = currentType === 'password' ? 'text' : 'password';
    
    $('#password, #password_confirmation, #current_password').attr('type', newType);
    
    const icon = $('#toggleIcon');
    if (newType === 'text') {
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
}
</script>
@stop
