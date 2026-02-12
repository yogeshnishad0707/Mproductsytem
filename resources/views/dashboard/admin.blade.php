@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=DM+Sans:wght@400;500;700&display=swap');

        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            --warning-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            --dark-bg: #0f172a;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        * {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }










        .dashboard-wrapper {
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .page-header {
            /* margin-bottom: 2.5rem; */
            animation: slideDown 0.6s ease-out;
            margin-left: 3px;
            margin-top: -36px;
            margin-bottom: 0px;
        }

        .page-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header .subtitle {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-top: 19px;
            font-weight: 400;
            margin-left: 7px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            /* 🔥 Always 4 in one row */
            gap: 1.5rem;
            margin-bottom: 2rem;
            margin-top: -18px;
        }

        .stat-card-height {
            height: 150px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .stat-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .stat-card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            transition: all 0.3s ease;
        }

        .stat-card.primary::before {
            background: linear-gradient(90deg, #764ba2 0%, #764ba2 100%);
        }

        .stat-card.success::before {
            background: linear-gradient(90deg, #10b981 0%, #059669 100%);
        }

        .stat-card.info::before {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
        }

        .stat-card.warning::before {
            background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: transparent;
        }

        .stat-card:hover::before {
            height: 100%;
            opacity: 0.05;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .stat-icon-wrapper {
            width: 56px;
            height: 56px;
            margin-right: -15px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: transform 0.3s ease;
        }

        .stat-card:hover .stat-icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }

        .stat-card.primary .stat-icon-wrapper {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            color: #764ba2;
        }

        .stat-card.success .stat-icon-wrapper {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%);
            color: #10b981;
        }

        .stat-card.info .stat-icon-wrapper {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
            color: #3b82f6;
        }

        .stat-card.warning .stat-icon-wrapper {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(217, 119, 6, 0.1) 100%);
            color: #f59e0b;
        }

        .stat-icon-wrapper i {
            font-size: 1.5rem;
        }

        .stat-label {
            font-size: 14px;
            margin-left: -12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }

        .stat-value {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 1rem;
            line-height: 0.5;
            margin-left: -10px;
        }

        /* .stat-footer::before {
                content: "";
                position: absolute;
                top: 0px;
                left: 0;
                width: 300%;
                height: 10px;
                background: var(--border-color);
                } */

        .stat-footer {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-top: 0.5rem;
            margin-left: -10px;
            margin-right: -10px;
            border-top: 2px solid var(--border-color);
        }

        .stat-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .stat-badge.success {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .stat-badge.danger {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .stat-badge.warning {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }

        .stat-badge.info {
            background: rgba(59, 130, 246, 0.1);
            color: #764ba2;
        }

        .stat-footer-text {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .floating-particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .stat-card.primary .floating-particle {
            background: #667eea;
        }

        .stat-card.success .floating-particle {
            background: #10b981;
        }

        .stat-card.info .floating-particle {
            background: #3b82f6;
        }

        .stat-card.warning .floating-particle {
            background: #f59e0b;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            50% {
                transform: translateY(-20px) translateX(10px);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 1.75rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-value {
                font-size: 1.75rem;
            }
        }

        /* Alert Styling Enhancement */
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-md);
            animation: slideDown 0.4s ease-out;
        }

        .page-header {
            margin-bottom: 2.5rem;
        }

        /* Mobile Fix */
        @media (max-width: 576px) {
            .page-header {
                text-align: center;
                /* 🔥 center on mobile */
                margin-bottom: 1.5rem;
                padding: 0 1rem;
            }

            .page-header h1 {
                font-size: 1.4rem;
                /* smaller heading */
                line-height: 1.3;
                margin-top: 12px;
            }

            .page-header .subtitle {
                font-size: 0.85rem;
                margin-top: 0.5rem;
                line-height: 1.5;
            }
        }
    </style>
   
    <x-alert></x-alert>

    <div class="dashboard-wrapper">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Admin Dashboard</h1>
                {{-- <h2>Admin Dashboard</h2> --}}
                <p class="subtitle">Welcome back! Here's what's happening with your platform today.</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Total Buyers Card -->
                <div class="stat-card primary stat-card-height">
                    <div class="floating-particle" style="width: 80px; height: 80px; top: -20px; right: -20px;"></div>
                    <div class="floating-particle"
                        style="width: 40px; height: 40px; bottom: 20px; left: 30px; animation-delay: -2s;"></div>

                    <div class="stat-card-header">
                        <div>
                            <div class="stat-label">Total Buyers</div>
                            {{-- <div class="stat-value">{{ number_format($stats['total_buyers']) }}</div> --}}
                            <div class="stat-value">10</div>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>

                    <div class="stat-footer">
                        <span class="stat-badge info">
                            <i class="fas fa-user-check"></i>
                            Active
                        </span>
                        <span class="stat-footer-text">Registered buyers</span>
                    </div>
                </div>

                <!-- Total Vendors Card -->
                <div class="stat-card success stat-card-height">
                    <div class="floating-particle" style="width: 60px; height: 60px; top: 10px; right: -10px;"></div>
                    <div class="floating-particle"
                        style="width: 50px; height: 50px; bottom: -10px; left: 20px; animation-delay: -3s;"></div>

                    <div class="stat-card-header">
                        <div>
                            <div class="stat-label">Total Vendors</div>
                            {{-- <div class="stat-value">{{ number_format($stats['total_vendors']) }}</div> --}}
                            <div class="stat-value">5</div>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-store"></i>
                        </div>
                    </div>

                    <div class="stat-footer">
                        <span class="stat-badge success">
                            <i class="fas fa-check-circle"></i>
                            Active
                        </span>
                        <span class="stat-footer-text">Verified vendors</span>
                    </div>
                </div>

                <!-- Total Sales Card -->
                <div class="stat-card info stat-card-height">
                    <div class="floating-particle" style="width: 70px; height: 70px; top: -15px; right: 15px;"></div>
                    <div class="floating-particle"
                        style="width: 45px; height: 45px; bottom: 15px; left: -10px; animation-delay: -1s;"></div>

                    <div class="stat-card-header">
                        <div>
                            <div class="stat-label">Total Sales</div>
                            {{-- <div class="stat-value">₹{{ number_format($stats['total_sales'], 2) }}</div> --}}
                            <div class="stat-value">₹15,000.00</div>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>

                    <div class="stat-footer">
                        {{-- <span class="stat-badge {{ $stats['month_growth'] >= 0 ? 'success' : 'danger' }}">
                            <i class="fas fa-arrow-{{ $stats['month_growth'] >= 0 ? 'up' : 'down' }}"></i>
                            {{ abs($stats['month_growth']) }}% --}}
                             <span class="stat-badge success">
                            <i class="fas fa-arrow-up"></i>
                            100%
                        </span>
                        <span class="stat-footer-text">From last month</span>
                    </div>
                </div>

                <!-- Total Orders Card -->
                <div class="stat-card warning stat-card-height">
                    <div class="floating-particle" style="width: 55px; height: 55px; top: 20px; right: -5px;"></div>
                    <div class="floating-particle"
                        style="width: 65px; height: 65px; bottom: -20px; left: 25px; animation-delay: -4s;"></div>

                    <div class="stat-card-header">
                        <div>
                            <div class="stat-label">Total Orders</div>
                            {{-- <div class="stat-value">{{ number_format($stats['total_orders']) }}</div> --}}
                            <div class="stat-value">25</div>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>

                    <div class="stat-footer">
                        <span class="stat-badge warning">
                            <i class="fas fa-clock"></i>
                            {{-- {{ $stats['pending_orders'] }} --}}
                        </span>
                        <span class="stat-footer-text">Orders pending</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
