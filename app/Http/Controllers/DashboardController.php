<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Buyer;
use App\Models\Vendor;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.admin');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        // dd($user->getRoleNames());
        // exit;
        // Redirect based on user role
        if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
            return redirect()->route('dashboard.admin');
        } elseif ($user->hasRole('buyer')) {
            return redirect()->route('dashboard.buyer');
        } elseif ($user->hasRole('vendor')) {
            return redirect()->route('dashboard.vendor');
        } elseif ($user->hasRole('operations')) {
            return redirect()->route('dashboard.operations');
        }

        return view('dashboard.index');
    }

    public function adminDashboard(Request $request)
    {
        $user = $request->user();

        if (!$user->hasRole('admin') && !$user->hasRole('super_admin')) {
            abort(403, 'Unauthorized access');
        }

        $timeRange = $request->get('time_range', 'month'); // day, week, month, year

        // Date ranges
        $dateRanges = $this->getDateRanges($timeRange);

        // Basic stats
        $stats = [
            'total_buyers' => Buyer::count(),
            'total_vendors' => Vendor::count(),
            'total_products' => Product::where('is_active', true)->count(),
            'total_orders' => Order::count(),
            'total_sales' => Order::where('payment_status', 'paid')->sum('final_amount'),
            'pending_orders' => Order::where('order_status', 'pending')->count(),
            'active_products' => Product::where('is_active', true)->count(),
            'new_orders_today' => Order::whereDate('created_at', today())->count(),
            'revenue_today' => Order::whereDate('created_at', today())
                ->where('payment_status', 'paid')
                ->sum('final_amount'),
            'month_growth' => $this->calculateMonthlyGrowth(),
        ];

        // Recent orders
        $recentOrders = Order::with(['buyer.user', 'vendor.user'])
            ->latest()
            ->limit(10)
            ->get();

        // Recent buyers
        $recentBuyers = Buyer::with('user')
            ->latest()
            ->limit(8)
            ->get();

        // Recent vendors
        $recentVendors = Vendor::with('user')
            ->latest()
            ->limit(8)
            ->get();

        // Sales chart data
        $salesData = $this->getSalesChartData($dateRanges['start'], $dateRanges['end']);

        // Top products
        // $topProducts = $this->getTopProducts($dateRanges['start'], $dateRanges['end']);

        // Top vendors
        $topVendors = $this->getTopVendors($dateRanges['start'], $dateRanges['end']);

        // Order status breakdown
        $orderStatus = Order::select('order_status', DB::raw('COUNT(*) as count'))
            ->groupBy('order_status')
            ->get();

        // Payment status breakdown
        $paymentStatus = Order::select('payment_status', DB::raw('COUNT(*) as count'))
            ->groupBy('payment_status')
            ->get();

        return view('dashboard.admin', compact(
            'stats',
            'recentOrders',
            'recentBuyers',
            'recentVendors',
            'salesData',
            'topVendors',
            'orderStatus',
            'paymentStatus',
            'timeRange'
        ));
    }

    public function buyerDashboard(Request $request)
    {
        $user = $request->user();

        if (!$user->hasRole('buyer')) {
            abort(403, 'Unauthorized access');
        }

        if (!$user->buyer) {
            abort(404, 'Buyer profile not found');
        }

        $buyer = $user->buyer;
        $timeRange = $request->get('time_range', 'month');
        $dateRanges = $this->getDateRanges($timeRange);

        // Basic stats
        $stats = [
            'total_orders' => $buyer->orders()->count(),
            'pending_orders' => $buyer->orders()->whereIn('order_status', ['draft', 'placed', 'confirmed', 'processing'])->count(),
            'completed_orders' => $buyer->orders()->where('order_status', 'delivered')->count(),
            'total_spent' => $buyer->orders()->where('payment_status', 'paid')->sum('final_amount'),
            'credit_limit' => $buyer->credit_limit,
            'credit_used' => $buyer->credit_used,
            'credit_available' => $buyer->credit_limit - $buyer->credit_used,
            'unpaid_invoices' => Invoice::where('buyer_id', $buyer->id)
                ->whereIn('payment_status', ['pending', 'partial'])
                ->count(),
            'recent_orders_week' => $buyer->orders()->whereDate('created_at', '>=', now()->subWeek())->count(),
            'average_order_value' => $buyer->orders()->where('payment_status', 'paid')->avg('final_amount'),
        ];

        // Recent orders
        $recentOrders = $buyer->orders()
            ->with('vendor.user')
            ->latest()
            ->limit(10)
            ->get();

        // Recent invoices
        $recentInvoices = Invoice::where('buyer_id', $buyer->id)
            ->with('vendor.user')
            ->latest()
            ->limit(10)
            ->get();

        // Favorite vendors (based on order count)
        $favoriteVendors = DB::table('orders')
            ->select(
                'vendors.id',
                'vendors.business_name',
                'vendors.vendor_rating',
                DB::raw('COUNT(orders.id) as order_count'),
                DB::raw('SUM(orders.final_amount) as total_spent')
            )
            ->join('vendors', 'orders.vendor_id', '=', 'vendors.id')
            ->where('orders.buyer_id', $buyer->id)
            ->groupBy('vendors.id', 'vendors.business_name', 'vendors.vendor_rating')
            ->orderBy('order_count', 'desc')
            ->limit(5)
            ->get();

        // Purchase history chart
        $purchaseHistory = $this->getBuyerPurchaseHistory($buyer->id, $dateRanges['start'], $dateRanges['end']);

        // Top purchased categories
        $topCategories = DB::table('order_items')
            ->select(
                'product_categories.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.total_price) as total_spent')
            )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('vendor_products', 'order_items.vendor_product_id', '=', 'vendor_products.id')
            ->join('products', 'vendor_products.product_id', '=', 'products.id')
            ->join('product_categories', 'products.category_id', '=', 'product_categories.id')
            ->where('orders.buyer_id', $buyer->id)
            ->whereBetween('orders.created_at', [$dateRanges['start'], $dateRanges['end']])
            ->groupBy('product_categories.id', 'product_categories.name')
            ->orderBy('total_spent', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.buyer', compact(
            'stats',
            'recentOrders',
            'recentInvoices',
            'favoriteVendors',
            'purchaseHistory',
            'topCategories',
            'timeRange',
            'buyer'
        ));
    }

    public function vendorDashboard(Request $request)
    {
        $user = $request->user();

        if (!$user->hasRole('vendor')) {
            abort(403, 'Unauthorized access');
        }

        if (!$user->vendor) {
            abort(404, 'Vendor profile not found');
        }

        $vendor = $user->vendor;
        $timeRange = $request->get('time_range', 'month');
        $dateRanges = $this->getDateRanges($timeRange);

        // Basic stats
        $stats = [
            'total_products' => $vendor->vendorProducts()->count(),
            'available_products' => $vendor->vendorProducts()->where('is_available', true)->count(),
            'total_orders' => $vendor->orders()->count(),
            'pending_orders' => $vendor->orders()->whereIn('order_status', ['draft', 'placed', 'confirmed'])->count(),
            'processing_orders' => $vendor->orders()->where('order_status', 'processing')->count(),
            'completed_orders' => $vendor->orders()->where('order_status', 'delivered')->count(),
            'total_sales' => $vendor->orders()->where('payment_status', 'paid')->sum('final_amount'),
            'pending_payments' => $vendor->orders()->whereIn('payment_status', ['pending', 'partially_paid'])->sum('final_amount'),
            'low_stock_products' => $vendor->vendorProducts()
                ->where('stock_quantity', '<=', DB::raw('min_order_quantity'))
                ->where('is_available', true)
                ->count(),
            'out_of_stock_products' => $vendor->vendorProducts()
                ->where('stock_quantity', '<=', 0)
                ->where('is_available', true)
                ->count(),
            'average_order_value' => $vendor->orders()->where('payment_status', 'paid')->avg('final_amount'),
            'vendor_rating' => $vendor->vendor_rating,
            'successful_orders' => $vendor->successful_orders,
        ];

        // Recent orders
        $recentOrders = $vendor->orders()
            ->with('buyer.user')
            ->latest()
            ->limit(10)
            ->get();

        // Recent products added/updated
        $recentProducts = $vendor->vendorProducts()
            ->with('product')
            ->latest()
            ->limit(10)
            ->get();

        // Low stock alerts
        $lowStockProducts = $vendor->vendorProducts()
            ->with('product')
            ->where('stock_quantity', '<=', DB::raw('min_order_quantity * 2'))
            ->where('is_available', true)
            ->orderBy('stock_quantity')
            ->limit(10)
            ->get();

        // Sales chart data
        $salesData = $this->getVendorSalesChartData($vendor->id, $dateRanges['start'], $dateRanges['end']);

        // Top selling products
        // $topProducts = $this->getVendorTopProducts($vendor->id, $dateRanges['start'], $dateRanges['end']);

        // Top buyers
        $topBuyers = $this->getVendorTopBuyers($vendor->id, $dateRanges['start'], $dateRanges['end']);

        // Order status breakdown
        $orderStatus = $vendor->orders()
            ->select('order_status', DB::raw('COUNT(*) as count'))
            ->groupBy('order_status')
            ->get();

        return view('dashboard.vendor', compact(
            'stats',
            'recentOrders',
            'recentProducts',
            'lowStockProducts',
            'salesData',
            'topProducts',
            'topBuyers',
            'orderStatus',
            'timeRange',
            'vendor'
        ));
    }

    public function operationsDashboard(Request $request)
    {
        $user = $request->user();

        if (!$user->hasRole('operations')) {
            abort(403, 'Unauthorized access');
        }

        $timeRange = $request->get('time_range', 'month');
        $dateRanges = $this->getDateRanges($timeRange);

        // Basic stats
        $stats = [
            'pending_orders' => Order::whereIn('order_status', ['placed', 'confirmed'])->count(),
            'processing_orders' => Order::where('order_status', 'processing')->count(),
            'dispatched_orders' => Order::where('order_status', 'dispatched')->count(),
            'delivered_today' => Order::whereDate('delivery_date', today())
                ->where('order_status', 'delivered')
                ->count(),
            'pending_deliveries' => Order::where('order_status', 'dispatched')->count(),
            'returned_orders' => Order::where('order_status', 'returned')->count(),
            'cancelled_orders' => Order::where('order_status', 'cancelled')->count(),
            'delivery_success_rate' => $this->calculateDeliverySuccessRate(),
        ];

        // Orders requiring action
        $pendingActionOrders = Order::with(['buyer.user', 'vendor.user'])
            ->whereIn('order_status', ['placed', 'confirmed', 'processing'])
            ->latest()
            ->limit(15)
            ->get();

        // Recent dispatches
        $recentDispatches = Order::with(['buyer.user', 'vendor.user'])
            ->where('order_status', 'dispatched')
            ->latest()
            ->limit(10)
            ->get();

        // Recent deliveries
        $recentDeliveries = Order::with(['buyer.user', 'vendor.user'])
            ->where('order_status', 'delivered')
            ->whereDate('actual_delivery_date', today())
            ->latest()
            ->limit(10)
            ->get();

        // Delivery performance chart
        $deliveryPerformance = $this->getDeliveryPerformanceData($dateRanges['start'], $dateRanges['end']);

        // Vendor performance
        $vendorPerformance = DB::table('orders')
            ->select(
                'vendors.business_name',
                DB::raw('COUNT(CASE WHEN order_status = "delivered" THEN 1 END) as delivered'),
                DB::raw('COUNT(CASE WHEN order_status = "dispatched" THEN 1 END) as dispatched'),
                DB::raw('COUNT(CASE WHEN order_status = "cancelled" THEN 1 END) as cancelled'),
                DB::raw('COUNT(*) as total'),
                DB::raw('ROUND(COUNT(CASE WHEN order_status = "delivered" THEN 1 END) * 100.0 / COUNT(*), 2) as success_rate')
            )
            ->join('vendors', 'orders.vendor_id', '=', 'vendors.id')
            ->whereBetween('orders.created_at', [$dateRanges['start'], $dateRanges['end']])
            ->groupBy('vendors.id', 'vendors.business_name')
            ->orderBy('success_rate', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.operations', compact(
            'stats',
            'pendingActionOrders',
            'recentDispatches',
            'recentDeliveries',
            'deliveryPerformance',
            'vendorPerformance',
            'timeRange'
        ));
    }

    // Helper methods
    private function getDateRanges($timeRange)
    {
        $now = now();

        switch ($timeRange) {
            case 'day':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                break;
            case 'week':
                $start = $now->copy()->startOfWeek();
                $end = $now->copy()->endOfWeek();
                break;
            case 'month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;
            case 'year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                break;
            default:
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
        }

        return [
            'start' => $start,
            'end' => $end,
            'time_range' => $timeRange
        ];
    }

    private function calculateMonthlyGrowth()
    {
        $currentMonth = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('payment_status', 'paid')
            ->sum('final_amount');

        $lastMonth = Order::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->where('payment_status', 'paid')
            ->sum('final_amount');

        if ($lastMonth == 0) return 100;

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 2);
    }

    private function getSalesChartData($startDate, $endDate)
    {
        $salesData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as order_count'),
            DB::raw('SUM(final_amount) as total_sales')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Format for chart
        $formattedData = [
            'labels' => [],
            'orders' => [],
            'sales' => []
        ];

        foreach ($salesData as $data) {
            $formattedData['labels'][] = date('M d', strtotime($data->date));
            $formattedData['orders'][] = $data->order_count;
            $formattedData['sales'][] = floatval($data->total_sales);
        }

        return $formattedData;
    }

    // private function getTopProducts($startDate, $endDate, $limit = 5)
    // {
    //     return DB::table('order_items')
    //         ->select(
    //             'products.id',
    //             'products.name',
    //             'products.brand_name',
    //             'product_categories.name as category_name',
    //             DB::raw('SUM(order_items.quantity) as total_quantity'),
    //             DB::raw('SUM(order_items.total_price) as total_sales')
    //         )
    //         ->join('orders', 'order_items.order_id', '=', 'orders.id')
    //         ->join('vendor_products', 'order_items.vendor_product_id', '=', 'vendor_products.id')
    //         ->join('products', 'vendor_products.product_id', '=', 'products.id')
    //         ->join('product_categories', 'products.category_id', '=', 'product_categories.id')
    //         ->whereBetween('orders.created_at', [$startDate, $endDate])
    //         ->where('orders.payment_status', 'paid')
    //         ->groupBy('products.id', 'products.name', 'products.brand_name', 'product_categories.name')
    //         ->orderBy('total_sales', 'desc')
    //         ->limit($limit)
    //         ->get();
    // }

    private function getTopVendors($startDate, $endDate, $limit = 5)
    {
        return DB::table('orders')
            ->select(
                'vendors.id',
                'vendors.business_name',
                'vendors.vendor_rating',
                DB::raw('COUNT(orders.id) as order_count'),
                DB::raw('SUM(orders.final_amount) as total_sales')
            )
            ->join('vendors', 'orders.vendor_id', '=', 'vendors.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.payment_status', 'paid')
            ->groupBy('vendors.id', 'vendors.business_name', 'vendors.vendor_rating')
            ->orderBy('total_sales', 'desc')
            ->limit($limit)
            ->get();
    }

    private function getBuyerPurchaseHistory($buyerId, $startDate, $endDate)
    {
        $data = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as order_count'),
            DB::raw('SUM(final_amount) as total_spent')
        )
            ->where('buyer_id', $buyerId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $formattedData = [
            'labels' => [],
            'orders' => [],
            'spending' => []
        ];

        foreach ($data as $item) {
            $formattedData['labels'][] = date('M d', strtotime($item->date));
            $formattedData['orders'][] = $item->order_count;
            $formattedData['spending'][] = floatval($item->total_spent);
        }

        return $formattedData;
    }

    private function getVendorSalesChartData($vendorId, $startDate, $endDate)
    {
        $data = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as order_count'),
            DB::raw('SUM(final_amount) as total_sales')
        )
            ->where('vendor_id', $vendorId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $formattedData = [
            'labels' => [],
            'orders' => [],
            'sales' => []
        ];

        foreach ($data as $item) {
            $formattedData['labels'][] = date('M d', strtotime($item->date));
            $formattedData['orders'][] = $item->order_count;
            $formattedData['sales'][] = floatval($item->total_sales);
        }

        return $formattedData;
    }

    // private function getVendorTopProducts($vendorId, $startDate, $endDate, $limit = 5)
    // {
    //     return DB::table('order_items')
    //         ->select(
    //             'products.id',
    //             'products.name',
    //             'products.brand_name',
    //             DB::raw('SUM(order_items.quantity) as total_quantity'),
    //             DB::raw('SUM(order_items.total_price) as total_sales')
    //         )
    //         ->join('orders', 'order_items.order_id', '=', 'orders.id')
    //         ->join('vendor_products', 'order_items.vendor_product_id', '=', 'vendor_products.id')
    //         ->join('products', 'vendor_products.product_id', '=', 'products.id')
    //         ->where('orders.vendor_id', $vendorId)
    //         ->whereBetween('orders.created_at', [$startDate, $endDate])
    //         ->where('orders.payment_status', 'paid')
    //         ->groupBy('products.id', 'products.name', 'products.brand_name')
    //         ->orderBy('total_sales', 'desc')
    //         ->limit($limit)
    //         ->get();
    // }

    private function getVendorTopBuyers($vendorId, $startDate, $endDate, $limit = 5)
    {
        return DB::table('orders')
            ->select(
                'buyers.id',
                'buyers.business_name',
                'buyers.business_type',
                DB::raw('COUNT(orders.id) as order_count'),
                DB::raw('SUM(orders.final_amount) as total_sales')
            )
            ->join('buyers', 'orders.buyer_id', '=', 'buyers.id')
            ->where('orders.vendor_id', $vendorId)
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.payment_status', 'paid')
            ->groupBy('buyers.id', 'buyers.business_name', 'buyers.business_type')
            ->orderBy('total_sales', 'desc')
            ->limit($limit)
            ->get();
    }

    private function getDeliveryPerformanceData($startDate, $endDate)
    {
        $data = Order::select(
            DB::raw('DATE(actual_delivery_date) as date'),
            DB::raw('COUNT(CASE WHEN order_status = "delivered" THEN 1 END) as delivered'),
            DB::raw('COUNT(CASE WHEN order_status = "dispatched" THEN 1 END) as dispatched'),
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('order_status', ['delivered', 'dispatched'])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $formattedData = [
            'labels' => [],
            'delivered' => [],
            'dispatched' => [],
            'success_rate' => []
        ];

        foreach ($data as $item) {
            $formattedData['labels'][] = date('M d', strtotime($item->date));
            $formattedData['delivered'][] = $item->delivered;
            $formattedData['dispatched'][] = $item->dispatched;
            $successRate = $item->total > 0 ? round(($item->delivered / $item->total) * 100, 2) : 0;
            $formattedData['success_rate'][] = $successRate;
        }

        return $formattedData;
    }

    private function calculateDeliverySuccessRate()
    {
        $total = Order::whereIn('order_status', ['delivered', 'dispatched', 'cancelled'])->count();
        $delivered = Order::where('order_status', 'delivered')->count();

        if ($total == 0) return 0;

        return round(($delivered / $total) * 100, 2);
    }
}
