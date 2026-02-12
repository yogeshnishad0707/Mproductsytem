<?php

namespace App\Http\Controllers;

use App\Models\IntegrationLog;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class IntegrationLogController extends Controller
{
    public function index(Request $request, $vendorId = null)
    {
        $user = $request->user();
        
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
            
            // Check permissions
            if ($user->isVendor() && $vendor->id !== $user->vendor->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view these logs'
                ], 403);
            }
            
            $query = $vendor->integrationLogs();
        } elseif ($user->isVendor()) {
            $query = $user->vendor->integrationLogs();
        } else {
            $query = IntegrationLog::query();
        }

        $query->with('vendor.user');

        // Filter by integration type
        if ($request->has('integration_type')) {
            $query->where('integration_type', $request->integration_type);
        }

        // Filter by operation type
        if ($request->has('operation_type')) {
            $query->where('operation_type', $request->operation_type);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by entity
        if ($request->has('entity_type') && $request->has('entity_id')) {
            $query->where('entity_type', $request->entity_type)
                  ->where('entity_id', $request->entity_id);
        }

        $perPage = $request->get('per_page', 20);
        $logs = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    public function show($id)
    {
        $log = IntegrationLog::with('vendor.user')->findOrFail($id);
        
        // Check permissions
        $user = request()->user();
        if ($user->isVendor() && $log->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this log'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $log
        ]);
    }

    public function getFailedLogs(Request $request, $vendorId = null)
    {
        $user = $request->user();
        
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
            
            // Check permissions
            if ($user->isVendor() && $vendor->id !== $user->vendor->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view these logs'
                ], 403);
            }
            
            $query = $vendor->integrationLogs();
        } elseif ($user->isVendor()) {
            $query = $user->vendor->integrationLogs();
        } else {
            $query = IntegrationLog::query();
        }

        $failedLogs = $query->where('status', 'failed')
            ->with('vendor.user')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $failedLogs
        ]);
    }

    public function getRecentLogs(Request $request, $vendorId = null)
    {
        $user = $request->user();
        
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
            
            // Check permissions
            if ($user->isVendor() && $vendor->id !== $user->vendor->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view these logs'
                ], 403);
            }
            
            $query = $vendor->integrationLogs();
        } elseif ($user->isVendor()) {
            $query = $user->vendor->integrationLogs();
        } else {
            $query = IntegrationLog::query();
        }

        $recentLogs = $query->with('vendor.user')
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recentLogs
        ]);
    }

    public function getLogStats(Request $request, $vendorId = null)
    {
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
        } elseif ($request->user()->isVendor()) {
            $vendor = $request->user()->vendor;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Vendor not specified'
            ], 400);
        }

        $stats = [
            'total_logs' => $vendor->integrationLogs()->count(),
            'successful_logs' => $vendor->integrationLogs()->where('status', 'success')->count(),
            'failed_logs' => $vendor->integrationLogs()->where('status', 'failed')->count(),
            'pending_logs' => $vendor->integrationLogs()->where('status', 'pending')->count(),
            'today_logs' => $vendor->integrationLogs()->whereDate('created_at', today())->count(),
            'last_7_days_logs' => $vendor->integrationLogs()->where('created_at', '>=', now()->subDays(7))->count(),
            'last_30_days_logs' => $vendor->integrationLogs()->where('created_at', '>=', now()->subDays(30))->count(),
        ];

        // Operation type breakdown
        $operationStats = $vendor->integrationLogs()
            ->select('operation_type', DB::raw('COUNT(*) as count'))
            ->groupBy('operation_type')
            ->orderBy('count', 'desc')
            ->get();

        // Status trend (last 7 days)
        $trendData = $vendor->integrationLogs()
            ->selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($dayLogs) {
                return [
                    'success' => $dayLogs->where('status', 'success')->sum('count'),
                    'failed' => $dayLogs->where('status', 'failed')->sum('count'),
                    'pending' => $dayLogs->where('status', 'pending')->sum('count'),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'operation_stats' => $operationStats,
                'trend_data' => $trendData
            ]
        ]);
    }

    public function retryFailedLog(Request $request, $id)
    {
        $log = IntegrationLog::with('vendor')->findOrFail($id);
        $user = $request->user();

        // Check permissions
        if ($user->isVendor() && $log->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to retry this log'
            ], 403);
        }

        if ($log->status !== 'failed') {
            return response()->json([
                'success' => false,
                'message' => 'Only failed logs can be retried'
            ], 400);
        }

        // Check retry count
        if ($log->retry_count >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum retry attempts reached'
            ], 400);
        }

        // Increment retry count
        $log->retry_count++;
        $log->status = 'pending';
        $log->save();

        // Here you would trigger the actual retry logic
        // For now, just update the log
        $log->update([
            'status' => 'success', // Simulate success
            'response_data' => array_merge($log->response_data ?? [], ['retried' => true, 'retry_count' => $log->retry_count]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Log retry initiated successfully',
            'data' => $log->fresh()
        ]);
    }

    public function clearOldLogs(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can clear logs'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'days_old' => 'required|integer|min:1|max:365',
            'vendor_id' => 'nullable|exists:vendors,id',
            'status' => 'nullable|in:success,failed,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = IntegrationLog::where('created_at', '<', now()->subDays($request->days_old));

        if ($request->has('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $deletedCount = $query->count();
        $query->delete();

        return response()->json([
            'success' => true,
            'message' => "Cleared {$deletedCount} logs older than {$request->days_old} days",
            'deleted_count' => $deletedCount
        ]);
    }

    public function exportLogs(Request $request, $vendorId = null)
    {
        $user = $request->user();
        
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
            
            // Check permissions
            if ($user->isVendor() && $vendor->id !== $user->vendor->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to export these logs'
                ], 403);
            }
            
            $query = $vendor->integrationLogs();
        } elseif ($user->isVendor()) {
            $query = $user->vendor->integrationLogs();
        } else {
            $query = IntegrationLog::query();
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:csv,json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $logs = $query->whereBetween('created_at', [$request->start_date, $request->end_date])
            ->with('vendor.user')
            ->get()
            ->map(function ($log) {
                return [
                    'ID' => $log->id,
                    'Vendor' => $log->vendor->business_name ?? 'N/A',
                    'Integration Type' => $log->integration_type,
                    'Operation Type' => $log->operation_type,
                    'Entity Type' => $log->entity_type,
                    'Entity ID' => $log->entity_id,
                    'Status' => $log->status,
                    'Retry Count' => $log->retry_count,
                    'Error Message' => $log->error_message,
                    'Created At' => $log->created_at->format('Y-m-d H:i:s'),
                ];
            });

        $exportData = [
            'total_logs' => $logs->count(),
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
            'exported_at' => now()->format('Y-m-d H:i:s'),
            'logs' => $logs,
        ];

        return response()->json([
            'success' => true,
            'data' => $exportData,
            'message' => 'Export data ready. In production, this would generate ' . strtoupper($request->format) . ' file.'
        ]);
    }

    public function searchLogs(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can search all logs'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'search' => 'required|string|min:2',
            'search_in' => 'required|in:all,error_message,entity_id,operation_type',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $search = $request->search;
        $query = IntegrationLog::with('vendor.user');

        switch ($request->search_in) {
            case 'error_message':
                $query->where('error_message', 'like', "%{$search}%");
                break;
            case 'entity_id':
                $query->where('entity_id', $search);
                break;
            case 'operation_type':
                $query->where('operation_type', 'like', "%{$search}%");
                break;
            case 'all':
                $query->where(function ($q) use ($search) {
                    $q->where('error_message', 'like', "%{$search}%")
                      ->orWhere('entity_id', 'like', "%{$search}%")
                      ->orWhere('operation_type', 'like', "%{$search}%")
                      ->orWhere('integration_type', 'like', "%{$search}%")
                      ->orWhereHas('vendor', function ($vendorQuery) use ($search) {
                          $vendorQuery->where('business_name', 'like', "%{$search}%");
                      });
                });
                break;
        }

        $logs = $query->latest()->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs,
            'search_info' => [
                'term' => $search,
                'search_in' => $request->search_in,
                'results' => $logs->total(),
            ]
        ]);
    }
}