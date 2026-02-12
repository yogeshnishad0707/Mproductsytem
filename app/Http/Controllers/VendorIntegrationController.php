<?php

namespace App\Http\Controllers;

use App\Models\VendorIntegration;
use App\Models\Vendor;
use App\Models\IntegrationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VendorIntegrationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isVendor()) {
            $query = VendorIntegration::where('vendor_id', $user->vendor->id);
        } else {
            $query = VendorIntegration::query();
        }

        $query->with(['vendor.user']);

        // Filter by software
        if ($request->has('accounting_software')) {
            $query->where('accounting_software', $request->accounting_software);
        }

        // Filter by sync status
        if ($request->has('sync_status')) {
            $query->where('sync_status', $request->sync_status);
        }

        $integrations = $query->get();

        return response()->json([
            'success' => true,
            'data' => $integrations
        ]);
    }

    public function show($id)
    {
        $integration = VendorIntegration::with(['vendor.user', 'integrationLogs'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $integration
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user->isVendor() || !$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Only vendors can create integrations'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'accounting_software' => 'required|in:tally,sap,oracle,custom_erp,busy,other,none',
            'integration_method' => 'required|in:api,xml,json,excel,manual',
            'api_endpoint' => 'nullable|required_if:integration_method,api|url',
            'api_key' => 'nullable|required_if:integration_method,api|string',
            'api_secret' => 'nullable|required_if:integration_method,api|string',
            'tally_company_name' => 'nullable|required_if:accounting_software,tally|string',
            'erp_name' => 'nullable|string|max:100',
            'sync_frequency' => 'required|in:realtime,hourly,daily,manual',
            'auto_create_sales_orders' => 'boolean',
            'auto_generate_invoices' => 'boolean',
            'settings' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if vendor already has integration
        $existing = VendorIntegration::where('vendor_id', $user->vendor->id)->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor already has an integration configured'
            ], 400);
        }

        $data = $request->all();
        $data['vendor_id'] = $user->vendor->id;
        $data['sync_status'] = 'active';

        $integration = VendorIntegration::create($data);

        // Log integration creation
        IntegrationLog::create([
            'vendor_id' => $user->vendor->id,
            'integration_type' => 'erp',
            'operation_type' => 'setup',
            'entity_id' => $integration->id,
            'entity_type' => 'vendor_integration',
            'request_data' => ['action' => 'create'],
            'response_data' => ['status' => 'success', 'integration_id' => $integration->id],
            'status' => 'success',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Integration configured successfully',
            'data' => $integration
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $integration = VendorIntegration::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $integration->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this integration'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'accounting_software' => 'sometimes|required|in:tally,sap,oracle,custom_erp,busy,other,none',
            'integration_method' => 'sometimes|required|in:api,xml,json,excel,manual',
            'api_endpoint' => 'nullable|required_if:integration_method,api|url',
            'api_key' => 'nullable|required_if:integration_method,api|string',
            'api_secret' => 'nullable|required_if:integration_method,api|string',
            'tally_company_name' => 'nullable|required_if:accounting_software,tally|string',
            'erp_name' => 'nullable|string|max:100',
            'sync_frequency' => 'sometimes|required|in:realtime,hourly,daily,manual',
            'sync_status' => 'sometimes|required|in:active,inactive,failed',
            'auto_create_sales_orders' => 'boolean',
            'auto_generate_invoices' => 'boolean',
            'settings' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $oldData = $integration->toArray();
        $integration->update($request->all());

        // Log integration update
        IntegrationLog::create([
            'vendor_id' => $integration->vendor_id,
            'integration_type' => 'erp',
            'operation_type' => 'update',
            'entity_id' => $integration->id,
            'entity_type' => 'vendor_integration',
            'request_data' => $request->all(),
            'response_data' => ['status' => 'success'],
            'status' => 'success',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Integration updated successfully',
            'data' => $integration->fresh()
        ]);
    }

    public function destroy($id, Request $request)
    {
        $integration = VendorIntegration::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $integration->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this integration'
            ], 403);
        }

        // Log integration deletion
        IntegrationLog::create([
            'vendor_id' => $integration->vendor_id,
            'integration_type' => 'erp',
            'operation_type' => 'delete',
            'entity_id' => $integration->id,
            'entity_type' => 'vendor_integration',
            'request_data' => ['action' => 'delete'],
            'response_data' => ['status' => 'success'],
            'status' => 'success',
        ]);

        $integration->delete();

        return response()->json([
            'success' => true,
            'message' => 'Integration removed successfully'
        ]);
    }

    public function testConnection(Request $request, $id)
    {
        $integration = VendorIntegration::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $integration->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to test this integration'
            ], 403);
        }

        // Test connection based on integration method
        $isConnected = $this->testIntegrationConnection($integration);

        // Log test result
        IntegrationLog::create([
            'vendor_id' => $integration->vendor_id,
            'integration_type' => 'erp',
            'operation_type' => 'test_connection',
            'entity_id' => $integration->id,
            'entity_type' => 'vendor_integration',
            'request_data' => ['action' => 'test_connection'],
            'response_data' => ['connected' => $isConnected],
            'status' => $isConnected ? 'success' : 'failed',
            'error_message' => $isConnected ? null : 'Connection test failed',
        ]);

        if ($isConnected) {
            $integration->update(['sync_status' => 'active']);

            return response()->json([
                'success' => true,
                'message' => 'Connection test successful',
                'connected' => true
            ]);
        } else {
            $integration->update(['sync_status' => 'failed']);

            return response()->json([
                'success' => false,
                'message' => 'Connection test failed',
                'connected' => false
            ], 400);
        }
    }

    public function syncOrders(Request $request, $id)
    {
        $integration = VendorIntegration::with('vendor')->findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $integration->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to sync this integration'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'order_ids' => 'nullable|array',
            'order_ids.*' => 'exists:orders,id',
            'force_sync' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get orders to sync
        $query = $integration->vendor->orders()
            ->where('integration_status', 'pending');

        if ($request->has('order_ids')) {
            $query->whereIn('id', $request->order_ids);
        }

        $orders = $query->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No orders to sync',
                'synced_count' => 0
            ]);
        }

        $successCount = 0;
        $failedCount = 0;

        foreach ($orders as $order) {
            $synced = $this->syncOrderToERP($integration, $order);

            if ($synced) {
                $order->update(['integration_status' => 'synced']);
                $successCount++;
            } else {
                $order->update(['integration_status' => 'failed']);
                $failedCount++;
            }

            // Log sync attempt
            IntegrationLog::create([
                'vendor_id' => $integration->vendor_id,
                'integration_type' => 'erp',
                'operation_type' => 'order_sync',
                'entity_id' => $order->id,
                'entity_type' => 'order',
                'request_data' => ['order_id' => $order->id],
                'response_data' => ['synced' => $synced],
                'status' => $synced ? 'success' : 'failed',
                'error_message' => $synced ? null : 'Failed to sync order',
            ]);
        }

        $integration->update(['last_sync_time' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Sync completed',
            'data' => [
                'total_orders' => $orders->count(),
                'successful' => $successCount,
                'failed' => $failedCount,
                'last_sync_time' => $integration->last_sync_time
            ]
        ]);
    }

    public function getSyncLogs(Request $request, $id)
    {
        $integration = VendorIntegration::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $integration->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view these logs'
            ], 403);
        }

        $logs = IntegrationLog::where('vendor_id', $integration->vendor_id)
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    public function getIntegrationStats(Request $request, $id)
    {
        $integration = VendorIntegration::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $integration->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view these stats'
            ], 403);
        }

        $stats = [
            'total_sync_attempts' => IntegrationLog::where('vendor_id', $integration->vendor_id)->count(),
            'successful_syncs' => IntegrationLog::where('vendor_id', $integration->vendor_id)
                ->where('status', 'success')->count(),
            'failed_syncs' => IntegrationLog::where('vendor_id', $integration->vendor_id)
                ->where('status', 'failed')->count(),
            'pending_orders' => $integration->vendor->orders()
                ->where('integration_status', 'pending')->count(),
            'synced_orders' => $integration->vendor->orders()
                ->where('integration_status', 'synced')->count(),
            'failed_orders' => $integration->vendor->orders()
                ->where('integration_status', 'failed')->count(),
            'last_successful_sync' => IntegrationLog::where('vendor_id', $integration->vendor_id)
                ->where('status', 'success')
                ->latest()
                ->value('created_at'),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    private function testIntegrationConnection($integration)
    {
        // Implement actual connection test based on integration type
        switch ($integration->accounting_software) {
            case 'tally':
                return $this->testTallyConnection($integration);
            case 'api':
                return $this->testApiConnection($integration);
            default:
                return true; // For manual/none, always return true
        }
    }

    private function testTallyConnection($integration)
    {
        // Implement Tally connection test
        // This would typically involve XML/HTTP requests to Tally
        return true; // Simulate success
    }

    private function testApiConnection($integration)
    {
        // Implement API connection test
        if (!$integration->api_endpoint || !$integration->api_key) {
            return false;
        }

        // Make a test API call
        try {
            // Use Guzzle or similar to test connection
            return true; // Simulate success
        } catch (\Exception $e) {
            return false;
        }
    }

    private function syncOrderToERP($integration, $order)
    {
        // Implement order sync based on integration type
        switch ($integration->accounting_software) {
            case 'tally':
                return $this->syncOrderToTally($integration, $order);
            case 'api':
                return $this->syncOrderToApi($integration, $order);
            default:
                return true; // For manual, consider synced
        }
    }

    private function syncOrderToTally($integration, $order)
    {
        // Implement Tally XML export
        // Generate XML and send to Tally
        return true; // Simulate success
    }

    private function syncOrderToApi($integration, $order)
    {
        // Implement API call to external system
        return true; // Simulate success
    }
}
