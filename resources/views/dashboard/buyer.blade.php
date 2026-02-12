@extends('layouts.app')

@section('title', 'Buyer Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Buyer Dashboard</h1>
            <div class="d-flex">
                <span class="me-3 text-muted">
                    <i class="fas fa-hospital-user me-1"></i> {{ $buyer->business_name }}
                </span>
                <select class="form-select form-select-sm me-2" style="width: 150px;" id="timeRangeSelect"
                    onchange="changeTimeRange(this.value)">
                    <option value="day" {{ $timeRange == 'day' ? 'selected' : '' }}>Today</option>
                    <option value="week" {{ $timeRange == 'week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ $timeRange == 'month' ? 'selected' : '' }}>This Month</option>
                    <option value="year" {{ $timeRange == 'year' ? 'selected' : '' }}>This Year</option>
                </select>
                <button class="btn btn-sm btn-outline-primary" onclick="refreshDashboard()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <!-- Total Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 stat-card border-primary">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-shopping-cart"></i>
                                    </span>
                                    <span>{{ $stats['completed_orders'] }} completed</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Spent -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 stat-card border-success">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Spent</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    ₹{{ number_format($stats['total_spent'], 2) }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-rupee-sign"></i>
                                    </span>
                                    <span>₹{{ number_format($stats['average_order_value'], 2) }} avg/order</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-rupee-sign fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Credit Available -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 stat-card border-info">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Credit Available</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    ₹{{ number_format($stats['credit_available'], 2) }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-info mr-2">
                                        <i class="fas fa-credit-card"></i>
                                    </span>
                                    <span>Limit: ₹{{ number_format($stats['credit_limit'], 2) }}</span>
                                </div>
                                <div class="progress mt-2" style="height: 8px;">
                                    @php
                                        $creditPercentage =
                                            $stats['credit_limit'] > 0
                                                ? ($stats['credit_used'] / $stats['credit_limit']) * 100
                                                : 0;
                                    @endphp
                                    <div class="progress-bar bg-{{ $creditPercentage > 80 ? 'danger' : ($creditPercentage > 50 ? 'warning' : 'success') }}"
                                        style="width: {{ $creditPercentage }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-credit-card fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2 stat-card border-warning">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-warning mr-2">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <span>{{ $stats['recent_orders_week'] }} orders this week</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row Stats -->
        <div class="row">
            <!-- Unpaid Invoices -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Unpaid Invoices</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['unpaid_invoices'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-danger mr-2">
                                        <i class="fas fa-file-invoice"></i>
                                    </span>
                                    <span>Requires payment</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-invoice fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Credit Used -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Credit Used</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    ₹{{ number_format($stats['credit_used'], 2) }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-secondary mr-2">
                                        <i class="fas fa-percentage"></i>
                                    </span>
                                    <span>{{ round(($stats['credit_used'] / $stats['credit_limit']) * 100, 2) }}% of
                                        limit</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-percentage fa-2x text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Orders -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Completed Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <span>{{ round(($stats['completed_orders'] / max($stats['total_orders'], 1)) * 100, 2) }}%
                                        success rate</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Purchase History -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Purchase History</h6>
                        <div class="dropdown no-arrow">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Filter:</div>
                                <a class="dropdown-item" href="#" onclick="changeTimeRange('day')">Today</a>
                                <a class="dropdown-item" href="#" onclick="changeTimeRange('week')">This Week</a>
                                <a class="dropdown-item" href="#" onclick="changeTimeRange('month')">This Month</a>
                                <a class="dropdown-item" href="#" onclick="changeTimeRange('year')">This Year</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-area">
                            <canvas id="purchaseChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Categories -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Top Categories</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4">
                            <canvas id="categoriesChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            @foreach ($topCategories as $category)
                                <span class="mr-2">
                                    <i class="fas fa-circle" style="color: {{ getCategoryColor($loop->index) }}"></i>
                                    {{ $category->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Favorite Vendors -->
        <div class="row">
            <!-- Recent Orders -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Vendor</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentOrders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="text-decoration-none">
                                                    {{ $order->order_number }}
                                                </a>
                                            </td>
                                            <td>{{ $order->vendor->business_name ?? 'N/A' }}</td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td>₹{{ number_format($order->final_amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ getStatusBadge($order->order_status) }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Favorite Vendors -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Favorite Vendors</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($favoriteVendors as $vendor)
                            <div class="vendor-card mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $vendor->business_name }}</h6>
                                        <div class="rating-stars mb-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="fas fa-star {{ $i <= round($vendor->vendor_rating) ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <small class="text-muted ms-2">{{ $vendor->vendor_rating }}</small>
                                        </div>
                                        <small class="text-muted">{{ $vendor->order_count }} orders •
                                            ₹{{ number_format($vendor->total_spent, 2) }} spent</small>
                                    </div>
                                    <a href="{{ route('vendors.show', $vendor->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-store"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        @if ($favoriteVendors->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-store fa-2x text-muted mb-3"></i>
                                <p class="text-muted">No favorite vendors yet</p>
                                <a href="{{ route('vendors.index') }}" class="btn btn-sm btn-primary">
                                    Browse Vendors
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Invoices -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Invoices</h6>
                        <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Vendor</th>
                                        <th>Date</th>
                                        <th>Due Date</th>
                                        <th>Amount</th>
                                        <th>Paid</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentInvoices as $invoice)
                                        <tr>
                                            <td>{{ $invoice->invoice_number }}</td>
                                            <td>{{ $invoice->vendor->business_name ?? 'N/A' }}</td>
                                            <td>{{ $invoice->invoice_date->format('M d, Y') }}</td>
                                            <td>{{ $invoice->due_date->format('M d, Y') }}</td>
                                            <td>₹{{ number_format($invoice->total_amount, 2) }}</td>
                                            <td>₹{{ number_format($invoice->amount_paid, 2) }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ getPaymentStatusBadge($invoice->payment_status) }}">
                                                    {{ ucfirst($invoice->payment_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Purchase Chart
        const purchaseCtx = document.getElementById('purchaseChart').getContext('2d');
        const purchaseChart = new Chart(purchaseCtx, {
            type: 'line',
            data: {
                labels: @json($purchaseHistory['labels']),
                datasets: [{
                    label: 'Spending (₹)',
                    data: @json($purchaseHistory['spending']),
                    borderColor: '#1a73e8',
                    backgroundColor: 'rgba(26, 115, 232, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Orders',
                    data: @json($purchaseHistory['orders']),
                    borderColor: '#34a853',
                    backgroundColor: 'rgba(52, 168, 83, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Spending (₹)'
                        },
                        grid: {
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return '₹' + value;
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Orders'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });

        // Categories Chart
        const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
        const categoriesChart = new Chart(categoriesCtx, {
            type: 'doughnut',
            data: {
                labels: @json($topCategories->pluck('name')),
                datasets: [{
                    data: @json($topCategories->pluck('total_spent')),
                    backgroundColor: [
                        '#1a73e8', '#34a853', '#fbbc05', '#ea4335', '#9334e6',
                        '#00bcd4', '#ff9800', '#9c27b0', '#3f51b5', '#009688'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        function changeTimeRange(range) {
            window.location.href = "{{ route('dashboard.buyer') }}?time_range=" + range;
        }

        function refreshDashboard() {
            window.location.reload();
        }
    </script>

    <style>
        .stat-card {
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .vendor-card {
            transition: all 0.3s;
        }

        .vendor-card:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        .rating-stars {
            font-size: 0.875rem;
        }

        .progress {
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }
    </style>

    @php
        function getStatusBadge($status)
        {
            $statusMap = [
                'draft' => 'secondary',
                'placed' => 'info',
                'confirmed' => 'primary',
                'processing' => 'warning',
                'dispatched' => 'info',
                'delivered' => 'success',
                'cancelled' => 'danger',
                'returned' => 'dark',
            ];
            return $statusMap[strtolower($status)] ?? 'secondary';
        }

        function getPaymentStatusBadge($status)
        {
            $statusMap = [
                'pending' => 'warning',
                'partial' => 'info',
                'paid' => 'success',
                'overdue' => 'danger',
                'cancelled' => 'secondary',
            ];
            return $statusMap[strtolower($status)] ?? 'secondary';
        }

        function getCategoryColor($index)
        {
            $colors = [
                '#1a73e8',
                '#34a853',
                '#fbbc05',
                '#ea4335',
                '#9334e6',
                '#00bcd4',
                '#ff9800',
                '#9c27b0',
                '#3f51b5',
                '#009688',
            ];
            return $colors[$index % count($colors)];
        }
    @endphp
@endsection
