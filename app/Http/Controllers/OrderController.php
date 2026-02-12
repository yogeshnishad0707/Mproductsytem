<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\BuyerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display list of orders
     */
public function index(Request $request)
{
    $query = Order::with([
        'buyer.user',
        'vendor.user'
    ]);

    // Filters
    if ($request->filled('status')) {
        $query->where('order_status', $request->status);
    }

    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    if ($request->filled('buyer_id')) {
        $query->where('buyer_id', $request->buyer_id);
    }

    if ($request->filled('vendor_id')) {
        $query->where('vendor_id', $request->vendor_id);
    }

    $orders = $query->latest()->paginate(15)->withQueryString();

    return view('orders.index', compact('orders'));
}


public function show($id)
{
    $order = Order::with([
        'buyer.user',
        'vendor.user',
        'shippingAddress',
        'billingAddress',
        'items',
        'statusHistory.changedBy'
    ])->findOrFail($id);

    return view('admin.orders.show', compact('order'));
}

    /**
     * Store order from cart
     */
    public function store(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'shipping_address_id' => 'required|exists:buyer_addresses,id',
            'billing_address_id' => 'required|exists:buyer_addresses,id',
            'payment_method' => 'required',
        ]);

        $user = auth()->user();
        $cart = Cart::with('items.vendorProduct.product')->findOrFail($request->cart_id);

        DB::beginTransaction();

        try {

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'buyer_id' => $user->buyer->id,
                'vendor_id' => $cart->vendor_id,
                'shipping_address_id' => $request->shipping_address_id,
                'billing_address_id' => $request->billing_address_id,
                'total_amount' => $cart->total,
                'final_amount' => $cart->total,
                'payment_method' => $request->payment_method,
                'order_status' => 'placed',
                'expected_delivery_date' => now()->addDays(3),
            ]);

            foreach ($cart->items as $cartItem) {

                $vendorProduct = $cartItem->vendorProduct;

                if ($vendorProduct->stock_quantity < $cartItem->quantity) {
                    throw new \Exception("Insufficient stock for {$vendorProduct->product->name}");
                }

                $order->items()->create([
                    'vendor_product_id' => $vendorProduct->id,
                    'product_name' => $vendorProduct->product->name,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $vendorProduct->selling_price,
                    'total_price' => $vendorProduct->selling_price * $cartItem->quantity,
                ]);

                $vendorProduct->decrement('stock_quantity', $cartItem->quantity);
            }

            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $order = Order::findOrFail($id);

        DB::beginTransaction();

        try {

            $oldStatus = $order->order_status;
            $order->order_status = $request->status;

            if ($request->status === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->vendorProduct->increment('stock_quantity', $item->quantity);
                }
            }

            $order->save();

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Order status updated successfully');

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Failed to update order');
        }
    }

    /**
     * Cancel order
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'cancellation_reason' => 'required'
        ]);

        $order = Order::findOrFail($id);

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Order cannot be cancelled');
        }

        DB::beginTransaction();

        try {

            $order->update([
                'order_status' => 'cancelled',
                'cancellation_reason' => $request->cancellation_reason,
                'cancelled_by' => auth()->id()
            ]);

            foreach ($order->items as $item) {
                $item->vendorProduct->increment('stock_quantity', $item->quantity);
            }

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Order cancelled successfully');

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Failed to cancel order');
        }
    }

    private function generateOrderNumber()
    {
        $prefix = 'ORD';
        $yearMonth = date('ym');
        $sequence = Order::where('order_number', 'like', $prefix.$yearMonth.'%')->count() + 1;

        return $prefix.$yearMonth.str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }
  
  public function stats()
{
    $user = auth()->user();

    if ($user->isBuyer() && $user->buyer) {
        $query = $user->buyer->orders();
    } elseif ($user->isVendor() && $user->vendor) {
        $query = $user->vendor->orders();
    } else {
        $query = Order::query();
    }

    $stats = [
        'total_orders' => $query->count(),
        'processing' => (clone $query)->where('order_status', 'processing')->count(),
        'delivered' => (clone $query)->where('order_status', 'delivered')->count(),
        'cancelled' => (clone $query)->where('order_status', 'cancelled')->count(),
        'total_sales' => (clone $query)->where('order_status', 'delivered')->sum('final_amount'),
    ];

    return view('orders.stats', compact('stats'));
}

  public function export()
{
    $orders = Order::with(['buyer.user', 'vendor.user'])->get();

    $filename = 'orders_export_' . date('YmdHis') . '.csv';

    $headers = [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];

    $callback = function () use ($orders) {
        $file = fopen('php://output', 'w');

        // CSV Header
        fputcsv($file, [
            'Order Number',
            'Buyer',
            'Vendor',
            'Final Amount',
            'Status',
            'Created At'
        ]);

        foreach ($orders as $order) {
            fputcsv($file, [
                $order->order_number,
                $order->buyer->user->name ?? '',
                $order->vendor->user->name ?? '',
                $order->final_amount,
                $order->order_status,
                $order->created_at,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

  
  
}
