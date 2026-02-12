{{-- Sidebar Styles --}}
<style>
    :root {
        --sidebar-bg: #ffffff;
        --sidebar-border: #e2e8f0;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --accent-color: #3b82f6;
        --accent-light: #eff6ff;
        --hover-bg: #f8fafc;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    /* Mobile Toggle */
    .mobile-toggle {
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 2000;
        background: #fff;
        border: 1px solid var(--sidebar-border);
        border-radius: 8px;
        padding: 8px 10px;
        cursor: pointer;
        display: none;
    }

    .sidebar {
        width: 250px;
        height: 100vh;
        background: var(--sidebar-bg);
        border-right: 1px solid var(--sidebar-border);
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
        transition: transform 0.3s ease;
        z-index: 1500;
    }

    .sidebar-header {
        padding: 18px 15px;
        border-bottom: 1px solid var(--sidebar-border);
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo-icon {
        width: 32px;
        height: 32px;
        background: var(--accent-color);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }

    .logo-text {
        font-weight: 600;
        font-size: 16px;
    }

    .nav-section {
        padding: 6px 12px; /* compact */
    }

    .nav-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-secondary);
        padding: 6px 8px;
        text-transform: uppercase;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        text-decoration: none;
        color: var(--text-secondary);
        border-radius: 6px;
        font-size: 14px;
    }

    .nav-link:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }

    .nav-link.active {
        background: var(--accent-light);
        color: var(--accent-color);
        font-weight: 500;
    }

    .nav-icon {
        width: 18px;
        text-align: center;
    }

    /* Expandable */
    .expandable > .nav-link {
        cursor: pointer;
    }

    .nav-arrow {
        margin-left: auto;
        transition: 0.3s;
    }

    .expanded > .nav-link .nav-arrow {
        transform: rotate(90deg);
    }

    .submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        padding-left: 26px;
    }

    .expanded .submenu {
        max-height: 500px;
    }

    .submenu-link {
        display: block;
        padding: 6px 10px;
        font-size: 13px;
        text-decoration: none;
        color: var(--text-secondary);
        border-radius: 6px;
    }

    .submenu-link:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }

    .submenu-link.active {
        color: var(--accent-color);
        font-weight: 500;
    }

    .divider {
        height: 1px;
        background: var(--sidebar-border);
        margin: 6px 10px;
    }

    .sidebar-footer {
        padding: 12px;
        border-top: 1px solid var(--sidebar-border);
    }

    .logout-btn {
        width: 100%;
        padding: 8px;
        border: 1px solid #fee2e2;
        color: #ef4444;
        border-radius: 6px;
        background: transparent;
        cursor: pointer;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.4);
        z-index: 1400;
    }

    @media (max-width: 768px) {
        .mobile-toggle { display: block; }
        .sidebar { transform: translateX(-100%); }
        .sidebar.active { transform: translateX(0); }
        .sidebar-overlay.active { display: block; }
        .main-content { margin-left: 0; }
    }

    .main-content {
        margin-left: 250px;
        transition: 0.3s;
    }
</style>

<button class="mobile-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <div class="logo-container">
            <div class="logo-icon"><i class="fas fa-capsules"></i></div>
            <div class="logo-text">PharmaDash</div>
        </div>
    </div>

    {{-- Dashboard --}}
    <nav class="nav-section">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-home"></i></span>
            Dashboard
        </a>
    </nav>

    {{-- Product Management --}}
    @php
        $productRoutes = request()->routeIs(
            'company.*','category.*','subcategory.*','power.*',
            'unit.*','soltcomposition.*','packingtype.*','products.*'
        );
    @endphp

    <nav class="nav-section">
        <div class="expandable {{ $productRoutes ? 'expanded' : '' }}">
            <div class="nav-link {{ $productRoutes ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-boxes"></i></span>
                Product Management
                <span class="nav-arrow"><i class="fas fa-chevron-right"></i></span>
            </div>

            <div class="submenu">
                <a href="{{ route('company.index') }}" class="submenu-link {{ request()->routeIs('company.*') ? 'active' : '' }}">Company</a>
                <a href="{{ route('category.index') }}" class="submenu-link {{ request()->routeIs('category.*') ? 'active' : '' }}">Product Category</a>
                <a href="{{ route('subcategory.index') }}" class="submenu-link {{ request()->routeIs('subcategory.*') ? 'active' : '' }}">Product Sub-Category</a>
                <a href="{{ route('power.index') }}" class="submenu-link {{ request()->routeIs('power.*') ? 'active' : '' }}">Power</a>
                <a href="{{ route('unit.index') }}" class="submenu-link {{ request()->routeIs('unit.*') ? 'active' : '' }}">Unit</a>
                <a href="{{ route('soltcomposition.index') }}" class="submenu-link {{ request()->routeIs('soltcomposition.*') ? 'active' : '' }}">Salt Composition</a>
                <a href="{{ route('packingtype.index') }}" class="submenu-link {{ request()->routeIs('packingtype.*') ? 'active' : '' }}">Packing Type</a>
                <a href="{{ route('products.create') }}" class="submenu-link {{ request()->routeIs('products.create') ? 'active' : '' }}">Add Product</a>
            </div>
        </div>
    </nav>

    {{-- Buyers & Vendors --}}
    <nav class="nav-section">
        <a href="{{ route('buyers.index') }}" class="nav-link {{ request()->routeIs('buyers.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-users"></i></span>
            Buyers
        </a>

        <a href="{{ route('vendors.index') }}" class="nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-store"></i></span>
            Vendors
        </a>
    </nav>

    {{-- Reports --}}
    <nav class="nav-section">
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
            Reports
        </a>
    </nav>

    <div class="divider"></div>

    {{-- System --}}
    @php
        $systemRoutes = request()->routeIs('settings.*','admins.*');
    @endphp

    <nav class="nav-section">
        <div class="nav-label">System</div>

        <div class="expandable {{ $systemRoutes ? 'expanded' : '' }}">
            <div class="nav-link {{ $systemRoutes ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-cog"></i></span>
                System Settings
                <span class="nav-arrow"><i class="fas fa-chevron-right"></i></span>
            </div>

            <div class="submenu">
                <a href="{{ url('/admin/system-settings') }}" class="submenu-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">Settings</a>
                <a href="{{ url('/admin/users') }}" class="submenu-link {{ request()->routeIs('admins.*') ? 'active' : '' }}">Admins</a>
            </div>
        </div>
    </nav>

    {{-- Logout --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>

</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    toggle?.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    overlay?.addEventListener('click', function() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });

    document.querySelectorAll('.expandable > .nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            this.parentElement.classList.toggle('expanded');
        });
    });

});
</script>
