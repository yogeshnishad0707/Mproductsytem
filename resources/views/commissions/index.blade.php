@extends('layouts.app')

@section('title', 'Commission Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Commission Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCommissionModal">
                <i class="fas fa-plus me-2"></i>Add Commission
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Commission</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalCommission">₹0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Active Rules</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="activeRules">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-percentage fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Avg Commission Rate</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="avgRate">0%</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending Payout</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="pendingPayout">₹0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <form id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Commission Type</label>
                            <select class="form-select" name="commission_type" id="typeFilter">
                                <option value="">All Types</option>
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Applicable To</label>
                            <select class="form-select" name="applicable_to" id="applicableFilter">
                                <option value="">All</option>
                                <option value="all">All Vendors</option>
                                <option value="vendor">Specific Vendor</option>
                                <option value="category">Category</option>
                                <option value="product">Product</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="is_active" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-2"></i>Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic filters based on applicable_to -->
                    <div id="dynamicFilters" style="display: none;">
                        <!-- Will be populated based on selection -->
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabs for Commission Types -->
        <ul class="nav nav-tabs mb-4" id="commissionTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings"
                    type="button">Commission Settings</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions"
                    type="button">Transactions</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports"
                    type="button">Reports</button>
            </li>
        </ul>

        <div class="tab-content" id="commissionTabContent">
            <!-- Settings Tab -->
            <div class="tab-pane fade show active" id="settings" role="tabpanel">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Commission Settings</h6>
                        <div>
                            <button class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal"
                                data-bs-target="#bulkUploadModal">
                                <i class="fas fa-upload me-2"></i>Bulk Upload
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" onclick="loadCommissionSettings()">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover data-table" id="commissionTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Rule Name</th>
                                        <th>Type</th>
                                        <th>Rate/Value</th>
                                        <th>Applicable To</th>
                                        <th>Min Order</th>
                                        <th>Effective Dates</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Commission settings will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transactions Tab -->
            <div class="tab-pane fade" id="transactions" role="tabpanel">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Commission Transactions</h6>
                        <div class="d-flex">
                            <input type="date" class="form-control form-control-sm me-2" id="transDateFrom"
                                style="width: 150px;">
                            <input type="date" class="form-control form-control-sm me-2" id="transDateTo"
                                style="width: 150px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="loadTransactions()">
                                <i class="fas fa-filter"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="transactionsTable">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Order</th>
                                        <th>Vendor</th>
                                        <th>Commission Type</th>
                                        <th>Order Amount</th>
                                        <th>Commission</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Transactions will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reports Tab -->
            <div class="tab-pane fade" id="reports" role="tabpanel">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Commission Summary</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="commissionChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card shadow">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Vendor-wise Commission</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm" id="vendorCommissionTable">
                                        <thead>
                                            <tr>
                                                <th>Vendor</th>
                                                <th>Orders</th>
                                                <th>Order Value</th>
                                                <th>Commission</th>
                                                <th>Avg Rate</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Vendor commission data will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Commission Modal -->
    <div class="modal fade" id="addCommissionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Commission Setting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addCommissionForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Commission Type *</label>
                                <select class="form-select" name="commission_type" required>
                                    <option value="">Select Type</option>
                                    <option value="percentage">Percentage</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" id="valueLabel">Commission Value *</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="commission_value" step="0.01"
                                        min="0" required>
                                    <span class="input-group-text" id="valueSuffix">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Minimum Order Value</label>
                                <input type="number" class="form-control" name="min_order_value" step="0.01"
                                    min="0" placeholder="Optional">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Applicable To *</label>
                                <select class="form-select" name="applicable_to" id="applicableTo" required>
                                    <option value="">Select Applicability</option>
                                    <option value="all">All Vendors</option>
                                    <option value="vendor">Specific Vendor</option>
                                    <option value="category">Category</option>
                                    <option value="product">Product</option>
                                </select>
                            </div>
                        </div>

                        <!-- Dynamic fields based on applicability -->
                        <div id="applicableFields">
                            <!-- Will be populated based on selection -->
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Effective From *</label>
                                <input type="date" class="form-control" name="effective_from" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Effective To</label>
                                <input type="date" class="form-control" name="effective_to">
                                <small class="text-muted">Leave empty for indefinite</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Commission</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Commission Modal -->
    <div class="modal fade" id="editCommissionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Commission Setting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editCommissionForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="editCommissionId">
                    <div class="modal-body">
                        <!-- Similar to add form but with edit values -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Commission</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Upload Modal -->
    <div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Upload Commission Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="bulkUploadForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Upload CSV File</label>
                            <input type="file" class="form-control" name="csv_file" accept=".csv" required>
                            <small class="text-muted">
                                Download
                                <a href="{{ route('commissions.template') }}" class="text-decoration-none">template</a>
                                for reference
                            </small>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>CSV Format</h6>
                            <p class="mb-0 small">
                                Required columns: commission_type, commission_value, applicable_to, effective_from<br>
                                Optional columns: min_order_value, vendor_id, category_id, product_master_id, effective_to,
                                is_active
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Commission Modal -->
    <div class="modal fade" id="viewCommissionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Commission Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Commission details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            loadCommissionSettings();
            loadCommissionStats();

            // Commission type change
            $('select[name="commission_type"]').change(function() {
                const type = $(this).val();
                const suffix = type === 'percentage' ? '%' : '₹';
                $('#valueSuffix').text(suffix);
                $('#valueLabel').text(type === 'percentage' ? 'Percentage *' : 'Amount *');
            });

            // Applicable to change
            $('#applicableTo').change(function() {
                loadApplicableFields($(this).val());
            });

            // Filter form submission
            $('#filterForm').submit(function(e) {
                e.preventDefault();
                loadCommissionSettings();
            });

            // Add commission form
            $('#addCommissionForm').submit(function(e) {
                e.preventDefault();
                addCommission();
            });

            // Bulk upload form
            $('#bulkUploadForm').submit(function(e) {
                e.preventDefault();
                bulkUpload();
            });
        });

        function loadCommissionSettings() {
            const filters = {
                commission_type: $('#typeFilter').val(),
                applicable_to: $('#applicableFilter').val(),
                is_active: $('#statusFilter').val()
            };

            $.ajax({
                url: '{{ route('commissions.index') }}',
                method: 'GET',
                data: filters,
                success: function(response) {
                    if (response.success) {
                        const settings = response.data;
                        let html = '';

                        settings.forEach(setting => {
                            let applicableText = '';
                            if (setting.applicable_to === 'vendor' && setting.vendor) {
                                applicableText = setting.vendor.business_name;
                            } else if (setting.applicable_to === 'category' && setting.category) {
                                applicableText = setting.category.name;
                            } else if (setting.applicable_to === 'product' && setting.product) {
                                applicableText = setting.product.name;
                            } else {
                                applicableText = 'All Vendors';
                            }

                            html += `
                            <tr>
                                <td>${setting.id}</td>
                                <td>
                                    <strong>${setting.commission_type === 'percentage' ? 'Percentage' : 'Fixed'} Commission</strong>
                                    <br>
                                    <small class="text-muted">${setting.applicable_to} - ${applicableText}</small>
                                </td>
                                <td>
                                    <span class="badge bg-${setting.commission_type === 'percentage' ? 'info' : 'primary'}">
                                        ${setting.commission_type}
                                    </span>
                                </td>
                                <td>
                                    <strong>
                                        ${setting.commission_type === 'percentage' ? 
                                            `${setting.commission_value}%` : 
                                            `₹${setting.commission_value}`
                                        }
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">${setting.applicable_to}</span>
                                    <br>
                                    <small>${applicableText}</small>
                                </td>
                                <td>
                                    ${setting.min_order_value ? `₹${setting.min_order_value}` : 'No Min'}
                                </td>
                                <td>
                                    <div>From: ${setting.effective_from}</div>
                                    <div>${setting.effective_to ? `To: ${setting.effective_to}` : 'No End Date'}</div>
                                </td>
                                <td>
                                    <span class="badge bg-${setting.is_active ? 'success' : 'danger'}">
                                        ${setting.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" onclick="viewCommission(${setting.id})" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-info" onclick="editCommission(${setting.id})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="deleteCommission(${setting.id})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="toggleStatus(${setting.id}, ${setting.is_active})" 
                                                title="${setting.is_active ? 'Deactivate' : 'Activate'}">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });

                        $('#commissionTable tbody').html(html);
                    }
                }
            });
        }

        function loadCommissionStats() {
            $.ajax({
                url: '{{ route('commissions.stats') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const stats = response.data.stats;

                        $('#totalCommission').text('₹' + (stats.total_commission || 0));
                        $('#activeRules').text(stats.active_rules || 0);
                        $('#avgRate').text((stats.average_commission_rate || 0) + '%');
                        $('#pendingPayout').text('₹' + (stats.pending_payout || 0));
                    }
                }
            });
        }

        function loadApplicableFields(type) {
            let html = '';

            switch (type) {
                case 'vendor':
                    html = `
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Vendor *</label>
                            <select class="form-select" name="vendor_id" required>
                                <option value="">Select Vendor</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->business_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                `;
                    break;

                case 'category':
                    html = `
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Category *</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                `;
                    break;

                case 'product':
                    html = `
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Product *</label>
                            <select class="form-select select2" name="product_master_id" required>
                                <option value="">Select Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->brand_name || 'No Brand' }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                `;
                    break;
            }

            $('#applicableFields').html(html);

            // Initialize Select2 for products
            if (type === 'product') {
                $('.select2').select2();
            }
        }

        function addCommission() {
            $.ajax({
                url: '{{ route('commissions.store') }}',
                method: 'POST',
                data: $('#addCommissionForm').serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#addCommissionModal').modal('hide');
                        toastr.success('Commission setting added successfully');
                        loadCommissionSettings();
                        loadCommissionStats();
                        $('#addCommissionForm')[0].reset();
                    } else {
                        toastr.error(response.message || 'Error adding commission');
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

        function viewCommission(id) {
            $.ajax({
                url: `/commissions/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const setting = response.data;
                        let html = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Commission Details</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <th width="40%">Type:</th>
                                        <td>
                                            <span class="badge bg-${setting.commission_type === 'percentage' ? 'info' : 'primary'}">
                                                ${setting.commission_type}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Value:</th>
                                        <td>
                                            <strong>
                                                ${setting.commission_type === 'percentage' ? 
                                                    `${setting.commission_value}%` : 
                                                    `₹${setting.commission_value}`
                                                }
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Applicable To:</th>
                                        <td>
                                            <span class="badge bg-secondary">${setting.applicable_to}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Min Order:</th>
                                        <td>${setting.min_order_value ? `₹${setting.min_order_value}` : 'No Minimum'}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Applicability</h6>
                                <table class="table table-sm">
                    `;

                        if (setting.applicable_to === 'vendor' && setting.vendor) {
                            html += `
                            <tr>
                                <th>Vendor:</th>
                                <td>${setting.vendor.business_name}</td>
                            </tr>
                            <tr>
                                <th>Contact:</th>
                                <td>${setting.vendor.user?.name || 'N/A'}</td>
                            </tr>
                        `;
                        } else if (setting.applicable_to === 'category' && setting.category) {
                            html += `
                            <tr>
                                <th>Category:</th>
                                <td>${setting.category.name}</td>
                            </tr>
                            <tr>
                                <th>Code:</th>
                                <td>${setting.category.code}</td>
                            </tr>
                        `;
                        } else if (setting.applicable_to === 'product' && setting.product) {
                            html += `
                            <tr>
                                <th>Product:</th>
                                <td>${setting.product.name}</td>
                            </tr>
                            <tr>
                                <th>Brand:</th>
                                <td>${setting.product.brand_name || 'N/A'}</td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td>${setting.product.category?.name || 'N/A'}</td>
                            </tr>
                        `;
                        }

                        html += `
                                </table>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h6>Effective Period</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <th>From:</th>
                                        <td>${setting.effective_from}</td>
                                    </tr>
                                    <tr>
                                        <th>To:</th>
                                        <td>${setting.effective_to || 'No End Date'}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Status</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <th>Active:</th>
                                        <td>
                                            <span class="badge bg-${setting.is_active ? 'success' : 'danger'}">
                                                ${setting.is_active ? 'Yes' : 'No'}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Created:</th>
                                        <td>${setting.created_at}</td>
                                    </tr>
                                    <tr>
                                        <th>Updated:</th>
                                        <td>${setting.updated_at}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    `;

                        $('#viewCommissionModal .modal-body').html(html);
                        $('#viewCommissionModal').modal('show');
                    }
                }
            });
        }

        function toggleStatus(id, currentStatus) {
            const action = currentStatus ? 'deactivate' : 'activate';

            if (confirm(`Are you sure you want to ${action} this commission setting?`)) {
                $.ajax({
                    url: `/commissions/${id}/${action}`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(`Commission setting ${action}d successfully`);
                            loadCommissionSettings();
                            loadCommissionStats();
                        } else {
                            toastr.error(response.message || `Error ${action}ing commission`);
                        }
                    }
                });
            }
        }

        function bulkUpload() {
            const formData = new FormData($('#bulkUploadForm')[0]);

            $.ajax({
                url: '{{ route('commissions.bulk-upload') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#bulkUploadModal').modal('hide');
                        toastr.success(
                            `Bulk upload completed: ${response.created_count} created, ${response.skipped_count} skipped`
                            );
                        loadCommissionSettings();
                        $('#bulkUploadForm')[0].reset();
                    } else {
                        toastr.error(response.message || 'Error uploading file');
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

        // Initialize chart for reports tab
        function initializeCommissionChart() {
            const ctx = document.getElementById('commissionChart').getContext('2d');

            $.ajax({
                url: '{{ route('commissions.chart-data') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const chart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: response.labels,
                                datasets: [{
                                    data: response.data,
                                    backgroundColor: [
                                        '#1a73e8',
                                        '#34a853',
                                        '#fbbc05',
                                        '#ea4335',
                                        '#9334e6'
                                    ]
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'bottom'
                                    }
                                }
                            }
                        });
                    }
                }
            });
        }

        // Load transactions
        function loadTransactions() {
            const fromDate = $('#transDateFrom').val();
            const toDate = $('#transDateTo').val();

            $.ajax({
                url: '{{ route('commissions.transactions') }}',
                method: 'GET',
                data: {
                    from_date: fromDate,
                    to_date: toDate
                },
                success: function(response) {
                    if (response.success) {
                        const transactions = response.data;
                        let html = '';

                        transactions.forEach(transaction => {
                            html += `
                            <tr>
                                <td>${transaction.id}</td>
                                <td>
                                    <div>${transaction.order?.order_number || 'N/A'}</div>
                                    <small class="text-muted">${transaction.order?.buyer?.business_name || ''}</small>
                                </td>
                                <td>
                                    <div>${transaction.vendor?.business_name || 'N/A'}</div>
                                    <small class="text-muted">${transaction.vendor?.user?.name || ''}</small>
                                </td>
                                <td>
                                    <span class="badge bg-${transaction.commission_setting?.commission_type === 'percentage' ? 'info' : 'primary'}">
                                        ${transaction.commission_setting?.commission_type || 'N/A'}
                                    </span>
                                </td>
                                <td>₹${transaction.order_amount || 0}</td>
                                <td>
                                    <strong>₹${transaction.commission_amount || 0}</strong>
                                    <br>
                                    <small class="text-muted">
                                        ${transaction.commission_setting?.commission_type === 'percentage' ? 
                                            `${transaction.commission_setting?.commission_value || 0}%` : 
                                            'Fixed'}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-${getCommissionStatusBadge(transaction.commission_status)}">
                                        ${transaction.commission_status}
                                    </span>
                                </td>
                                <td>${transaction.created_at}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewTransaction(${transaction.id})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        });

                        $('#transactionsTable tbody').html(html);
                    }
                }
            });
        }

        function getCommissionStatusBadge(status) {
            const badgeMap = {
                'pending': 'warning',
                'calculated': 'info',
                'approved': 'primary',
                'paid': 'success',
                'cancelled': 'danger'
            };
            return badgeMap[status.toLowerCase()] || 'secondary';
        }

        // Load vendor commission data
        function loadVendorCommission() {
            $.ajax({
                url: '{{ route('commissions.vendor-wise') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const vendors = response.data;
                        let html = '';

                        vendors.forEach(vendor => {
                            html += `
                            <tr>
                                <td>
                                    <div>${vendor.vendor_name}</div>
                                    <small class="text-muted">${vendor.orders || 0} orders</small>
                                </td>
                                <td>${vendor.orders || 0}</td>
                                <td>₹${vendor.order_value || 0}</td>
                                <td>
                                    <strong>₹${vendor.commission || 0}</strong>
                                </td>
                                <td>${vendor.avg_rate || 0}%</td>
                                <td>
                                    <span class="badge bg-${vendor.status === 'paid' ? 'success' : 'warning'}">
                                        ${vendor.status || 'pending'}
                                    </span>
                                </td>
                            </tr>
                        `;
                        });

                        $('#vendorCommissionTable tbody').html(html);
                    }
                }
            });
        }

        // Switch to reports tab and load data
        $('#reports-tab').click(function() {
            initializeCommissionChart();
            loadVendorCommission();
        });
    </script>
@endsection
