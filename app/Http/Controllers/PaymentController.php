<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isBuyer()) {
            $query = Payment::where('buyer_id', $user->buyer->id);
        } elseif ($user->isVendor()) {
            $query = Payment::where('vendor_id', $user->vendor->id);
        } else {
            $query = Payment::query();
        }

        $query->with(['invoice', 'order', 'buyer.user', 'vendor.user']);

        // Filter by payment status
        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by payment method
        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('payment_reference', 'like', "%{$search}%")
                ->orWhere('transaction_id', 'like', "%{$search}%");
        }

        $perPage = $request->get('per_page', 15);
        $payments = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    public function show($id)
    {
        $payment = Payment::with([
            'invoice.order',
            'order',
            'buyer.user',
            'vendor.user'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $payment
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:online,cash,bank_transfer,cheque,credit',
            'payment_gateway' => 'nullable|string|max:100',
            'transaction_id' => 'nullable|string|max:200',
            'payment_date' => 'required|date',
            'payment_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $invoice = Invoice::findOrFail($request->invoice_id);

        // Check permissions
        if ($user->isBuyer() && $invoice->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to make payment for this invoice'
            ], 403);
        }

        // Check if payment exceeds invoice balance
        if ($request->amount > $invoice->balance_due) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount exceeds invoice balance due'
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Create payment
            $payment = Payment::create([
                'payment_reference' => $this->generatePaymentReference(),
                'invoice_id' => $invoice->id,
                'order_id' => $invoice->order_id,
                'buyer_id' => $invoice->buyer_id,
                'vendor_id' => $invoice->vendor_id,
                'payment_method' => $request->payment_method,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id' => $request->transaction_id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'payment_status' => 'completed',
                'payment_notes' => $request->payment_notes,
            ]);

            // Update invoice
            $invoice->amount_paid += $request->amount;
            $invoice->balance_due = $invoice->total_amount - $invoice->amount_paid;

            if ($invoice->balance_due <= 0) {
                $invoice->payment_status = 'paid';
            } else {
                $invoice->payment_status = 'partial';
            }

            $invoice->save();

            // Update order payment status if invoice is fully paid
            if ($invoice->payment_status === 'paid') {
                $invoice->order->update(['payment_status' => 'paid']);
            }

            // Update buyer credit if payment method is credit
            if ($request->payment_method === 'credit') {
                $buyer = $invoice->buyer;
                $buyer->credit_used += $request->amount;
                $buyer->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment recorded successfully',
                'data' => $payment->load(['invoice', 'order'])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to record payment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function processOnlinePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_gateway' => 'required|string|max:100',
            'payment_data' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $invoice = Invoice::findOrFail($request->invoice_id);

        // Check permissions
        if ($user->isBuyer() && $invoice->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to make payment for this invoice'
            ], 403);
        }

        // Simulate payment gateway processing
        // In production, integrate with actual payment gateway
        $transactionId = 'TXN' . time() . rand(1000, 9999);
        $isSuccess = true; // Simulate successful payment

        if (!$isSuccess) {
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $payment = Payment::create([
                'payment_reference' => $this->generatePaymentReference(),
                'invoice_id' => $invoice->id,
                'order_id' => $invoice->order_id,
                'buyer_id' => $invoice->buyer_id,
                'vendor_id' => $invoice->vendor_id,
                'payment_method' => 'online',
                'payment_gateway' => $request->payment_gateway,
                'transaction_id' => $transactionId,
                'amount' => $request->amount,
                'payment_date' => now(),
                'payment_status' => 'completed',
                'payment_notes' => json_encode($request->payment_data),
            ]);

            // Update invoice
            $invoice->amount_paid += $request->amount;
            $invoice->balance_due = $invoice->total_amount - $invoice->amount_paid;

            if ($invoice->balance_due <= 0) {
                $invoice->payment_status = 'paid';
            } else {
                $invoice->payment_status = 'partial';
            }

            $invoice->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'data' => [
                    'payment' => $payment,
                    'transaction_id' => $transactionId
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function refundPayment(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'refund_amount' => 'required|numeric|min:0.01|max:' . $payment->amount,
            'refund_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        // Check permissions - only vendor or admin can issue refunds
        if ($user->isVendor() && $payment->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to refund this payment'
            ], 403);
        }

        DB::beginTransaction();

        try {
            // Create refund record
            $refund = Payment::create([
                'payment_reference' => 'REF' . $payment->payment_reference,
                'invoice_id' => $payment->invoice_id,
                'order_id' => $payment->order_id,
                'buyer_id' => $payment->buyer_id,
                'vendor_id' => $payment->vendor_id,
                'payment_method' => $payment->payment_method,
                'payment_gateway' => $payment->payment_gateway,
                'transaction_id' => 'REF_' . $payment->transaction_id,
                'amount' => -$request->refund_amount, // Negative amount for refund
                'payment_date' => now(),
                'payment_status' => 'refunded',
                'payment_notes' => 'Refund: ' . $request->refund_reason,
            ]);

            // Update original payment status
            $payment->payment_status = 'refunded';
            $payment->save();

            // Update invoice
            $invoice = $payment->invoice;
            $invoice->amount_paid -= $request->refund_amount;
            $invoice->balance_due = $invoice->total_amount - $invoice->amount_paid;
            $invoice->payment_status = $invoice->balance_due > 0 ? 'partial' : 'paid';
            $invoice->save();

            // Update order
            if ($invoice->order) {
                $invoice->order->payment_status = $invoice->payment_status === 'paid' ? 'paid' : 'partially_paid';
                $invoice->order->save();
            }

            // Update buyer credit if payment was via credit
            if ($payment->payment_method === 'credit') {
                $buyer = $invoice->buyer;
                $buyer->credit_used -= $request->refund_amount;
                $buyer->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Refund processed successfully',
                'data' => $refund
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to process refund: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPaymentStats(Request $request)
    {
        $user = $request->user();

        if ($user->isBuyer()) {
            $query = Payment::where('buyer_id', $user->buyer->id);
        } elseif ($user->isVendor()) {
            $query = Payment::where('vendor_id', $user->vendor->id);
        } else {
            $query = Payment::query();
        }

        $completedPayments = $query->clone()->where('payment_status', 'completed');
        $refundedPayments = $query->clone()->where('payment_status', 'refunded');

        $stats = [
            'total_payments' => $query->clone()->count(),
            'completed_payments' => $completedPayments->count(),
            'refunded_payments' => $refundedPayments->count(),
            'total_amount' => $completedPayments->sum('amount'),
            'refunded_amount' => abs($refundedPayments->sum('amount')),
            'net_amount' => $completedPayments->sum('amount') - abs($refundedPayments->sum('amount')),
        ];

        // Payment method breakdown
        $methodBreakdown = $completedPayments
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'method_breakdown' => $methodBreakdown
            ]
        ]);
    }

    public function downloadReceipt($id)
    {
        $payment = Payment::with(['invoice.order', 'buyer.user', 'vendor.user'])
            ->findOrFail($id);

        // Here you would generate PDF receipt
        // For now, return payment data
        return response()->json([
            'success' => true,
            'data' => $payment,
            'message' => 'Receipt PDF generation would be implemented here'
        ]);
    }

    private function generatePaymentReference()
    {
        return 'PAY' . date('YmdHis') . rand(1000, 9999);
    }
}
