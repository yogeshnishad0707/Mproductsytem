<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\VendorProduct;
use Exception;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'buyer_id' => 'required|exists:users,id',
            'payment_method' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.vendor_product_id' => 'required|exists:vendor_products,id',
            'items.*.product_name' => 'required|string',
            'items.*.batch_number' => 'nullable|string',
            'items.*.expiry_date' => 'nullable|date',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.gst_percentage' => 'required|numeric|min:0',
        ]);

        try {

            DB::beginTransaction();

            /* ---------------------------------
               GET VENDOR FROM FIRST PRODUCT
            ----------------------------------*/
            $firstItem = $request->items[0];

            $vendorProduct = VendorProduct::with('vendor')
                ->findOrFail($firstItem['vendor_product_id']);

            if (!$vendorProduct->vendor) {
                throw new Exception('Vendor not found');
            }

            $vendor = $vendorProduct->vendor;

            /* ---------------------------------
               CALCULATE TOTALS
            ----------------------------------*/
            $totalAmount = 0;
            $gstAmount   = 0;

            foreach ($request->items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $lineGst   = ($lineTotal * $item['gst_percentage']) / 100;

                $totalAmount += $lineTotal;
                $gstAmount   += $lineGst;
            }

            $finalAmount = $totalAmount + $gstAmount;

            /* ---------------------------------
               CREATE ORDER (MUST SUCCEED)
            ----------------------------------*/
            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'buyer_id' => $request->buyer_id,
                'vendor_id' => $vendor->id,
                'total_amount' => $totalAmount,
                'gst_amount' => $gstAmount,
                'final_amount' => $finalAmount,
                'payment_method' => $request->payment_method ?? 'credit',
                'order_status' => 'placed',
                'payment_status' => 'pending',
            ]);

            // 🚨 SAFETY CHECK
            if (!$order || !$order->id) {
                throw new Exception('Order creation failed');
            }

            /* ---------------------------------
               ORDER ITEMS
            ----------------------------------*/
            foreach ($request->items as $item) {

                $lineTotal = $item['quantity'] * $item['unit_price'];
                $lineGst   = ($lineTotal * $item['gst_percentage']) / 100;

                OrderItem::create([
                    'order_id' => $order->id, // ✅ CONFIRMED EXISTS
                    'vendor_product_id' => $item['vendor_product_id'],
                    'product_name' => $item['product_name'],
                    'batch_number' => $item['batch_number'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'gst_percentage' => $item['gst_percentage'],
                    'gst_amount' => $lineGst,
                    'total_price' => $lineTotal + $lineGst,
                ]);
            }

            /* ---------------------------------
               STATUS HISTORY
            ----------------------------------*/
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'placed',
                'changed_by' => auth('api')->id(),
                'remarks' => 'Order placed successfully'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order->load(['items', 'statusHistories'])
            ], 201);
        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $order = Order::with(['items', 'statusHistories'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:draft,placed,confirmed,processing,dispatched,delivered,cancelled,returned',
            'remarks' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request, $order) {

            $order->update([
                'order_status' => $request->status
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $request->status,
                'changed_by' => auth('api')->id(),
                'remarks' => $request->remarks
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully'
        ]);
    }

    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'reason' => 'required|string'
        ]);

        if (in_array($order->order_status, ['delivered', 'cancelled'])) {
            return response()->json([
                'success' => false,
                'message' => 'Order cannot be cancelled'
            ], 422);
        }

        DB::transaction(function () use ($request, $order) {

            $order->update([
                'order_status' => 'cancelled',
                'payment_status' => 'refunded',
                'cancellation_reason' => $request->reason,
                'cancelled_by' => auth('api')->id()
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'cancelled',
                'changed_by' => auth('api')->id(),
                'remarks' => $request->reason
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully'
        ]);
    }


    public function returnItem(Request $request, OrderItem $item)
    {
        $request->validate([
            'return_quantity' => 'required|integer|min:1',
            'reason' => 'required|string'
        ]);

        if ($request->return_quantity > $item->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid return quantity'
            ], 422);
        }

        $item->update([
            'return_quantity' => $request->return_quantity,
            'return_reason' => $request->reason
        ]);

        OrderStatusHistory::create([
            'order_id' => $item->order_id,
            'status' => 'returned',
            'changed_by' => auth('api')->id(),
            'remarks' => 'Item returned'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Item returned successfully'
        ]);
    }
}
