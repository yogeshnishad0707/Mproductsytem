@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">User Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus me-2"></i>Add User
            </button>
        </div>

        <!-- Filter Card -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <form id="filterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">User Type</label>
                            <select class="form-select" name="type" id="filterType">
                                <option value="">All Types</option>
                                <option value="admin">Admin</option>
                                <option value="buyer">Buyer</option>
                                <option value="vendor">Vendor</option>
                                <option value="operations">Operations</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="filterStatus">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Verified</label>
                            <select class="form-select" name="verified" id="filterVerified">
                                <option value="">All</option>
                                <option value="1">Verified</option>
                                <option value="0">Not Verified</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Users List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table" id="usersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Verified</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Users will be loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addUserForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">User Type *</label>
                                <select class="form-select" name="type" required>
                                    <option value="">Select Type</option>
                                    <option value="admin">Admin</option>
                                    <option value="buyer">Buyer</option>
                                    <option value="vendor">Vendor</option>
                                    <option value="operations">Operations</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password *</label>
                                <input type="password" class="form-control" name="password" required minlength="8">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password *</label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="is_active">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Verified</label>
                                <select class="form-select" name="email_verified">
                                    <option value="1">Verified</option>
                                    <option value="0">Not Verified</option>
                                </select>
                            </div>
                        </div>
                        <!-- Additional fields based on user type -->
                        <div id="additionalUserFields">
                            <!-- Will be populated via JavaScript -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editUserForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="editUserId">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="name" id="editName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" id="editEmail" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" name="phone" id="editPhone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">User Type *</label>
                                <select class="form-select" name="type" id="editType" required>
                                    <option value="admin">Admin</option>
                                    <option value="buyer">Buyer</option>
                                    <option value="vendor">Vendor</option>
                                    <option value="operations">Operations</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="is_active" id="editStatus">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Verified</label>
                                <select class="form-select" name="email_verified" id="editEmailVerified">
                                    <option value="1">Verified</option>
                                    <option value="0">Not Verified</option>
                                </select>
                            </div>
                        </div>
                        <!-- Additional fields based on user type -->
                        <div id="editAdditionalUserFields">
                            <!-- Will be populated via JavaScript -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View User Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">User Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <div class="avatar-circle mb-3">
                                <i class="fas fa-user fa-4x text-primary"></i>
                            </div>
                            <h5 id="viewName"></h5>
                            <span class="badge bg-primary" id="viewType"></span>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Email:</th>
                                    <td id="viewEmail"></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td id="viewPhone"></td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td><span class="badge" id="viewStatus"></span></td>
                                </tr>
                                <tr>
                                    <th>Verified:</th>
                                    <td><span class="badge" id="viewVerified"></span></td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td id="viewCreated"></td>
                                </tr>
                                <tr>
                                    <th>Last Login:</th>
                                    <td id="viewLastLogin"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="additional-details" id="viewAdditionalDetails">
                        <!-- Additional details will be shown here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadUsers();

            // Filter form submission
            $('#filterForm').submit(function(e) {
                e.preventDefault();
                loadUsers();
            });

            // User type change event
            $('select[name="type"]').change(function() {
                loadAdditionalFields($(this).val(), '#additionalUserFields');
            });

            $('#editType').change(function() {
                loadAdditionalFields($(this).val(), '#editAdditionalUserFields', $('#editUserId').val());
            });

            // Add user form
            $('#addUserForm').submit(function(e) {
                e.preventDefault();
                addUser();
            });

            // Edit user form
            $('#editUserForm').submit(function(e) {
                e.preventDefault();
                updateUser();
            });
        });

        function loadUsers() {
            const filters = {
                type: $('#filterType').val(),
                status: $('#filterStatus').val(),
                verified: $('#filterVerified').val()
            };

            $.ajax({
                url: '{{ route('users.index') }}',
                method: 'GET',
                data: filters,
                success: function(response) {
                    if (response.success) {
                        const users = response.data;
                        let html = '';

                        users.forEach(user => {
                            html += `
                            <tr>
                                <td>${user.id}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">${user.name}</h6>
                                            ${user.business_name ? `<small class="text-muted">${user.business_name}</small>` : ''}
                                        </div>
                                    </div>
                                </td>
                                <td>${user.email}</td>
                                <td>${user.phone}</td>
                                <td>
                                    <span class="badge bg-${getUserTypeBadge(user.type)}">
                                        ${user.type}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-${user.is_active ? 'success' : 'danger'}">
                                        ${user.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-${user.is_verified ? 'success' : 'warning'}">
                                        ${user.is_verified ? 'Verified' : 'Not Verified'}
                                    </span>
                                </td>
                                <td>${user.created_at}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" onclick="viewUser(${user.id})" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-info" onclick="editUser(${user.id})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="deleteUser(${user.id})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });

                        $('#usersTable tbody').html(html);
                    }
                }
            });
        }

        function getUserTypeBadge(type) {
            const badgeMap = {
                'admin': 'danger',
                'buyer': 'primary',
                'vendor': 'success',
                'operations': 'info',
                'super_admin': 'dark'
            };
            return badgeMap[type] || 'secondary';
        }

        function loadAdditionalFields(type, container, userId = null) {
            let html = '';

            if (type === 'buyer') {
                html = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Business Name</label>
                        <input type="text" class="form-control" name="business_name" value="${userId ? (userDetails.business_name || '') : ''}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Business Type</label>
                        <select class="form-select" name="business_type">
                            <option value="">Select Type</option>
                            <option value="hospital">Hospital</option>
                            <option value="clinic">Clinic</option>
                            <option value="medical_store">Medical Store</option>
                            <option value="pharmacy_chain">Pharmacy Chain</option>
                            <option value="individual_pharmacy">Individual Pharmacy</option>
                            <option value="diagnostic_center">Diagnostic Center</option>
                        </select>
                    </div>
                </div>
            `;
            } else if (type === 'vendor') {
                html = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Business Name</label>
                        <input type="text" class="form-control" name="business_name" value="${userId ? (userDetails.business_name || '') : ''}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Business Type</label>
                        <select class="form-select" name="business_type">
                            <option value="">Select Type</option>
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
                        <label class="form-label">GST Number</label>
                        <input type="text" class="form-control" name="gst_number" value="${userId ? (userDetails.gst_number || '') : ''}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Drug License</label>
                        <input type="text" class="form-control" name="drug_license_number" value="${userId ? (userDetails.drug_license_number || '') : ''}">
                    </div>
                </div>
            `;
            }

            $(container).html(html);
        }

        function addUser() {
            $.ajax({
                url: '{{ route('users.store') }}',
                method: 'POST',
                data: $('#addUserForm').serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#addUserModal').modal('hide');
                        toastr.success('User added successfully');
                        loadUsers();
                        $('#addUserForm')[0].reset();
                    } else {
                        toastr.error(response.message || 'Error adding user');
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        toastr.error(errors[field][0]);
                    }
                }
            });
        }

        function viewUser(id) {
            $.ajax({
                url: `/users/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const user = response.data;

                        $('#viewName').text(user.name);
                        $('#viewEmail').text(user.email);
                        $('#viewPhone').text(user.phone);
                        $('#viewType').text(user.type).removeClass().addClass(
                            `badge bg-${getUserTypeBadge(user.type)}`);
                        $('#viewStatus').text(user.is_active ? 'Active' : 'Inactive')
                            .removeClass().addClass(`badge bg-${user.is_active ? 'success' : 'danger'}`);
                        $('#viewVerified').text(user.is_verified ? 'Verified' : 'Not Verified')
                            .removeClass().addClass(`badge bg-${user.is_verified ? 'success' : 'warning'}`);
                        $('#viewCreated').text(user.created_at);
                        $('#viewLastLogin').text(user.last_login_at || 'Never');

                        // Additional details
                        let additionalHtml = '';
                        if (user.business_name) {
                            additionalHtml += `
                            <h6 class="mt-4">Business Details</h6>
                            <table class="table table-sm">
                                <tr>
                                    <th>Business Name:</th>
                                    <td>${user.business_name}</td>
                                </tr>
                                <tr>
                                    <th>Business Type:</th>
                                    <td>${user.business_type || 'N/A'}</td>
                                </tr>
                                ${user.gst_number ? `<tr><th>GST Number:</th><td>${user.gst_number}</td></tr>` : ''}
                                ${user.license_number ? `<tr><th>License:</th><td>${user.license_number}</td></tr>` : ''}
                            </table>
                        `;
                        }

                        $('#viewAdditionalDetails').html(additionalHtml);
                        $('#viewUserModal').modal('show');
                    }
                }
            });
        }

        function editUser(id) {
            $.ajax({
                url: `/users/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const user = response.data;
                        window.userDetails = user; // Store for additional fields

                        $('#editUserId').val(user.id);
                        $('#editName').val(user.name);
                        $('#editEmail').val(user.email);
                        $('#editPhone').val(user.phone);
                        $('#editType').val(user.type);
                        $('#editStatus').val(user.is_active ? '1' : '0');
                        $('#editEmailVerified').val(user.email_verified_at ? '1' : '0');

                        // Load additional fields
                        loadAdditionalFields(user.type, '#editAdditionalUserFields', user.id);

                        $('#editUserModal').modal('show');
                    }
                }
            });
        }

        function updateUser() {
            const userId = $('#editUserId').val();

            $.ajax({
                url: `/users/${userId}`,
                method: 'PUT',
                data: $('#editUserForm').serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#editUserModal').modal('hide');
                        toastr.success('User updated successfully');
                        loadUsers();
                    } else {
                        toastr.error(response.message || 'Error updating user');
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        toastr.error(errors[field][0]);
                    }
                }
            });
        }

        function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                $.ajax({
                    url: `/users/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('User deleted successfully');
                            loadUsers();
                        } else {
                            toastr.error(response.message || 'Error deleting user');
                        }
                    }
                });
            }
        }
    </script>

    <style>
        .avatar-circle {
            width: 50px;
            height: 50px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
    </style>
@endsection
