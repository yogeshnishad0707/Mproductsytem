@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<x-alert></x-alert>
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <div class="d-none d-sm-inline-block">
                <span class="text-muted">Welcome back, {{ auth()->user()->name }}!</span>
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
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-orders">0</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2" id="order-growth">
                                        <i class="fas fa-arrow-up"></i> 0%
                                    </span>
                                    <span>Since last month</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 stat-card border-success">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Revenue</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-revenue">₹0</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2" id="revenue-growth">
                                        <i class="fas fa-arrow-up"></i> 0%
                                    </span>
                                    <span>Since last month</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-rupee-sign fa-2x text-success"></i>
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
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="pending-orders">0</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-danger mr-2" id="pending-growth">
                                        <i class="fas fa-arrow-up"></i> 0%
                                    </span>
                                    <span>Requires attention</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 stat-card border-info">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Available Products</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-products">0</div>
                                <div class="mt-2 mb-0 text-muted text-xs">
                                    <span class="text-success mr-2" id="product-growth">
                                        <i class="fas fa-arrow-up"></i> 0%
                                    </span>
                                    <span>Active listings</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-pills fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <!-- Revenue Chart -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Revenue Overview</h6>
                        <div class="dropdown no-arrow">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Filter:</div>
                                <a class="dropdown-item" href="#" data-period="week">This Week</a>
                                <a class="dropdown-item" href="#" data-period="month">This Month</a>
                                <a class="dropdown-item" href="#" data-period="quarter">This Quarter</a>
                                <a class="dropdown-item" href="#" data-period="year">This Year</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-area">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Top Products</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <tbody id="top-products">
                                    <!-- Top products will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Notifications -->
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
                            <table class="table table-hover" id="recent-orders">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Recent orders will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Notifications</h6>
                        <a href="#" class="btn btn-sm btn-light" id="mark-all-read">Mark all as read</a>
                    </div>
                    <div class="card-body">
                        <div class="notification-list" id="notification-list">
                            <!-- Notifications will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            loadDashboardStats();
            loadRecentOrders();
            loadNotifications();
            loadTopProducts();
            initializeRevenueChart();

            // Refresh dashboard every 60 seconds
            setInterval(function() {
                loadDashboardStats();
                loadRecentOrders();
                loadNotifications();
            }, 60000);
        });

        function loadDashboardStats() {
            $.ajax({
                url: '{{ route('dashboard.stats') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const stats = response.data;

                        // Update stats cards
                        $('#total-orders').text(stats.total_orders || 0);
                        $('#total-revenue').text('₹' + (stats.total_revenue || 0));
                        $('#pending-orders').text(stats.pending_orders || 0);
                        $('#total-products').text(stats.total_products || 0);

                        // Update growth indicators
                        updateGrowthIndicator('#order-growth', stats.order_growth);
                        updateGrowthIndicator('#revenue-growth', stats.revenue_growth);
                        updateGrowthIndicator('#pending-growth', stats.pending_growth);
                        updateGrowthIndicator('#product-growth', stats.product_growth);
                    }
                }
            });
        }

        function updateGrowthIndicator(selector, growth) {
            const element = $(selector);
            const arrow = element.find('i');

            if (growth > 0) {
                element.removeClass('text-danger').addClass('text-success');
                arrow.removeClass('fa-arrow-down').addClass('fa-arrow-up');
                element.text(`↑ ${growth}%`);
            } else if (growth < 0) {
                element.removeClass('text-success').addClass('text-danger');
                arrow.removeClass('fa-arrow-up').addClass('fa-arrow-down');
                element.text(`↓ ${Math.abs(growth)}%`);
            } else {
                element.removeClass('text-success text-danger').addClass('text-muted');
                arrow.removeClass('fa-arrow-up fa-arrow-down');
                element.text('0%');
            }
        }

        function loadRecentOrders() {
            $.ajax({
                url: '{{ route('orders.recent') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const orders = response.data;
                        let html = '';

                        orders.forEach(order => {
                            html += `
                            <tr>
                                <td>${order.order_number}</td>
                                <td>${order.customer_name || 'N/A'}</td>
                                <td>
                                    <span class="badge bg-${getStatusBadge(order.status)}">
                                        ${order.status}
                                    </span>
                                </td>
                                <td>₹${order.amount}</td>
                                <td>${order.date}</td>
                                <td>
                                    <a href="/orders/${order.id}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        `;
                        });

                        $('#recent-orders tbody').html(html);
                    }
                }
            });
        }

        function loadNotifications() {
            $.ajax({
                url: '{{ route('notifications.unread') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const notifications = response.data;
                        let html = '';

                        notifications.forEach(notification => {
                            html += `
                            <div class="notification-item mb-3 p-3 border rounded ${notification.is_read ? 'bg-light' : 'bg-white'}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="me-3">
                                        <i class="fas fa-${getNotificationIcon(notification.type)} text-${getNotificationColor(notification.type)}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">${notification.title}</h6>
                                        <p class="mb-1 text-muted small">${notification.message}</p>
                                        <span class="text-muted smaller">${notification.time}</span>
                                    </div>
                                    ${!notification.is_read ? '<span class="badge bg-danger rounded-pill">New</span>' : ''}
                                </div>
                            </div>
                        `;
                        });

                        if (html === '') {
                            html = '<p class="text-center text-muted">No new notifications</p>';
                        }

                        $('#notification-list').html(html);
                    }
                }
            });
        }

        function loadTopProducts() {
            $.ajax({
                url: '{{ route('products.top') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const products = response.data;
                        let html = '';

                        products.forEach((product, index) => {
                            html += `
                            <tr>
                                <td class="text-center" style="width: 30px;">
                                    <span class="badge bg-primary">${index + 1}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">${product.name}</div>
                                    <div class="text-muted small">${product.category || ''}</div>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-success">${product.sales || 0} sold</span>
                                </td>
                            </tr>
                        `;
                        });

                        $('#top-products').html(html);
                    }
                }
            });
        }

        function initializeRevenueChart() {
            const ctx = document.getElementById('revenueChart').getContext('2d');

            // Sample data - replace with actual data from API
            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Revenue',
                        data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                        borderColor: '#1a73e8',
                        backgroundColor: 'rgba(26, 115, 232, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Update chart when period changes
            $('[data-period]').click(function(e) {
                e.preventDefault();
                const period = $(this).data('period');

                // Load new data for the selected period
                $.ajax({
                    url: '{{ route('dashboard.revenue') }}',
                    method: 'GET',
                    data: {
                        period: period
                    },
                    success: function(response) {
                        if (response.success) {
                            chart.data.labels = response.labels;
                            chart.data.datasets[0].data = response.data;
                            chart.update();
                        }
                    }
                });
            });
        }

        function getStatusBadge(status) {
            const statusMap = {
                'pending': 'warning',
                'confirmed': 'info',
                'processing': 'primary',
                'dispatched': 'info',
                'delivered': 'success',
                'cancelled': 'danger',
                'returned': 'secondary'
            };
            return statusMap[status.toLowerCase()] || 'secondary';
        }

        function getNotificationIcon(type) {
            const iconMap = {
                'order': 'shopping-cart',
                'invoice': 'file-invoice',
                'payment': 'credit-card',
                'stock': 'boxes',
                'system': 'cog',
                'promotional': 'bullhorn'
            };
            return iconMap[type] || 'bell';
        }

        function getNotificationColor(type) {
            const colorMap = {
                'order': 'primary',
                'invoice': 'info',
                'payment': 'success',
                'stock': 'warning',
                'system': 'secondary',
                'promotional': 'danger'
            };
            return colorMap[type] || 'secondary';
        }

        // Mark all notifications as read
        $('#mark-all-read').click(function(e) {
            e.preventDefault();

            $.ajax({
                url: '{{ route('notifications.mark-all-read') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('All notifications marked as read');
                        loadNotifications();
                    }
                }
            });
        });
    </script>
@endsection
