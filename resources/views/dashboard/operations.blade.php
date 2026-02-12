@extends('layouts.app')

@section('title', 'Operations Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Operations Dashboard</h1>
            <div class="d-flex">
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
            <!-- Pending Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 stat-card border-primary">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Pending Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-primary mr-2">
                                        <i class="fas fa-hourglass-start"></i>
                                    </span>
                                    <span>Requires confirmation</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hourglass-start fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Processing Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2 stat-card border-warning">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Processing Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['processing_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-warning mr-2">
                                        <i class="fas fa-cogs"></i>
                                    </span>
                                    <span>In progress</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cogs fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dispatched Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 stat-card border-info">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Dispatched Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['dispatched_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-info mr-2">
                                        <i class="fas fa-truck"></i>
                                    </span>
                                    <span>In transit</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-truck fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Success Rate -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 stat-card border-success">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Delivery Success Rate</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['delivery_success_rate'] }}%
                                </div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <span>{{ $stats['delivered_today'] }} delivered today</span>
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

        <!-- Second Row Stats -->
        <div class="row">
            <!-- Delivered Today -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Delivered Today</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['delivered_today'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2">
                                        <i class="fas fa-calendar-day"></i>
                                    </span>
                                    <span>Successful deliveries</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-day fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Deliveries -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending Deliveries</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_deliveries'] }}
                                </div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-warning mr-2">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <span>Awaiting delivery</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Returned Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Returned Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['returned_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-danger mr-2">
                                        <i class="fas fa-undo"></i>
                                    </span>
                                    <span>Requires processing</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-undo fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancelled Orders -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Cancelled Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['cancelled_orders'] }}</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-secondary mr-2">
                                        <i class="fas fa-times-circle"></i>
                                    </span>
                                    <span>Cancelled orders</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times-circle fa-2x text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Delivery Performance -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Delivery Performance</h6>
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
                            <canvas id="deliveryChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendor Performance -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Top Performing Vendors</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Vendor</th>
                                        <th class="text-end">Success Rate</th>
                                        <th class="text-end">Delivered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vendorPerformance as $vendor)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $vendor->business_name }}</div>
                                                <small class="text-muted">{{ $vendor->total }} orders</small>
                                            </td>
                                            <td class="text-end">
                                                <span
                                                    class="badge bg-{{ $vendor->success_rate >= 90 ? 'success' : ($vendor->success_rate >= 70 ? 'warning' : 'danger') }}">
                                                    {{ $vendor->success_rate }}%
                                                </span>
                                            </td>
                                            <td class="text-end">{{ $vendor->delivered }}/{{ $vendor->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Requiring Action -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Orders Requiring Action</h6>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">Manage Orders</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Buyer</th>
                                        <th>Vendor</th>
                                        <th>Status</th>
                                        <th>Placed On</th>
                                        <th>Expected Delivery</th>
                                        <th>Action Required</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendingActionOrders as $order)
                                        <tr
                                            class="{{ $order->order_status == 'placed' ? 'table-warning' : ($order->order_status == 'confirmed' ? 'table-info' : 'table-primary') }}">
                                            <td>
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="text-decoration-none fw-bold">
                                                    {{ $order->order_number }}
                                                </a>
                                            </td>
                                            <td>{{ $order->buyer->business_name ?? 'N/A' }}</td>
                                            <td>{{ $order->vendor->business_name ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ getStatusBadge($order->order_status) }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                @if ($order->expected_delivery_date)
                                                    @php
                                                        $deliveryDate = \Carbon\Carbon::parse(
                                                            $order->expected_delivery_date,
                                                        );
                                                        $daysLeft = now()->diffInDays($deliveryDate, false);
                                                    @endphp
                                                    <span
                                                        class="{{ $daysLeft < 1 ? 'text-danger' : ($daysLeft < 3 ? 'text-warning' : 'text-success') }}">
                                                        {{ $order->expected_delivery_date }}
                                                        @if ($daysLeft < 1)
                                                            <br><small class="text-danger">Overdue</small>
                                                        @endif
                                                    </span>
                                                @else
                                                    <span class="text-muted">Not set</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($order->order_status == 'placed')
                                                    <span class="badge bg-warning">Confirm order</span>
                                                @elseif($order->order_status == 'confirmed')
                                                    <span class="badge bg-info">Start processing</span>
                                                @elseif($order->order_status == 'processing')
                                                    <span class="badge bg-primary">Dispatch order</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('orders.show', $order->id) }}"
                                                        class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('orders.edit', $order->id) }}"
                                                        class="btn btn-outline-info">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if ($order->order_status == 'placed')
                                                        <a href="{{ route('orders.update-status', [$order->id, 'confirmed']) }}"
                                                            class="btn btn-outline-success">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                    @elseif($order->order_status == 'confirmed')
                                                        <a href="{{ route('orders.update-status', [$order->id, 'processing']) }}"
                                                            class="btn btn-outline-warning">
                                                            <i class="fas fa-cogs"></i>
                                                        </a>
                                                    @elseif($order->order_status == 'processing')
                                                        <a href="{{ route('orders.update-status', [$order->id, 'dispatched']) }}"
                                                            class="btn btn-outline-info">
                                                            <i class="fas fa-truck"></i>
                                                        </a>
                                                    @endif
                                                </div>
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

        <!-- Recent Dispatches & Deliveries -->
        <div class="row">
            <!-- Recent Dispatches -->
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Dispatches</h6>
                        <a href="{{ route('orders.index', ['status' => 'dispatched']) }}"
                            class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Buyer</th>
                                        <th>Dispatched On</th>
                                        <th>Expected Delivery</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentDispatches as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->buyer->business_name ?? 'N/A' }}</td>
                                            <td>{{ $order->updated_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                @if ($order->expected_delivery_date)
                                                    {{ $order->expected_delivery_date }}
                                                @else
                                                    <span class="text-muted">Not set</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">Dispatched</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Deliveries -->
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Today's Deliveries</h6>
                        <span class="badge bg-success">{{ $recentDeliveries->count() }}</span>
                    </div>
                    <div class="card-body">
                        @if ($recentDeliveries->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-truck fa-2x text-muted mb-3"></i>
                                <p class="text-muted">No deliveries today</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Buyer</th>
                                            <th>Vendor</th>
                                            <th>Delivered At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentDeliveries as $order)
                                            <tr>
                                                <td>{{ $order->order_number }}</td>
                                                <td>{{ $order->buyer->business_name ?? 'N/A' }}</td>
                                                <td>{{ $order->vendor->business_name ?? 'N/A' }}</td>
                                                <td>
                                                    @if ($order->actual_delivery_date)
                                                        {{ \Carbon\Carbon::parse($order->actual_delivery_date)->format('M d, Y H:i') }}
                                                    @else
                                                        <span class="text-muted">Not recorded</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Delivery Performance Chart
        const deliveryCtx = document.getElementById('deliveryChart').getContext('2d');
        const deliveryChart = new Chart(deliveryCtx, {
            type: 'bar',
            data: {
                labels: @json($deliveryPerformance['labels']),
                datasets: [{
                    label: 'Delivered',
                    data: @json($deliveryPerformance['delivered']),
                    backgroundColor: '#28a745',
                    borderColor: '#28a745',
                    borderWidth: 1
                }, {
                    label: 'Dispatched',
                    data: @json($deliveryPerformance['dispatched']),
                    backgroundColor: '#17a2b8',
                    borderColor: '#17a2b8',
                    borderWidth: 1
                }, {
                    label: 'Success Rate %',
                    data: @json($deliveryPerformance['success_rate']),
                    type: 'line',
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    borderWidth: 2,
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
                            text: 'Number of Orders'
                        },
                        grid: {
                            drawBorder: false
                        },
                        beginAtZero: true
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Success Rate (%)'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        function changeTimeRange(range) {
            window.location.href = "{{ route('dashboard.operations') }}?time_range=" + range;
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

        .table-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .table-info {
            background-color: rgba(23, 162, 184, 0.1) !important;
        }

        .table-primary {
            background-color: rgba(13, 110, 253, 0.1) !important;
        }
    </style>

    @php
        function getStatusBadge($status)
        {
            $statusMap = [
                'draft' => 'secondary',
                'placed' => 'warning',
                'confirmed' => 'info',
                'processing' => 'primary',
                'dispatched' => 'info',
                'delivered' => 'success',
                'cancelled' => 'danger',
                'returned' => 'dark',
            ];
            return $statusMap[strtolower($status)] ?? 'secondary';
        }
    @endphp
@endsection
