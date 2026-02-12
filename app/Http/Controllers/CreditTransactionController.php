<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\Buyer;
use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CreditTransactionController extends Controller
{
    public function index(Request $request, $buyerId = null)
    {
        $user = $request->user();
        
        if ($buyerId) {
            $buyer = Buyer::findOrFail($buyerId);
            
            // Check permissions
            if ($user->isBuyer() && $buyer->id !== $user->buyer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view these credit transactions'
                ], 403);
            }
            
            $query = $buyer->creditTransactions();
        } elseif ($user->isBuyer()) {
            $query = $user->buyer->creditTransactions();
        } else {
            $query = CreditTransaction::query();
        }

        $query->with(['buyer.user', 'order', 'invoice', 'createdBy']);

        // Filter by transaction type
        if ($request->has('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        // Filter by amount range
        if ($request->has('min_amount')) {
            $query->where('amount', '>=', $request->min_amount);
        }

        if ($request->has('max_amount')) {
            $query->where('amount', '<=', $request->max_amount);
        }

        $perPage = $request->get('per_page', 20);
        $transactions = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    public function show($id)
    {
        $transaction = CreditTransaction::with([
            'buyer.user', 
            'order', 
            'invoice',
            'createdBy'
        ])->findOrFail($id);
        
        // Check permissions
        $user = request()->user();
        if ($user->isBuyer() && $transaction->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this transaction'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $transaction
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        // Only admin can manually create credit transactions
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can create credit transactions'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'buyer_id' => 'required|exists:buyers,id',
            'transaction_type' => 'required|in:credit_purchase,payment,adjustment,refund',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
            'order_id' => 'nullable|exists:orders,id',
            'invoice_id' => 'nullable|exists:invoices,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $buyer = Buyer::findOrFail($request->buyer_id);

        // Validate order/invoice belongs to buyer
        if ($request->has('order_id')) {
            $order = Order::find($request->order_id);
            if ($order->buyer_id !== $buyer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order does not belong to this buyer'
                ], 400);
            }
        }

        if ($request->has('invoice_id')) {
            $invoice = Invoice::find($request->invoice_id);
            if ($invoice->buyer_id !== $buyer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invoice does not belong to this buyer'
                ], 400);
            }
        }

        DB::beginTransaction();

        try {
            // Calculate balance before and after
            $balanceBefore = $buyer->credit_used;
            
            // Update buyer credit based on transaction type
            switch ($request->transaction_type) {
                case 'credit_purchase':
                case 'refund': // Refund increases credit used (negative amount)
                    $balanceAfter = $balanceBefore + $request->amount;
                    $buyer->credit_used = $balanceAfter;
                    break;
                case 'payment':
                case 'adjustment': // Payment/adjustment decreases credit used
                    $balanceAfter = $balanceBefore - $request->amount;
                    if ($balanceAfter < 0) $balanceAfter = 0;
                    $buyer->credit_used = $balanceAfter;
                    break;
            }

            // Check if credit exceeds limit
            if ($buyer->credit_used > $buyer->credit_limit) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction would exceed credit limit'
                ], 400);
            }

            $buyer->save();

            // Create transaction record
            $transaction = CreditTransaction::create([
                'buyer_id' => $buyer->id,
                'order_id' => $request->order_id,
                'invoice_id' => $request->invoice_id,
                'transaction_type' => $request->transaction_type,
                'amount' => $request->amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'transaction_date' => $request->transaction_date,
                'notes' => $request->notes,
                'created_by' => $user->id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Credit transaction recorded successfully',
                'data' => $transaction->load(['buyer.user', 'order', 'invoice', 'createdBy'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to record credit transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCurrentCredit(Request $request, $buyerId = null)
    {
        if ($buyerId) {
            $buyer = Buyer::findOrFail($buyerId);
        } elseif ($request->user()->isBuyer()) {
            $buyer = $request->user()->buyer;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Buyer not specified'
            ], 400);
        }

        $creditInfo = [
            'buyer_id' => $buyer->id,
            'buyer_name' => $buyer->business_name,
            'credit_limit' => $buyer->credit_limit,
            'credit_used' => $buyer->credit_used,
            'credit_available' => $buyer->credit_limit - $buyer->credit_used,
            'credit_utilization_percentage' => $buyer->credit_limit > 0 
                ? round(($buyer->credit_used / $buyer->credit_limit) * 100, 2) 
                : 0,
            'credit_days' => $buyer->credit_days,
            'last_transaction_date' => $buyer->creditTransactions()->latest()->value('transaction_date'),
        ];

        return response()->json([
            'success' => true,
            'data' => $creditInfo
        ]);
    }

    public function getTransactionSummary(Request $request, $buyerId = null)
    {
        $user = $request->user();
        
        if ($buyerId) {
            $buyer = Buyer::findOrFail($buyerId);
            
            // Check permissions
            if ($user->isBuyer() && $buyer->id !== $user->buyer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view transaction summary'
                ], 403);
            }
            
            $query = $buyer->creditTransactions();
        } elseif ($user->isBuyer()) {
            $query = $user->buyer->creditTransactions();
        } else {
            $query = CreditTransaction::query();
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->fails()], 422);
        }

        $summary = $query->whereBetween('transaction_date', [$request->start_date, $request->end_date])
            ->select(
                'transaction_type',
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('transaction_type')
            ->get();

        $totalTransactions = $summary->sum('transaction_count');
        $totalAmount = $summary->sum('total_amount');

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => $summary,
                'total_transactions' => $totalTransactions,
                'total_amount' => $totalAmount,
                'period' => [
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                ]
            ]
        ]);
    }

    public function adjustCreditLimit(Request $request, $buyerId)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can adjust credit limits'
            ], 403);
        }

        $buyer = Buyer::findOrFail($buyerId);

        $validator = Validator::make($request->all(), [
            'new_credit_limit' => 'required|numeric|min:0',
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $oldLimit = $buyer->credit_limit;
        $newLimit = $request->new_credit_limit;

        // Check if new limit is less than current credit used
        if ($newLimit < $buyer->credit_used) {
            return response()->json([
                'success' => false,
                'message' => 'New credit limit cannot be less than current credit used'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $buyer->credit_limit = $newLimit;
            $buyer->save();

            // Record adjustment transaction
            $transaction = CreditTransaction::create([
                'buyer_id' => $buyer->id,
                'transaction_type' => 'adjustment',
                'amount' => $newLimit - $oldLimit,
                'balance_before' => $buyer->credit_used,
                'balance_after' => $buyer->credit_used,
                'transaction_date' => now(),
                'notes' => "Credit limit adjusted from {$oldLimit} to {$newLimit}. Reason: {$request->reason}",
                'created_by' => $user->id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Credit limit adjusted successfully',
                'data' => [
                    'buyer' => $buyer->fresh(),
                    'transaction' => $transaction
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to adjust credit limit: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getOverdueCredit(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can view overdue credit'
            ], 403);
        }

        // Find buyers with credit used and check for overdue invoices
        $overdueBuyers = Buyer::where('credit_used', '>', 0)
            ->with(['user', 'invoices' => function($query) {
                $query->where('payment_status', '!=', 'paid')
                      ->where('due_date', '<', now())
                      ->where('balance_due', '>', 0);
            }])
            ->get()
            ->map(function ($buyer) {
                $overdueInvoices = $buyer->invoices;
                $totalOverdue = $overdueInvoices->sum('balance_due');
                
                return [
                    'buyer_id' => $buyer->id,
                    'buyer_name' => $buyer->business_name,
                    'credit_limit' => $buyer->credit_limit,
                    'credit_used' => $buyer->credit_used,
                    'credit_available' => $buyer->credit_limit - $buyer->credit_used,
                    'overdue_invoices_count' => $overdueInvoices->count(),
                    'total_overdue_amount' => $totalOverdue,
                    'oldest_overdue_date' => $overdueInvoices->min('due_date'),
                    'contact_person' => $buyer->contact_person,
                    'contact_phone' => $buyer->user->phone,
                ];
            })
            ->where('total_overdue_amount', '>', 0)
            ->sortByDesc('total_overdue_amount')
            ->values();

        $summary = [
            'total_overdue_buyers' => $overdueBuyers->count(),
            'total_overdue_amount' => $overdueBuyers->sum('total_overdue_amount'),
            'average_overdue_per_buyer' => $overdueBuyers->avg('total_overdue_amount'),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => $summary,
                'overdue_buyers' => $overdueBuyers
            ]
        ]);
    }

    public function exportStatement(Request $request, $buyerId)
    {
        $buyer = Buyer::findOrFail($buyerId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $buyer->id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to export this statement'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:csv,pdf',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->fails()], 422);
        }

        $transactions = $buyer->creditTransactions()
            ->whereBetween('transaction_date', [$request->start_date, $request->end_date])
            ->with(['order', 'invoice', 'createdBy'])
            ->orderBy('transaction_date', 'asc')
            ->get()
            ->map(function ($transaction) {
                return [
                    'Date' => $transaction->transaction_date->format('Y-m-d'),
                    'Type' => $this->formatTransactionType($transaction->transaction_type),
                    'Description' => $transaction->notes ?? $this->getTransactionDescription($transaction),
                    'Reference' => $this->getTransactionReference($transaction),
                    'Debit' => in_array($transaction->transaction_type, ['credit_purchase', 'refund']) 
                        ? $transaction->amount 
                        : 0,
                    'Credit' => in_array($transaction->transaction_type, ['payment', 'adjustment']) 
                        ? $transaction->amount 
                        : 0,
                    'Balance' => $transaction->balance_after,
                ];
            });

        $openingBalance = $buyer->creditTransactions()
            ->where('transaction_date', '<', $request->start_date)
            ->latest('transaction_date')
            ->value('balance_after') ?? 0;

        $closingBalance = $buyer->creditTransactions()
            ->where('transaction_date', '<=', $request->end_date)
            ->latest('transaction_date')
            ->value('balance_after') ?? 0;

        $statementData = [
            'buyer_info' => [
                'Name' => $buyer->business_name,
                'Contact Person' => $buyer->contact_person,
                'GST Number' => $buyer->gst_number,
                'Credit Limit' => $buyer->credit_limit,
            ],
            'statement_period' => [
                'from' => $request->start_date,
                'to' => $request->end_date,
                'generated_on' => now()->format('Y-m-d H:i:s'),
            ],
            'summary' => [
                'opening_balance' => $openingBalance,
                'total_debit' => $transactions->sum('Debit'),
                'total_credit' => $transactions->sum('Credit'),
                'closing_balance' => $closingBalance,
                'total_transactions' => $transactions->count(),
            ],
            'transactions' => $transactions,
        ];

        return response()->json([
            'success' => true,
            'data' => $statementData,
            'message' => 'Statement export data ready. In production, this would generate ' . strtoupper($request->format) . ' file.'
        ]);
    }

    private function formatTransactionType($type)
    {
        $types = [
            'credit_purchase' => 'Credit Purchase',
            'payment' => 'Payment',
            'adjustment' => 'Adjustment',
            'refund' => 'Refund',
        ];
        
        return $types[$type] ?? $type;
    }

    private function getTransactionDescription($transaction)
    {
        if ($transaction->order) {
            return "Order #{$transaction->order->order_number}";
        }
        
        if ($transaction->invoice) {
            return "Invoice #{$transaction->invoice->invoice_number}";
        }
        
        return ucfirst(str_replace('_', ' ', $transaction->transaction_type));
    }

    private function getTransactionReference($transaction)
    {
        if ($transaction->order) {
            return $transaction->order->order_number;
        }
        
        if ($transaction->invoice) {
            return $transaction->invoice->invoice_number;
        }
        
        return '-';
    }

    public function bulkAdjustment(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can perform bulk adjustments'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'adjustments' => 'required|array',
            'adjustments.*.buyer_id' => 'required|exists:buyers,id',
            'adjustments.*.amount' => 'required|numeric',
            'adjustments.*.type' => 'required|in:add,subtract',
            'adjustments.*.reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $results = [];
        $successCount = 0;
        $failedCount = 0;

        foreach ($request->adjustments as $adjustment) {
            try {
                $buyer = Buyer::find($adjustment['buyer_id']);
                
                if (!$buyer) {
                    $results[] = [
                        'buyer_id' => $adjustment['buyer_id'],
                        'success' => false,
                        'message' => 'Buyer not found'
                    ];
                    $failedCount++;
                    continue;
                }

                $oldCreditUsed = $buyer->credit_used;
                
                if ($adjustment['type'] === 'add') {
                    $newCreditUsed = $oldCreditUsed + $adjustment['amount'];
                } else {
                    $newCreditUsed = $oldCreditUsed - $adjustment['amount'];
                    if ($newCreditUsed < 0) $newCreditUsed = 0;
                }

                // Check credit limit
                if ($newCreditUsed > $buyer->credit_limit) {
                    $results[] = [
                        'buyer_id' => $buyer->id,
                        'buyer_name' => $buyer->business_name,
                        'success' => false,
                        'message' => 'Adjustment would exceed credit limit'
                    ];
                    $failedCount++;
                    continue;
                }

                $buyer->credit_used = $newCreditUsed;
                $buyer->save();

                // Record transaction
                $transactionType = $adjustment['type'] === 'add' ? 'adjustment' : 'refund';
                $transaction = CreditTransaction::create([
                    'buyer_id' => $buyer->id,
                    'transaction_type' => $transactionType,
                    'amount' => $adjustment['amount'],
                    'balance_before' => $oldCreditUsed,
                    'balance_after' => $newCreditUsed,
                    'transaction_date' => now(),
                    'notes' => $adjustment['reason'],
                    'created_by' => $user->id,
                ]);

                $results[] = [
                    'buyer_id' => $buyer->id,
                    'buyer_name' => $buyer->business_name,
                    'success' => true,
                    'message' => 'Adjustment successful',
                    'old_credit_used' => $oldCreditUsed,
                    'new_credit_used' => $newCreditUsed,
                    'transaction_id' => $transaction->id,
                ];
                $successCount++;

            } catch (\Exception $e) {
                $results[] = [
                    'buyer_id' => $adjustment['buyer_id'],
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ];
                $failedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Bulk adjustment completed. Success: {$successCount}, Failed: {$failedCount}",
            'success_count' => $successCount,
            'failed_count' => $failedCount,
            'results' => $results
        ]);
    }
}