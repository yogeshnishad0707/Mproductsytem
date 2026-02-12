<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isBuyer()) {
            $query = Invoice::where('buyer_id', $user->buyer->id);
        } elseif ($user->isVendor()) {
            $query = Invoice::where('vendor_id', $user->vendor->id);
        } else {
            $query = Invoice::query();
        }

        $query->with(['order', 'buyer.user', 'vendor.user']);

        // Filter by payment status
        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        // Search by invoice number
        if ($request->has('search')) {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }

        $perPage = $request->get('per_page', 15);
        $invoices = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $invoices
        ]);
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'order',
            'buyer.user',
            'vendor.user',
            'items.orderItem.vendorProduct.product',
            'payments'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $invoice
        ]);
    }

    public function generateInvoice(Request $request, $orderId)
    {
        $order = Order::with(['items', 'buyer', 'vendor'])->findOrFail($orderId);

        $user = $request->user();

        // Check permissions
        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to generate invoice for this order'
            ], 403);
        }

        // Check if invoice already exists
        if ($order->invoices()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice already exists for this order'
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Generate invoice number
            $invoiceNumber = $this->generateInvoiceNumber();

            // Create invoice
            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'order_id' => $order->id,
                'vendor_id' => $order->vendor_id,
                'buyer_id' => $order->buyer_id,
                'invoice_date' => now(),
                'due_date' => now()->addDays(30),
                'subtotal' => $order->total_amount - $order->gst_amount,
                'gst_amount' => $order->gst_amount,
                'total_amount' => $order->final_amount,
                'balance_due' => $order->final_amount,
                'payment_status' => 'pending',
            ]);

            // Create invoice items
            foreach ($order->items as $orderItem) {
                $invoice->items()->create([
                    'order_item_id' => $orderItem->id,
                    'product_name' => $orderItem->product_name,
                    'batch_number' => $orderItem->batch_number,
                    'quantity' => $orderItem->quantity,
                    'unit_price' => $orderItem->unit_price,
                    'gst_percentage' => $orderItem->gst_percentage,
                    'gst_amount' => $orderItem->gst_amount,
                    'total_amount' => $orderItem->total_price,
                ]);
            }

            // Update order integration status if vendor has integration
            if ($order->vendor->integration && $order->vendor->integration->auto_generate_invoices) {
                $order->integration_status = 'pending';
                $order->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice generated successfully',
                'data' => $invoice->load(['items', 'order'])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate invoice: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'payment_status' => 'required|in:pending,partial,paid,overdue,cancelled',
            'amount_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            if ($request->has('amount_paid')) {
                $invoice->amount_paid = $request->amount_paid;
                $invoice->balance_due = $invoice->total_amount - $request->amount_paid;
            }

            $invoice->payment_status = $request->payment_status;

            if ($request->notes) {
                $invoice->notes = $request->notes;
            }

            $invoice->save();

            // If invoice is paid, update related order payment status
            if ($request->payment_status === 'paid') {
                $invoice->order->update(['payment_status' => 'paid']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment status updated successfully',
                'data' => $invoice->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment status'
            ], 500);
        }
    }

    public function markAsPaid(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $invoice->amount_paid += $request->amount;
            $invoice->balance_due = $invoice->total_amount - $invoice->amount_paid;

            if ($invoice->balance_due <= 0) {
                $invoice->payment_status = 'paid';
            } else {
                $invoice->payment_status = 'partial';
            }

            $invoice->save();

            // Create payment record
            $payment = $invoice->payments()->create([
                'payment_reference' => $this->generatePaymentReference(),
                'order_id' => $invoice->order_id,
                'buyer_id' => $invoice->buyer_id,
                'vendor_id' => $invoice->vendor_id,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'payment_status' => 'completed',
                'payment_notes' => $request->notes,
            ]);

            // Update order payment status if invoice is fully paid
            if ($invoice->payment_status === 'paid') {
                $invoice->order->update(['payment_status' => 'paid']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice marked as paid successfully',
                'data' => [
                    'invoice' => $invoice->fresh(),
                    'payment' => $payment
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to mark invoice as paid'
            ], 500);
        }
    }

    public function getOverdueInvoices(Request $request)
    {
        $user = $request->user();

        if ($user->isBuyer()) {
            $query = Invoice::where('buyer_id', $user->buyer->id);
        } elseif ($user->isVendor()) {
            $query = Invoice::where('vendor_id', $user->vendor->id);
        } else {
            $query = Invoice::query();
        }

        $overdueInvoices = $query->with(['order', 'buyer.user', 'vendor.user'])
            ->where('due_date', '<', now())
            ->where('payment_status', '!=', 'paid')
            ->orderBy('due_date')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $overdueInvoices
        ]);
    }

    public function downloadInvoice($id)
    {
        $invoice = Invoice::with([
            'order',
            'buyer.user',
            'vendor.user',
            'items.orderItem.vendorProduct.product'
        ])->findOrFail($id);

        // Here you would generate PDF
        // For now, return invoice data
        return response()->json([
            'success' => true,
            'data' => $invoice,
            'message' => 'PDF generation would be implemented here'
        ]);
    }

    public function getInvoiceStats(Request $request)
    {
        $user = $request->user();

        if ($user->isBuyer()) {
            $query = Invoice::where('buyer_id', $user->buyer->id);
        } elseif ($user->isVendor()) {
            $query = Invoice::where('vendor_id', $user->vendor->id);
        } else {
            $query = Invoice::query();
        }

        $stats = [
            'total_invoices' => $query->count(),
            'pending_invoices' => $query->clone()->where('payment_status', 'pending')->count(),
            'paid_invoices' => $query->clone()->where('payment_status', 'paid')->count(),
            'overdue_invoices' => $query->clone()->where('payment_status', 'overdue')->count(),
            'total_amount' => $query->clone()->sum('total_amount'),
            'amount_paid' => $query->clone()->sum('amount_paid'),
            'amount_due' => $query->clone()->sum('balance_due'),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    private function generateInvoiceNumber()
    {
        $prefix = 'INV';
        $yearMonth = date('ym');
        $sequence = Invoice::where('invoice_number', 'like', $prefix . $yearMonth . '%')->count() + 1;

        return $prefix . $yearMonth . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    private function generatePaymentReference()
    {
        return 'PAY' . date('YmdHis') . rand(1000, 9999);
    }
}
