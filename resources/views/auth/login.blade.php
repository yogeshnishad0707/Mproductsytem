@extends('layouts.auth')

@section('title', 'Login - Medical Product System')

@section('content')
    <div class="row justify-content-center align-items-center min-vh-50 py-4">
        <div class="col-12 col-md-10 col-lg-9 col-xl-8">
            <div class="auth-card-split">
                <!-- Left Side - Form -->
                <div class="form-side">
                    <div class="form-content">
                        <!-- Logo -->
                        <div class="logo-section mb-4">
                            <div class="logo-badge">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <span class="logo-text">HiHealth</span>
                        </div>

                        <!-- Welcome Text -->
                        <div class="welcome-section mb-4">
                            <h4 class="welcome-title mb-1">Welcome back</h4>
                            <p class="welcome-subtitle text-muted">Enter your credentials to access your account</p>
                        </div>

                        <!-- Login Form -->
                        <form method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf

                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label-custom">Email address</label>
                                <input type="email" class="form-control-custom @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}"
                                    placeholder="Enter your email address" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            {{-- <div class="mb-3">
                                <label for="password" class="form-label-custom">Password</label>
                                <input type="password" class="form-control-custom @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="••••••••" required>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            <div class="mb-3 position-relative">
                                <label for="password" class="form-label-custom">Password</label>

                                <input type="password"
                                    class="form-control-custom pe-5 @error('password') is-invalid @enderror" id="password"
                                    name="password" placeholder="••••••••" required>

                                <!-- Eye Icon -->
                                <span class="position-absolute mt-4 end-0 translate-middle-y me-2 cursor-pointer"
                                    onclick="togglePassword()">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </span>

                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>


                            <!-- Forgot Password Link -->
                            {{-- <div class="text-end mb-4">
                                <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                                <a href="#" class="forgot-link">Forgot password?</a>
                            </div> --}}

                            <!-- Submit Button -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn-login">
                                    Login account
                                </button>
                            </div>

                            {{-- <!-- Divider -->
                            <div class="divider-section mb-3">
                                <span class="divider-text">OR</span>
                            </div>

                            <!-- Google Sign In -->
                            <div class="d-grid mb-4">
                                <button type="button" class="btn-google">
                                    <img src="https://cdn.cdnlogo.com/logos/g/35/google-icon.svg" alt="Google"
                                        class="google-icon">
                                    Continue with Google
                                </button>
                            </div>

                            <!-- Register Link -->
                            <div class="text-center">
                                <p class="register-text mb-0">
                                    Don't have an account yet?
                                    <a href="{{ route('register') }}" class="register-link">Register for free</a>
                                </p>
                            </div> --}}
                        </form>
                    </div>
                </div>

                <!-- Right Side - Image -->
                <div class="image-side">
                    <div class="image-overlay"></div>
                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&q=80" alt="Medical"
                        class="side-image">
                    <div class="image-content">
                        <div class="stethoscope-icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form submission handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('.btn-login');
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
            submitBtn.disabled = true;
        });

        // Input focus animations
        document.querySelectorAll('.form-control-custom').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.classList.remove('focused');
                }
            });
        });
    </script>
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

@endsection
