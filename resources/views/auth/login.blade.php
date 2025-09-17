
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
        }
        
        .splash-image {
            background-image: url('/storage/img/splashart.png');
            background-size: cover;
            background-position: center;
            min-height: 600px;
        }
        
        .login-form {
            padding: 3rem 2rem;
        }
        
        .logo {
            width: 112px;
            height: auto;
            margin-bottom: 2rem;
        }
        
        .form-floating {
            margin-bottom: 1.5rem;
        }
        
        .form-control:focus {
            border-color: #1E90FF;
            box-shadow: 0 0 0 0.2rem rgba(30, 144, 255, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            border: none;
            border-radius: 50px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 144, 255, 0.3);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }
        
        .password-toggle:hover {
            color: #1E90FF;
        }
        
        @media (max-width: 768px) {
            .splash-image {
                display: none;
            }
            
            .login-form {
                padding: 2rem 1.5rem;
            }
        }

        /* ABANG Brand Modal Styles */
        .abang-modal {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .abang-modal-header {
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            border: none;
            padding: 2rem;
            position: relative;
        }

        .abang-modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .abang-icon-wrapper {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .abang-icon-wrapper i {
            font-size: 1.5rem;
            color: white;
        }

        .abang-title {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .abang-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            font-weight: 400;
        }

        .abang-close {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
            transition: all 0.3s ease;
        }

        .abang-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        .abang-modal-body {
            padding: 2.5rem;
            background: #f8fafc;
        }

        .abang-illustration {
            position: relative;
        }

        .abang-icon-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(30, 144, 255, 0.3);
            position: relative;
        }

        .abang-icon-circle::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            border-radius: 50%;
            opacity: 0.2;
            z-index: -1;
        }

        .abang-icon-circle i {
            font-size: 2rem;
            color: white;
        }

        .abang-heading {
            color: #2d3748;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .abang-description {
            color: #718096;
            font-size: 1rem;
            line-height: 1.6;
        }

        .abang-contact-card,
        .abang-process-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .abang-contact-card:hover,
        .abang-process-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .abang-card-header {
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .abang-card-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .abang-card-icon i {
            color: white;
            font-size: 1.2rem;
        }

        .abang-card-title {
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
        }

        .abang-card-body {
            padding: 1.5rem;
        }

        .abang-contact-item {
            margin-bottom: 1.5rem;
        }

        .abang-contact-item:last-child {
            margin-bottom: 0;
        }

        .abang-contact-label {
            color: #718096;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .abang-contact-value {
            color: #2d3748;
            font-weight: 600;
            font-size: 1rem;
        }

        .abang-contact-link {
            color: #1E90FF;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .abang-contact-link:hover {
            color: #4169E1;
            transform: translateX(5px);
        }

        .abang-contact-hours {
            color: #4a5568;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .abang-process-step {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .abang-process-step:last-child {
            margin-bottom: 0;
        }

        .abang-step-number {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .abang-step-content {
            flex: 1;
        }

        .abang-step-title {
            color: #2d3748;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .abang-step-desc {
            color: #718096;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .abang-security-notice {
            background: linear-gradient(135deg, #e6fffa 0%, #f0fff4 100%);
            border: 1px solid #9ae6b4;
            border-radius: 15px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .abang-notice-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #38b2ac 0%, #48bb78 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .abang-notice-icon i {
            color: white;
            font-size: 1.2rem;
        }

        .abang-notice-content {
            color: #2d3748;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .abang-modal-footer {
            background: #f8fafc;
            border: none;
            padding: 1.5rem 2.5rem;
            gap: 1rem;
        }

        .abang-btn-primary {
            background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .abang-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 144, 255, 0.3);
            color: white;
        }

        .abang-btn-secondary {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            color: #718096;
            transition: all 0.3s ease;
        }

        .abang-btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e0;
            color: #4a5568;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .abang-modal-body {
                padding: 1.5rem;
            }
            
            .abang-modal-footer {
                padding: 1rem 1.5rem;
            }
            
            .abang-card-header {
                padding: 1rem;
            }
            
            .abang-card-body {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="row g-0">
                <!-- Left: Splash Art Image -->
                <div class="col-md-6 splash-image"></div>
                
                <!-- Right: Login Form -->
                <div class="col-md-6">
                    <div class="login-form">
                        <div class="text-center">
                            <img src="/assets/sjjdo-logo.png" alt="Logo" class="logo">
                            <h2 class="h3 fw-bold text-primary mb-4">ADMIN LOGIN</h2>
                        </div>
                        
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="form-floating mb-3">
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       placeholder="Email Address"
                                       value="{{ old('email') }}"
                                       required 
                                       autofocus>
                                <label for="email">Email Address</label>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="form-floating mb-3 position-relative">
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Password"
                                       required>
                                <label for="password">Password</label>
                                <button type="button" 
                                        class="password-toggle" 
                                        onclick="togglePassword()">
                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="d-flex justify-content-end mb-4">
                                <a href="#" class="text-decoration-none text-primary small" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-login w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content abang-modal">
                <div class="modal-header abang-modal-header">
                    <div class="d-flex align-items-center">
                        <div class="abang-icon-wrapper me-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h4 class="modal-title abang-title mb-0" id="forgotPasswordModalLabel">
                                Forgot Password?
                            </h4>
                            <p class="abang-subtitle mb-0">Secure password recovery</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close abang-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body abang-modal-body">
                    <div class="text-center mb-4">
                        <div class="abang-illustration mb-3">
                            <div class="abang-icon-circle">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                        <h3 class="abang-heading">Contact Your Superadmin</h3>
                        <p class="abang-description">For maximum security, password resets are handled manually by your superadmin.</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="abang-contact-card">
                                <div class="abang-card-header">
                                    <div class="abang-card-icon">
                                        <i class="fas fa-address-book"></i>
                                    </div>
                                    <h5 class="abang-card-title">Contact Information</h5>
                                </div>
                                <div class="abang-card-body">
                                    <div class="abang-contact-item">
                                        <div class="abang-contact-label">Superadmin</div>
                                        <div class="abang-contact-value">John Mark</div>
                                    </div>
                                    <div class="abang-contact-item">
                                        <div class="abang-contact-label">Email</div>
                                        <a href="mailto:johnmark@abang.com" class="abang-contact-link">
                                            <i class="fas fa-envelope me-2"></i>
                                            johnmark@abang.com
                                        </a>
                                    </div>
                                    <div class="abang-contact-item">
                                        <div class="abang-contact-label">Phone</div>
                                        <a href="tel:+639123456789" class="abang-contact-link">
                                            <i class="fas fa-phone me-2"></i>
                                            +63 912 345 6789
                                        </a>
                                    </div>
                                    <div class="abang-contact-item">
                                        <div class="abang-contact-label">Office Hours</div>
                                        <div class="abang-contact-hours">
                                            <div>Mon - Fri: 8:00 AM - 6:00 PM</div>
                                            <div>Sat: 9:00 AM - 2:00 PM</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="abang-process-card">
                                <div class="abang-card-header">
                                    <div class="abang-card-icon">
                                        <i class="fas fa-list-ol"></i>
                                    </div>
                                    <h5 class="abang-card-title">Process Steps</h5>
                                </div>
                                <div class="abang-card-body">
                                    <div class="abang-process-step">
                                        <div class="abang-step-number">1</div>
                                        <div class="abang-step-content">
                                            <div class="abang-step-title">Contact Superadmin</div>
                                            <div class="abang-step-desc">Call, email, or visit in person</div>
                                        </div>
                                    </div>
                                    <div class="abang-process-step">
                                        <div class="abang-step-number">2</div>
                                        <div class="abang-step-content">
                                            <div class="abang-step-title">Identity Verification</div>
                                            <div class="abang-step-desc">Provide your user ID and verify identity</div>
                                        </div>
                                    </div>
                                    <div class="abang-process-step">
                                        <div class="abang-step-number">3</div>
                                        <div class="abang-step-content">
                                            <div class="abang-step-title">Password Reset</div>
                                            <div class="abang-step-desc">New password sent to your email</div>
                                        </div>
                                    </div>
                                    <div class="abang-process-step">
                                        <div class="abang-step-number">4</div>
                                        <div class="abang-step-content">
                                            <div class="abang-step-title">Change Password</div>
                                            <div class="abang-step-desc">Change it on first login</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="abang-security-notice">
                        <div class="abang-notice-icon">
                            <i class="fas fa-shield-check"></i>
                        </div>
                        <div class="abang-notice-content">
                            <strong>Security Notice:</strong> Password resets are handled manually to ensure maximum security for your ABANG account.
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer abang-modal-footer">
                    <button type="button" class="btn abang-btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>
                        Close
                    </button>
                    <a href="mailto:johnmark@abang.com?subject=Password Reset Request" class="btn abang-btn-primary">
                        <i class="fas fa-envelope me-2"></i>
                        Send Email Request
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Dynamic Dialog Component -->
    @include('shared.components.dynamic-dialog')
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }

        // Handle login error dialogs
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('dialog'))
                const dialogData = @json(session('dialog'));
                if (window.DynamicDialog) {
                    window.DynamicDialog.show(dialogData);
                }
            @endif
        });
    </script>
</body>
</html>