@extends('layouts.auth')

@section('title', 'Register - Medical Product System')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="mb-0">
                        <i class="fas fa-heartbeat me-2"></i>MedShop
                    </h4>
                    <p class="mb-0">Create Your Account</p>
                </div>

                <div class="card-body p-5">
                    <h4 class="text-center mb-4">Sign Up</h4>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name') }}"
                                        placeholder="Enter your full name" required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}"
                                        placeholder="Enter your email" required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone') }}"
                                        placeholder="Enter your phone number" required>
                                </div>
                                @error('phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Account Type *</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type"
                                    name="type" required>
                                    <option value="">Select account type</option>
                                    <option value="buyer" {{ old('type') == 'buyer' ? 'selected' : '' }}>Buyer
                                        (Hospital/Clinic)</option>
                                    <option value="vendor" {{ old('type') == 'vendor' ? 'selected' : '' }}>Vendor
                                        (Distributor/Manufacturer)</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Create password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Minimum 8 characters</small>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" placeholder="Confirm password" required>
                                </div>
                            </div>
                        </div>

                        <!-- Additional fields based on account type -->
                        <div id="additional-fields">
                            <!-- Fields will be loaded dynamically via JavaScript -->
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror"
                                id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the
                                <a href="#" class="text-decoration-none">Terms of Service</a> and
                                <a href="#" class="text-decoration-none">Privacy Policy</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="mb-0">
                                Already have an account?
                                <a href="{{ route('login') }}" class="text-decoration-none">Sign In</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Load additional fields based on account type
        document.getElementById('type').addEventListener('change', function() {
            const type = this.value;
            const container = document.getElementById('additional-fields');

            let html = '';

            if (type === 'buyer') {
                html = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="business_name" class="form-label">Business/Hospital Name *</label>
                        <input type="text" class="form-control" id="business_name" name="business_name" 
                               value="{{ old('business_name') }}" placeholder="Enter business name">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="business_type" class="form-label">Business Type *</label>
                        <select class="form-select" id="business_type" name="business_type">
                            <option value="">Select type</option>
                            <option value="hospital">Hospital</option>
                            <option value="clinic">Clinic</option>
                            <option value="medical_store">Medical Store</option>
                            <option value="pharmacy_chain">Pharmacy Chain</option>
                            <option value="individual_pharmacy">Individual Pharmacy</option>
                            <option value="diagnostic_center">Diagnostic Center</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gst_number" class="form-label">GST Number</label>
                        <input type="text" class="form-control" id="gst_number" name="gst_number" 
                               value="{{ old('gst_number') }}" placeholder="Enter GST number">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="license_number" class="form-label">License Number</label>
                        <input type="text" class="form-control" id="license_number" name="license_number" 
                               value="{{ old('license_number') }}" placeholder="Enter license number">
                    </div>
                </div>
            `;
            } else if (type === 'vendor') {
                html = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="business_name" class="form-label">Business Name *</label>
                        <input type="text" class="form-control" id="business_name" name="business_name" 
                               value="{{ old('business_name') }}" placeholder="Enter business name">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="business_type" class="form-label">Business Type *</label>
                        <select class="form-select" id="business_type" name="business_type">
                            <option value="">Select type</option>
                            <option value="distributor">Distributor</option>
                            <option value="wholesaler">Wholesaler</option>
                            <option value="manufacturer">Manufacturer</option>
                            <option value="super_stockist">Super Stockist</option>
                            <option value="importer">Importer</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gst_number" class="form-label">GST Number *</label>
                        <input type="text" class="form-control" id="gst_number" name="gst_number" 
                               value="{{ old('gst_number') }}" placeholder="Enter GST number" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="drug_license_number" class="form-label">Drug License Number</label>
                        <input type="text" class="form-control" id="drug_license_number" name="drug_license_number" 
                               value="{{ old('drug_license_number') }}" placeholder="Enter drug license number">
                    </div>
                </div>
            `;
            }

            container.innerHTML = html;
        });

        // Trigger change event on page load if type is already selected
        const typeSelect = document.getElementById('type');
        if (typeSelect.value) {
            typeSelect.dispatchEvent(new Event('change'));
        }
    </script>
@endsection
