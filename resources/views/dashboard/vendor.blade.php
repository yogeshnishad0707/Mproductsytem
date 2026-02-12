@extends('layouts.app')

@section('title', 'Vendor Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Vendor Dashboard</h1>
            <div class="d-flex">
                <span class="me-3 text-muted">
                    <i class="fas fa-store me-1"></i> {{ $vendor->business_name }}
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
            <!-- Total Sales -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 stat-card border-primary">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Sales</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    ₹{{ number_format($stats['total_sales'], 2) }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-primary mr-2">
                                        <i class="fas fa-rupee-sign"></i>
                                    </span>
                                    <span>₹{{ number_format($stats['average_order_value'], 2) }} avg/order</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-rupee-sign fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 stat-card border-success">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <span>{{ $stats['successful_orders'] }} successful</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rating -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2 stat-card border-warning">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Rating</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['vendor_rating'] }}/5</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <div class="rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star {{ $i <= round($stats['vendor_rating']) ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-star fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Payments -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2 stat-card border-danger">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Pending Payments</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    ₹{{ number_format($stats['pending_payments'], 2) }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-danger mr-2">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <span>Awaiting collection</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row Stats -->
        <div class="row">
            <!-- Products -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Products</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_products'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-info mr-2">
                                        <i class="fas fa-pills"></i>
                                    </span>
                                    <span>{{ $stats['available_products'] }} available</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-pills fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-warning mr-2">
                                        <i class="fas fa-hourglass-half"></i>
                                    </span>
                                    <span>{{ $stats['processing_orders'] }} processing</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Low Stock -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Low Stock</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['low_stock_products'] }}
                                </div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-danger mr-2">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </span>
                                    <span>{{ $stats['out_of_stock_products'] }} out of stock</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Completed Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-check-double"></i>
                                    </span>
                                    <span>{{ round(($stats['completed_orders'] / max($stats['total_orders'], 1)) * 100, 2) }}%
                                        success rate</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-double fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Recent Data -->
        <div class="row">
            <!-- Sales Chart -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Sales Performance</h6>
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
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Status -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4">
                            <canvas id="orderStatusChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            @foreach ($orderStatus as $status)
                                <span class="mr-2">
                                    <i class="fas fa-circle"
                                        style="color: {{ getStatusColor($status->order_status) }}"></i>
                                    {{ ucfirst($status->order_status) }} ({{ $status->count }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products & Buyers -->
        <div class="row">
            <!-- Top Products -->
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
                        <a href="{{ route('vendor.products.index') }}" class="btn btn-sm btn-primary">Manage Products</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-end">Sold</th>
                                        <th class="text-end">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topProducts as $product)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $product->name }}</div>
                                                <div class="text-muted small">{{ $product->brand_name }}</div>
                                            </td>
                                            <td class="text-end">
                                                <span class="badge bg-info">{{ $product->total_quantity }}</span>
                                            </td>
                                            <td class="text-end">
                                                <strong>₹{{ number_format($product->total_sales, 2) }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Buyers -->
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Top Buyers</h6>
                        <a href="{{ route('vendor.orders.index') }}" class="btn btn-sm btn-primary">View All Orders</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <thead>
                                    <tr>
                                        <th>Buyer</th>
                                        <th class="text-end">Orders</th>
                                        <th class="text-end">Spent</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topBuyers as $buyer)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $buyer->business_name }}</div>
                                                <div class="text-muted small">
                                                    {{ ucfirst(str_replace('_', ' ', $buyer->business_type)) }}</div>
                                            </td>
                                            <td class="text-end">
                                                <span class="badge bg-primary">{{ $buyer->order_count }}</span>
                                            </td>
                                            <td class="text-end">
                                                <strong>₹{{ number_format($buyer->total_sales, 2) }}</strong>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-secondary">{{ ucfirst($buyer->business_type) }}</span>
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

        <!-- Recent Orders & Low Stock -->
        <div class="row">
            <!-- Recent Orders -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
                        <a href="{{ route('vendor.orders.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Buyer</th>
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
                                                <a href="{{ route('vendor.orders.show', $order->id) }}"
                                                    class="text-decoration-none">
                                                    {{ $order->order_number }}
                                                </a>
                                            </td>
                                            <td>{{ $order->buyer->business_name ?? 'N/A' }}</td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td>₹{{ number_format($order->final_amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ getStatusBadge($order->order_status) }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('vendor.orders.show', $order->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if (in_array($order->order_status, ['placed', 'confirmed']))
                                                    <a href="{{ route('vendor.orders.edit', $order->id) }}"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Low Stock Products -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Low Stock Alert</h6>
                        <span class="badge bg-danger">{{ $lowStockProducts->count() }}</span>
                    </div>
                    <div class="card-body">
                        @if ($lowStockProducts->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                                <p class="text-muted">All products are well stocked</p>
                            </div>
                        @else
                            @foreach ($lowStockProducts as $product)
                                <div
                                    class="stock-alert mb-3 p-3 border rounded {{ $product->stock_quantity <= 0 ? 'bg-danger bg-opacity-10' : 'bg-warning bg-opacity-10' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $product->product->name }}</h6>
                                            <div class="text-muted small">
                                                {{ $product->product->brand_name }}
                                                @if ($product->pack_size)
                                                    • {{ $product->pack_size }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div
                                                class="fw-bold {{ $product->stock_quantity <= 0 ? 'text-danger' : 'text-warning' }}">
                                                {{ $product->stock_quantity <= 0 ? 'Out of Stock' : $product->stock_quantity . ' left' }}
                                            </div>
                                            <small class="text-muted">Min: {{ $product->min_order_quantity }}</small>
                                        </div>
                                    </div>
                                    @if ($product->stock_quantity > 0)
                                        <div class="progress mt-2" style="height: 6px;">
                                            @php
                                                $stockPercentage = min(
                                                    100,
                                                    ($product->stock_quantity /
                                                        max($product->min_order_quantity * 3, 1)) *
                                                        100,
                                                );
                                            @endphp
                                            <div class="progress-bar bg-{{ $stockPercentage < 20 ? 'danger' : 'warning' }}"
                                                style="width: {{ $stockPercentage }}%">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Products</h6>
                        <a href="{{ route('vendor.products.create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i>Add Product
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Batch</th>
                                        <th>Expiry</th>
                                        <th class="text-end">MRP</th>
                                        <th class="text-end">Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentProducts as $product)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $product->product->name }}</div>
                                                <div class="text-muted small">{{ $product->product->brand_name }}</div>
                                            </td>
                                            <td>{{ $product->batch_number }}</td>
                                            <td>
                                                @php
                                                    $expiryDate = \Carbon\Carbon::parse($product->expiry_date);
                                                    $daysLeft = now()->diffInDays($expiryDate, false);
                                                @endphp
                                                <span
                                                    class="{{ $daysLeft < 30 ? 'text-danger' : ($daysLeft < 90 ? 'text-warning' : 'text-success') }}">
                                                    {{ $product->expiry_date }}
                                                    @if ($daysLeft < 30)
                                                        <br><small class="text-danger">Expires soon</small>
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="text-end">₹{{ number_format($product->mrp, 2) }}</td>
                                            <td class="text-end">₹{{ number_format($product->selling_price, 2) }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $product->stock_quantity <= 0 ? 'danger' : ($product->stock_quantity <= $product->min_order_quantity ? 'warning' : 'success') }}">
                                                    {{ $product->stock_quantity }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $product->is_available ? 'success' : 'danger' }}">
                                                    {{ $product->is_available ? 'Available' : 'Unavailable' }}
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
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($salesData['labels']),
                datasets: [{
                    label: 'Sales (₹)',
                    data: @json($salesData['sales']),
                    borderColor: '#1a73e8',
                    backgroundColor: 'rgba(26, 115, 232, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Orders',
                    data: @json($salesData['orders']),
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
                            text: 'Sales (₹)'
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

        // Order Status Chart
        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(orderStatusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($orderStatus->pluck('order_status')->map(fn($status) => ucfirst($status))),
                datasets: [{
                    data: @json($orderStatus->pluck('count')),
                    backgroundColor: @json($orderStatus->map(fn($status) => getStatusColor($status->order_status))),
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
            window.location.href = "{{ route('dashboard.vendor') }}?time_range=" + range;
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

        .stock-alert {
            transition: all 0.3s;
        }

        .stock-alert:hover {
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

        function getStatusColor($status)
        {
            $colorMap = [
                'draft' => '#6c757d',
                'placed' => '#17a2b8',
                'confirmed' => '#007bff',
                'processing' => '#ffc107',
                'dispatched' => '#17a2b8',
                'delivered' => '#28a745',
                'cancelled' => '#dc3545',
                'returned' => '#343a40',
            ];
            return $colorMap[strtolower($status)] ?? '#6c757d';
        }
    @endphp
@endsection
