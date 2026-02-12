@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
        </div>

        <div class="row">
            <!-- Left Column: Profile Info -->
            <div class="col-lg-4">
                <!-- Profile Card -->
                <div class="card shadow mb-4">
                    <div class="card-body text-center">
                        <div class="profile-avatar mb-4">
                            @if (auth()->user()->profile_image)
                                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                                    class="rounded-circle img-thumbnail" alt="{{ auth()->user()->name }}"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="avatar-placeholder rounded-circle mx-auto d-flex align-items-center justify-content-center"
                                    style="width: 150px; height: 150px; background-color: #1a73e8; color: white; font-size: 3rem;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <h4 class="mb-1">{{ auth()->user()->name }}</h4>
                        <p class="text-muted mb-2">{{ auth()->user()->email }}</p>

                        <div class="mb-3">
                            <span class="badge bg-primary fs-6">
                                {{ ucfirst(auth()->user()->type) }}
                            </span>
                            @if (auth()->user()->is_verified)
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check-circle me-1"></i>Verified
                                </span>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#changePasswordModal">
                                <i class="fas fa-key me-2"></i>Change Password
                            </button>
                            @if (auth()->user()->type === 'buyer' && auth()->user()->buyer)
                                <button class="btn btn-outline-info" onclick="showCreditInfo()">
                                    <i class="fas fa-credit-card me-2"></i>Credit Information
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                @if (auth()->user()->type === 'buyer')
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Purchase Stats</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Orders:</span>
                                <span class="fw-bold" id="buyerTotalOrders">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>This Month:</span>
                                <span class="fw-bold" id="buyerMonthOrders">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Spent:</span>
                                <span class="fw-bold" id="buyerTotalSpent">₹0</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Credit Limit:</span>
                                <span class="fw-bold" id="buyerCreditLimit">₹0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Credit Used:</span>
                                <span class="fw-bold" id="buyerCreditUsed">₹0</span>
                            </div>
                            <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar bg-success" id="creditProgress" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (auth()->user()->type === 'vendor')
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Sales Stats</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Orders:</span>
                                <span class="fw-bold" id="vendorTotalOrders">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>This Month:</span>
                                <span class="fw-bold" id="vendorMonthOrders">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Sales:</span>
                                <span class="fw-bold" id="vendorTotalSales">₹0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Avg Rating:</span>
                                <span class="fw-bold" id="vendorRating">0.0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Successful Orders:</span>
                                <span class="fw-bold" id="vendorSuccessful">0</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Profile Details -->
            <div class="col-lg-8">
                <!-- Personal Information Card -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Personal Information</h6>
                        <button class="btn btn-sm btn-primary" onclick="editPersonalInfo()">
                            <i class="fas fa-edit me-2"></i>Edit
                        </button>
                    </div>
                    <div class="card-body">
                        <form id="personalInfoForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ auth()->user()->name }}" required readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="email"
                                        value="{{ auth()->user()->email }}" required readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" name="phone"
                                        value="{{ auth()->user()->phone }}" required readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Profile Image</label>
                                    <input type="file" class="form-control" name="profile_image" accept="image/*"
                                        style="display: none;" id="profileImageInput">
                                    <button type="button" class="btn btn-outline-secondary w-100"
                                        onclick="$('#profileImageInput').click()" id="uploadImageBtn">
                                        <i class="fas fa-upload me-2"></i>Upload Image
                                    </button>
                                </div>
                            </div>

                            <div class="d-none" id="personalInfoButtons">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="cancelPersonalEdit()">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Business Information Card -->
                @if (auth()->user()->type === 'buyer' && auth()->user()->buyer)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Business Information</h6>
                            <button class="btn btn-sm btn-primary" onclick="editBusinessInfo()">
                                <i class="fas fa-edit me-2"></i>Edit
                            </button>
                        </div>
                        <div class="card-body">
                            <form id="businessInfoForm">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Business Name *</label>
                                        <input type="text" class="form-control" name="business_name"
                                            value="{{ auth()->user()->buyer->business_name }}" required readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Business Type *</label>
                                        <select class="form-select" name="business_type" required disabled>
                                            <option value="hospital"
                                                {{ auth()->user()->buyer->business_type === 'hospital' ? 'selected' : '' }}>
                                                Hospital</option>
                                            <option value="clinic"
                                                {{ auth()->user()->buyer->business_type === 'clinic' ? 'selected' : '' }}>
                                                Clinic</option>
                                            <option value="medical_store"
                                                {{ auth()->user()->buyer->business_type === 'medical_store' ? 'selected' : '' }}>
                                                Medical Store</option>
                                            <option value="pharmacy_chain"
                                                {{ auth()->user()->buyer->business_type === 'pharmacy_chain' ? 'selected' : '' }}>
                                                Pharmacy Chain</option>
                                            <option value="individual_pharmacy"
                                                {{ auth()->user()->buyer->business_type === 'individual_pharmacy' ? 'selected' : '' }}>
                                                Individual Pharmacy</option>
                                            <option value="diagnostic_center"
                                                {{ auth()->user()->buyer->business_type === 'diagnostic_center' ? 'selected' : '' }}>
                                                Diagnostic Center</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Contact Person *</label>
                                        <input type="text" class="form-control" name="contact_person"
                                            value="{{ auth()->user()->buyer->contact_person }}" required readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Designation</label>
                                        <input type="text" class="form-control" name="designation"
                                            value="{{ auth()->user()->buyer->designation }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">GST Number</label>
                                        <input type="text" class="form-control" name="gst_number"
                                            value="{{ auth()->user()->buyer->gst_number }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">License Number</label>
                                        <input type="text" class="form-control" name="license_number"
                                            value="{{ auth()->user()->buyer->license_number }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Establishment Year</label>
                                        <input type="number" class="form-control" name="establishment_year"
                                            value="{{ auth()->user()->buyer->establishment_year }}" min="1900"
                                            max="{{ date('Y') }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Branches</label>
                                        <input type="number" class="form-control" name="total_branches"
                                            value="{{ auth()->user()->buyer->total_branches }}" min="1" readonly>
                                    </div>
                                </div>

                                <div class="d-none" id="businessInfoButtons">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="cancelBusinessEdit()">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                @if (auth()->user()->type === 'vendor' && auth()->user()->vendor)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Vendor Information</h6>
                            <button class="btn btn-sm btn-primary" onclick="editVendorInfo()">
                                <i class="fas fa-edit me-2"></i>Edit
                            </button>
                        </div>
                        <div class="card-body">
                            <form id="vendorInfoForm">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Business Name *</label>
                                        <input type="text" class="form-control" name="business_name"
                                            value="{{ auth()->user()->vendor->business_name }}" required readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Business Type *</label>
                                        <select class="form-select" name="business_type" required disabled>
                                            <option value="distributor"
                                                {{ auth()->user()->vendor->business_type === 'distributor' ? 'selected' : '' }}>
                                                Distributor</option>
                                            <option value="wholesaler"
                                                {{ auth()->user()->vendor->business_type === 'wholesaler' ? 'selected' : '' }}>
                                                Wholesaler</option>
                                            <option value="manufacturer"
                                                {{ auth()->user()->vendor->business_type === 'manufacturer' ? 'selected' : '' }}>
                                                Manufacturer</option>
                                            <option value="super_stockist"
                                                {{ auth()->user()->vendor->business_type === 'super_stockist' ? 'selected' : '' }}>
                                                Super Stockist</option>
                                            <option value="importer"
                                                {{ auth()->user()->vendor->business_type === 'importer' ? 'selected' : '' }}>
                                                Importer</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Contact Person *</label>
                                        <input type="text" class="form-control" name="contact_person"
                                            value="{{ auth()->user()->vendor->contact_person }}" required readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Designation</label>
                                        <input type="text" class="form-control" name="designation"
                                            value="{{ auth()->user()->vendor->designation }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">GST Number *</label>
                                        <input type="text" class="form-control" name="gst_number"
                                            value="{{ auth()->user()->vendor->gst_number }}" required readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Drug License Number</label>
                                        <input type="text" class="form-control" name="drug_license_number"
                                            value="{{ auth()->user()->vendor->drug_license_number }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Company Registration</label>
                                        <input type="text" class="form-control" name="company_registration_number"
                                            value="{{ auth()->user()->vendor->company_registration_number }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Year of Establishment</label>
                                        <input type="number" class="form-control" name="year_of_establishment"
                                            value="{{ auth()->user()->vendor->year_of_establishment }}" min="1900"
                                            max="{{ date('Y') }}" readonly>
                                    </div>
                                </div>

                                <div class="d-none" id="vendorInfoButtons">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="cancelVendorEdit()">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Addresses Card -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Addresses</h6>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus me-2"></i>Add Address
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="addressesList">
                            <!-- Addresses will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="changePasswordForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Current Password *</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password *</label>
                            <input type="password" class="form-control" name="new_password" required minlength="8">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password *</label>
                            <input type="password" class="form-control" name="new_password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addAddressForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Address Type *</label>
                            @if (auth()->user()->type === 'buyer')
                                <select class="form-select" name="address_type" required>
                                    <option value="shipping">Shipping</option>
                                    <option value="billing">Billing</option>
                                    <option value="registered">Registered</option>
                                    <option value="branch">Branch</option>
                                    <option value="warehouse">Warehouse</option>
                                </select>
                            @else
                                <select class="form-select" name="address_type" required>
                                    <option value="warehouse">Warehouse</option>
                                    <option value="office">Office</option>
                                    <option value="registered">Registered</option>
                                    <option value="dispatch">Dispatch</option>
                                </select>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address Label</label>
                            <input type="text" class="form-control" name="address_label"
                                placeholder="e.g., Main Office, Warehouse 1">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address Line 1 *</label>
                            <input type="text" class="form-control" name="address_line1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" class="form-control" name="address_line2">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" class="form-control" name="city" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State *</label>
                                <select class="form-select" name="state" required>
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->name }}">{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode *</label>
                                <input type="text" class="form-control" name="pincode" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" name="country" value="India" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Person</label>
                                <input type="text" class="form-control" name="contact_person">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="tel" class="form-control" name="contact_phone">
                            </div>
                        </div>

                        @if (auth()->user()->type === 'buyer')
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_default_shipping"
                                        value="1">
                                    <label class="form-check-label">Set as default shipping address</label>
                                </div>
                            </div>
                        @else
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_primary" value="1">
                                    <label class="form-check-label">Set as primary address</label>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Address Modal -->
    <div class="modal fade" id="editAddressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editAddressForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="editAddressId">
                    <div class="modal-body">
                        <!-- Similar to add address form -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadStats();
            loadAddresses();

            // Profile image preview
            $('#profileImageInput').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('.profile-avatar img').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Personal info form
            $('#personalInfoForm').submit(function(e) {
                e.preventDefault();
                updatePersonalInfo();
            });

            @if (auth()->user()->type === 'buyer')
                $('#businessInfoForm').submit(function(e) {
                    e.preventDefault();
                    updateBusinessInfo();
                });
            @endif

            @if (auth()->user()->type === 'vendor')
                $('#vendorInfoForm').submit(function(e) {
                    e.preventDefault();
                    updateVendorInfo();
                });
            @endif

            // Change password form
            $('#changePasswordForm').submit(function(e) {
                e.preventDefault();
                changePassword();
            });

            // Add address form
            $('#addAddressForm').submit(function(e) {
                e.preventDefault();
                addAddress();
            });
        });

        function loadStats() {
            $.ajax({
                url: '{{ route('profile.stats') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const stats = response.data;

                        @if (auth()->user()->type === 'buyer')
                            $('#buyerTotalOrders').text(stats.total_orders || 0);
                            $('#buyerMonthOrders').text(stats.month_orders || 0);
                            $('#buyerTotalSpent').text('₹' + (stats.total_spent || 0));
                            $('#buyerCreditLimit').text('₹' + (stats.credit_limit || 0));
                            $('#buyerCreditUsed').text('₹' + (stats.credit_used || 0));

                            const creditPercentage = stats.credit_limit > 0 ?
                                (stats.credit_used / stats.credit_limit) * 100 : 0;
                            $('#creditProgress').css('width', creditPercentage + '%');
                        @endif

                        @if (auth()->user()->type === 'vendor')
                            $('#vendorTotalOrders').text(stats.total_orders || 0);
                            $('#vendorMonthOrders').text(stats.month_orders || 0);
                            $('#vendorTotalSales').text('₹' + (stats.total_sales || 0));
                            $('#vendorRating').text(stats.rating || '0.0');
                            $('#vendorSuccessful').text(stats.successful_orders || 0);
                        @endif
                    }
                }
            });
        }

        function loadAddresses() {
            $.ajax({
                url: '{{ route('profile.addresses') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const addresses = response.data;
                        let html = '';

                        addresses.forEach(address => {
                            html += `
                            <div class="card mb-3 ${address.is_default_shipping || address.is_primary ? 'border-primary' : ''}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                ${address.address_label || address.address_type} 
                                                ${address.is_default_shipping ? '<span class="badge bg-primary ms-2">Default Shipping</span>' : ''}
                                                ${address.is_primary ? '<span class="badge bg-primary ms-2">Primary</span>' : ''}
                                            </h6>
                                            <p class="mb-1">${address.address_line1}</p>
                                            ${address.address_line2 ? `<p class="mb-1">${address.address_line2}</p>` : ''}
                                            <p class="mb-1">
                                                ${address.city}, ${address.state} - ${address.pincode}
                                            </p>
                                            ${address.contact_person ? `<p class="mb-1">Contact: ${address.contact_person}</p>` : ''}
                                            ${address.contact_phone ? `<p class="mb-1">Phone: ${address.contact_phone}</p>` : ''}
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="editAddress(${address.id})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="deleteAddress(${address.id})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        });

                        if (html === '') {
                            html =
                                '<p class="text-muted text-center">No addresses found. Add your first address.</p>';
                        }

                        $('#addressesList').html(html);
                    }
                }
            });
        }

        function editPersonalInfo() {
            $('#personalInfoForm input, #personalInfoForm select').prop('readonly', false);
            $('#personalInfoForm select').prop('disabled', false);
            $('#uploadImageBtn').show();
            $('#personalInfoButtons').removeClass('d-none');
        }

        function cancelPersonalEdit() {
            $('#personalInfoForm input, #personalInfoForm select').prop('readonly', true);
            $('#personalInfoForm select').prop('disabled', true);
            $('#uploadImageBtn').hide();
            $('#personalInfoButtons').addClass('d-none');
            $('#personalInfoForm')[0].reset();
        }

        function updatePersonalInfo() {
            const formData = new FormData($('#personalInfoForm')[0]);

            $.ajax({
                url: '{{ route('profile.update') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        toastr.success('Profile updated successfully');
                        cancelPersonalEdit();
                        // Reload page to show updated info
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        toastr.error(response.message || 'Error updating profile');
                    }
                }
            });
        }

        @if (auth()->user()->type === 'buyer')
            function editBusinessInfo() {
                $('#businessInfoForm input, #businessInfoForm select').prop('readonly', false);
                $('#businessInfoForm select').prop('disabled', false);
                $('#businessInfoButtons').removeClass('d-none');
            }

            function cancelBusinessEdit() {
                $('#businessInfoForm input, #businessInfoForm select').prop('readonly', true);
                $('#businessInfoForm select').prop('disabled', true);
                $('#businessInfoButtons').addClass('d-none');
            }

            function updateBusinessInfo() {
                $.ajax({
                    url: '{{ route('buyer.profile.update') }}',
                    method: 'PUT',
                    data: $('#businessInfoForm').serialize(),
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Business information updated successfully');
                            cancelBusinessEdit();
                        } else {
                            toastr.error(response.message || 'Error updating business information');
                        }
                    }
                });
            }
        @endif

        @if (auth()->user()->type === 'vendor')
            function editVendorInfo() {
                $('#vendorInfoForm input, #vendorInfoForm select').prop('readonly', false);
                $('#vendorInfoForm select').prop('disabled', false);
                $('#vendorInfoButtons').removeClass('d-none');
            }

            function cancelVendorEdit() {
                $('#vendorInfoForm input, #vendorInfoForm select').prop('readonly', true);
                $('#vendorInfoForm select').prop('disabled', true);
                $('#vendorInfoButtons').addClass('d-none');
            }

            function updateVendorInfo() {
                $.ajax({
                    url: '{{ route('vendor.profile.update') }}',
                    method: 'PUT',
                    data: $('#vendorInfoForm').serialize(),
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Vendor information updated successfully');
                            cancelVendorEdit();
                        } else {
                            toastr.error(response.message || 'Error updating vendor information');
                        }
                    }
                });
            }
        @endif

        function changePassword() {
            $.ajax({
                url: '{{ route('profile.change-password') }}',
                method: 'POST',
                data: $('#changePasswordForm').serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#changePasswordModal').modal('hide');
                        toastr.success('Password changed successfully');
                        $('#changePasswordForm')[0].reset();
                    } else {
                        toastr.error(response.message || 'Error changing password');
                    }
                }
            });
        }

        function addAddress() {
            $.ajax({
                url: '{{ route('profile.addresses.store') }}',
                method: 'POST',
                data: $('#addAddressForm').serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#addAddressModal').modal('hide');
                        toastr.success('Address added successfully');
                        loadAddresses();
                        $('#addAddressForm')[0].reset();
                    } else {
                        toastr.error(response.message || 'Error adding address');
                    }
                }
            });
        }

        function editAddress(id) {
            $.ajax({
                url: `/profile/addresses/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const address = response.data;

                        $('#editAddressId').val(address.id);
                        $('#editAddressForm [name="address_type"]').val(address.address_type);
                        $('#editAddressForm [name="address_label"]').val(address.address_label);
                        $('#editAddressForm [name="address_line1"]').val(address.address_line1);
                        $('#editAddressForm [name="address_line2"]').val(address.address_line2);
                        $('#editAddressForm [name="city"]').val(address.city);
                        $('#editAddressForm [name="state"]').val(address.state);
                        $('#editAddressForm [name="pincode"]').val(address.pincode);
                        $('#editAddressForm [name="contact_person"]').val(address.contact_person);
                        $('#editAddressForm [name="contact_phone"]').val(address.contact_phone);

                        @if (auth()->user()->type === 'buyer')
                            $('#editAddressForm [name="is_default_shipping"]').prop('checked', address
                                .is_default_shipping);
                        @else
                            $('#editAddressForm [name="is_primary"]').prop('checked', address.is_primary);
                        @endif

                        $('#editAddressModal').modal('show');
                    }
                }
            });
        }

        function deleteAddress(id) {
            if (confirm('Are you sure you want to delete this address?')) {
                $.ajax({
                    url: `/profile/addresses/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Address deleted successfully');
                            loadAddresses();
                        } else {
                            toastr.error(response.message || 'Error deleting address');
                        }
                    }
                });
            }
        }

        function showCreditInfo() {
            alert('Credit Information:\n' +
                'Credit Limit: ₹' + ($('#buyerCreditLimit').text().replace('₹', '')) + '\n' +
                'Credit Used: ₹' + ($('#buyerCreditUsed').text().replace('₹', '')) + '\n' +
                'Available Credit: ₹' + ($('#buyerCreditLimit').text().replace('₹', '') - $('#buyerCreditUsed').text()
                    .replace('₹', '')));
        }
    </script>

    <style>
        .avatar-placeholder {
            font-weight: bold;
        }

        .profile-avatar img {
            border: 3px solid #1a73e8;
        }
    </style>
@endsection
