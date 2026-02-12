<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OrderStatusHistoryController extends Controller
{
    public function index(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $order->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order history'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order history'
            ], 403);
        }

        $history = $order->statusHistory()
            ->with('changedBy')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    public function show($id)
    {
        $history = OrderStatusHistory::with(['order', 'changedBy'])->findOrFail($id);
        $user = request()->user();

        // Check permissions
        $order = $history->order;
        if ($user->isBuyer() && $order->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this history'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this history'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    public function store(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        // Check permissions - only vendor or admin can add status history
        if ($user->isBuyer()) {
            return response()->json([
                'success' => false,
                'message' => 'Buyers cannot add status history'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to add status history for this order'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:draft,placed,confirmed,processing,dispatched,delivered,cancelled,returned',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $history = OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $request->status,
            'notes' => $request->notes,
            'changed_by' => $user->id,
        ]);

        // Update order status if different from current
        if ($order->order_status !== $request->status) {
            $order->order_status = $request->status;
            $order->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Status history added successfully',
            'data' => $history->load('changedBy')
        ], 201);
    }

    public function getLatestStatus(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $order->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order status'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order status'
            ], 403);
        }

        $latestStatus = $order->statusHistory()
            ->with('changedBy')
            ->latest()
            ->first();

        if (!$latestStatus) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'No status history found'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $latestStatus
        ]);
    }

    public function getTimeline(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $order->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order timeline'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order timeline'
            ], 403);
        }

        $timeline = $order->statusHistory()
            ->with('changedBy')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($history) {
                return [
                    'id' => $history->id,
                    'status' => $history->status,
                    'notes' => $history->notes,
                    'changed_by' => $history->changedBy ? $history->changedBy->name : 'System',
                    'changed_at' => $history->created_at->format('Y-m-d H:i:s'),
                    'time_ago' => $history->created_at->diffForHumans(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $timeline
        ]);
    }

    public function getStatusSummary(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $order->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order status'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view order status'
            ], 403);
        }

        $currentStatus = $order->order_status;
        $statusHistory = $order->statusHistory()->count();
        $lastUpdated = $order->statusHistory()->latest()->first();

        $summary = [
            'current_status' => $currentStatus,
            'status_history_count' => $statusHistory,
            'last_updated' => $lastUpdated ? [
                'status' => $lastUpdated->status,
                'changed_by' => $lastUpdated->changedBy ? $lastUpdated->changedBy->name : 'System',
                'changed_at' => $lastUpdated->created_at->format('Y-m-d H:i:s'),
                'notes' => $lastUpdated->notes,
            ] : null,
            'expected_delivery_date' => $order->expected_delivery_date,
            'actual_delivery_date' => $order->actual_delivery_date,
            'is_delayed' => $order->expected_delivery_date && 
                          now()->gt($order->expected_delivery_date) && 
                          $order->order_status !== 'delivered',
        ];

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    public function getStatusChangeStats(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view status change stats'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->fails()], 422);
        }

        $stats = OrderStatusHistory::whereBetween('created_at', [$request->start_date, $request->end_date])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->orderBy('count', 'desc')
            ->get();

        $totalChanges = $stats->sum('count');

        return response()->json([
            'success' => true,
            'data' => [
                'total_changes' => $totalChanges,
                'stats' => $stats,
                'period' => [
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                ]
            ]
        ]);
    }

    public function exportHistory(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $order->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to export order history'
            ], 403);
        }

        if ($user->isVendor() && $order->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to export order history'
            ], 403);
        }

        $history = $order->statusHistory()
            ->with('changedBy')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($record) {
                return [
                    'Status' => $record->status,
                    'Notes' => $record->notes,
                    'Changed By' => $record->changedBy ? $record->changedBy->name : 'System',
                    'Changed At' => $record->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'order_number' => $order->order_number,
                'history' => $history,
                'exported_at' => now()->format('Y-m-d H:i:s'),
                'total_records' => $history->count(),
            ],
            'message' => 'Export data ready. In production, this would generate CSV/PDF.'
        ]);
    }
}