<?php

namespace App\Http\Controllers;

use App\Models\CommissionSetting;
use App\Models\Vendor;
use App\Models\ProductCategory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommissionSettingController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['role:admin|super_admin']);
    // }

    public function index(Request $request)
    {
        $query = CommissionSetting::with(['vendor.user', 'category', 'product']);

        // Filter by commission type
        if ($request->has('commission_type')) {
            $query->where('commission_type', $request->commission_type);
        }

        // Filter by applicable to
        if ($request->has('applicable_to')) {
            $query->where('applicable_to', $request->applicable_to);
        }

        // Filter by vendor
        if ($request->has('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by product
        if ($request->has('product_master_id')) {
            $query->where('product_master_id', $request->product_master_id);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter by date
        if ($request->has('effective_from')) {
            $query->where('effective_from', '<=', $request->effective_from);
        }

        if ($request->has('effective_to')) {
            $query->where(function ($q) use ($request) {
                $q->where('effective_to', '>=', $request->effective_to)
                    ->orWhereNull('effective_to');
            });
        }

        $perPage = $request->get('per_page', 20);
        $settings = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    public function show($id)
    {
        $setting = CommissionSetting::with(['vendor.user', 'category', 'product'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $setting
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'commission_type' => 'required|in:percentage,fixed',
            'commission_value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'applicable_to' => 'required|in:all,vendor,category,product',
            'vendor_id' => 'nullable|required_if:applicable_to,vendor|exists:vendors,id',
            'category_id' => 'nullable|required_if:applicable_to,category|exists:product_categories,id',
            'product_master_id' => 'nullable|required_if:applicable_to,product|exists:products,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check for overlapping settings
        $overlap = $this->checkOverlappingSettings($request);
        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Overlapping commission setting already exists'
            ], 400);
        }

        $setting = CommissionSetting::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Commission setting created successfully',
            'data' => $setting->load(['vendor.user', 'category', 'product'])
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $setting = CommissionSetting::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'commission_type' => 'sometimes|required|in:percentage,fixed',
            'commission_value' => 'sometimes|required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'effective_from' => 'sometimes|required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check for overlapping settings (excluding current one)
        $overlap = $this->checkOverlappingSettings($request, $setting->id);
        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Overlapping commission setting already exists'
            ], 400);
        }

        $setting->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Commission setting updated successfully',
            'data' => $setting->fresh()->load(['vendor.user', 'category', 'product'])
        ]);
    }

    public function destroy($id)
    {
        $setting = CommissionSetting::findOrFail($id);

        // Check if setting is being used in transactions
        if ($setting->commissionTransactions()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete commission setting with existing transactions'
            ], 400);
        }

        $setting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Commission setting deleted successfully'
        ]);
    }

    public function getApplicableCommission(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required|exists:vendors,id',
            'category_id' => 'nullable|exists:product_categories,id',
            'product_master_id' => 'nullable|exists:products,id',
            'order_value' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendorId = $request->vendor_id;
        $categoryId = $request->category_id;
        $productId = $request->product_master_id;
        $orderValue = $request->order_value;
        $date = $request->date;

        // Try to find the most specific commission setting
        $setting = $this->findApplicableCommissionSetting($vendorId, $categoryId, $productId, $orderValue, $date);

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'No applicable commission setting found'
            ], 404);
        }

        // Calculate commission amount
        $commissionAmount = $this->calculateCommission($setting, $orderValue);

        return response()->json([
            'success' => true,
            'data' => [
                'setting' => $setting,
                'order_value' => $orderValue,
                'commission_amount' => $commissionAmount,
                'commission_percentage' => $setting->commission_type === 'percentage' ? $setting->commission_value : null,
                'commission_fixed' => $setting->commission_type === 'fixed' ? $setting->commission_value : null,
            ]
        ]);
    }

    public function calculateCommissionForOrder(Request $request, $orderId)
    {
        $order = \App\Models\Order::with(['items.vendorProduct.product', 'vendor'])->findOrFail($orderId);

        $totalCommission = 0;
        $itemCommissions = [];

        foreach ($order->items as $item) {
            $vendorId = $order->vendor_id;
            $categoryId = $item->vendorProduct->product->category_id;
            $productId = $item->vendorProduct->product->id;
            $itemValue = $item->total_price;
            $date = $order->created_at->toDateString();

            $setting = $this->findApplicableCommissionSetting($vendorId, $categoryId, $productId, $itemValue, $date);

            if ($setting) {
                $commission = $this->calculateCommission($setting, $itemValue);
                $totalCommission += $commission;

                $itemCommissions[] = [
                    'item_id' => $item->id,
                    'product_name' => $item->product_name,
                    'item_value' => $itemValue,
                    'commission_setting_id' => $setting->id,
                    'commission_type' => $setting->commission_type,
                    'commission_rate' => $setting->commission_value,
                    'commission_amount' => $commission,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'order_value' => $order->final_amount,
                'total_commission' => $totalCommission,
                'item_commissions' => $itemCommissions,
                'commission_percentage_of_order' => $order->final_amount > 0
                    ? round(($totalCommission / $order->final_amount) * 100, 2)
                    : 0,
            ]
        ]);
    }

    public function getCommissionStats(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get commission transactions within date range
        $transactions = \App\Models\CommissionTransaction::whereBetween('created_at', [$request->start_date, $request->end_date])
            ->where('commission_status', 'paid')
            ->with(['order', 'vendor.user', 'commissionSetting'])
            ->get();

        $stats = [
            'total_commission' => $transactions->sum('commission_amount'),
            'total_orders' => $transactions->count(),
            'average_commission_per_order' => $transactions->avg('commission_amount'),
            'total_order_value' => $transactions->sum('order_amount'),
            'average_commission_rate' => $transactions->sum('order_amount') > 0
                ? round(($transactions->sum('commission_amount') / $transactions->sum('order_amount')) * 100, 2)
                : 0,
        ];

        // Vendor-wise breakdown
        $vendorBreakdown = $transactions->groupBy('vendor_id')->map(function ($vendorTransactions) {
            $vendor = $vendorTransactions->first()->vendor;

            return [
                'vendor_id' => $vendor->id,
                'vendor_name' => $vendor->business_name,
                'total_orders' => $vendorTransactions->count(),
                'total_order_value' => $vendorTransactions->sum('order_amount'),
                'total_commission' => $vendorTransactions->sum('commission_amount'),
                'average_commission_rate' => $vendorTransactions->sum('order_amount') > 0
                    ? round(($vendorTransactions->sum('commission_amount') / $vendorTransactions->sum('order_amount')) * 100, 2)
                    : 0,
            ];
        })->sortByDesc('total_commission')->values();

        // Commission type breakdown
        $typeBreakdown = $transactions->groupBy(function ($transaction) {
            return $transaction->commissionSetting->commission_type ?? 'unknown';
        })->map(function ($typeTransactions, $type) use ($transactions) {
            return [
                'type' => $type,
                'count' => $typeTransactions->count(),
                'total_commission' => $typeTransactions->sum('commission_amount'),
                'percentage_of_total' => $typeTransactions->sum('commission_amount') / $transactions->sum('commission_amount') * 100,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'vendor_breakdown' => $vendorBreakdown,
                'type_breakdown' => $typeBreakdown,
                'period' => [
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                ]
            ]
        ]);
    }

    public function bulkCreateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'settings' => 'required|array|max:50',
            'settings.*.commission_type' => 'required|in:percentage,fixed',
            'settings.*.commission_value' => 'required|numeric|min:0',
            'settings.*.min_order_value' => 'nullable|numeric|min:0',
            'settings.*.applicable_to' => 'required|in:all,vendor,category,product',
            'settings.*.vendor_id' => 'nullable|required_if:applicable_to,vendor|exists:vendors,id',
            'settings.*.category_id' => 'nullable|required_if:applicable_to,category|exists:product_categories,id',
            'settings.*.product_master_id' => 'nullable|required_if:applicable_to,product|exists:products,id',
            'settings.*.effective_from' => 'required|date',
            'settings.*.effective_to' => 'nullable|date|after:effective_from',
            'settings.*.is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $createdCount = 0;
        $skippedCount = 0;
        $errors = [];

        foreach ($request->settings as $index => $settingData) {
            try {
                // Check for overlapping settings
                $overlap = $this->checkOverlappingSettings(new Request($settingData));
                if ($overlap) {
                    $skippedCount++;
                    $errors[] = "Setting #{$index} overlaps with existing setting";
                    continue;
                }

                CommissionSetting::create($settingData);
                $createdCount++;
            } catch (\Exception $e) {
                $skippedCount++;
                $errors[] = "Setting #{$index} failed: " . $e->getMessage();
            }
        }

        $response = [
            'success' => true,
            'message' => "Created {$createdCount} settings, skipped {$skippedCount}",
            'created_count' => $createdCount,
            'skipped_count' => $skippedCount,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $createdCount > 0 ? 201 : 200);
    }

    public function deactivateSetting($id)
    {
        $setting = CommissionSetting::findOrFail($id);

        $setting->update([
            'is_active' => false,
            'effective_to' => now()->subDay(), // Set effective_to to yesterday
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Commission setting deactivated successfully',
            'data' => $setting->fresh()
        ]);
    }

    public function getActiveSettings(Request $request)
    {
        $query = CommissionSetting::with(['vendor.user', 'category', 'product'])
            ->where('is_active', true)
            ->where('effective_from', '<=', now())
            ->where(function ($q) {
                $q->where('effective_to', '>=', now())
                    ->orWhereNull('effective_to');
            });

        // Filter by vendor
        if ($request->has('vendor_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('applicable_to', 'all')
                    ->orWhere(function ($q2) use ($request) {
                        $q2->where('applicable_to', 'vendor')
                            ->where('vendor_id', $request->vendor_id);
                    });
            });
        }

        $settings = $query->get();

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    public function duplicateSetting($id)
    {
        $original = CommissionSetting::findOrFail($id);

        // Create a copy with a future effective date
        $duplicate = $original->replicate();
        $duplicate->effective_from = now()->addDays(7);
        $duplicate->effective_to = null;
        $duplicate->is_active = true;
        $duplicate->created_at = now();
        $duplicate->updated_at = now();

        // Check for overlap before saving
        $overlap = $this->checkOverlappingSettings(new Request($duplicate->toArray()));
        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot duplicate setting - overlapping setting exists'
            ], 400);
        }

        $duplicate->save();

        return response()->json([
            'success' => true,
            'message' => 'Commission setting duplicated successfully',
            'data' => $duplicate->load(['vendor.user', 'category', 'product'])
        ]);
    }

    public function searchSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'search_term' => 'required|string|min:2',
            'search_in' => 'sometimes|in:all,vendor,category,product'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $searchTerm = $request->search_term;
        $searchIn = $request->get('search_in', 'all');

        $query = CommissionSetting::with(['vendor.user', 'category', 'product']);

        // Build search query based on search_in parameter
        switch ($searchIn) {
            case 'vendor':
                $query->whereHas('vendor.user', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('email', 'like', "%{$searchTerm}%");
                })->orWhereHas('vendor', function ($q) use ($searchTerm) {
                    $q->where('business_name', 'like', "%{$searchTerm}%");
                });
                break;
            case 'category':
                $query->whereHas('category', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                });
                break;
            case 'product':
                $query->whereHas('product', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('sku', 'like', "%{$searchTerm}%");
                });
                break;
            default: // 'all'
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('commission_type', 'like', "%{$searchTerm}%")
                        ->orWhere('commission_value', 'like', "%{$searchTerm}%")
                        ->orWhereHas('vendor.user', function ($q2) use ($searchTerm) {
                            $q2->where('name', 'like', "%{$searchTerm}%")
                                ->orWhere('email', 'like', "%{$searchTerm}%");
                        })
                        ->orWhereHas('vendor', function ($q2) use ($searchTerm) {
                            $q2->where('business_name', 'like', "%{$searchTerm}%");
                        })
                        ->orWhereHas('category', function ($q2) use ($searchTerm) {
                            $q2->where('name', 'like', "%{$searchTerm}%");
                        })
                        ->orWhereHas('product', function ($q2) use ($searchTerm) {
                            $q2->where('name', 'like', "%{$searchTerm}%")
                                ->orWhere('sku', 'like', "%{$searchTerm}%");
                        });
                });
                break;
        }

        $settings = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    public function exportSettings(Request $request)
    {
        $query = CommissionSetting::with(['vendor.user', 'category', 'product']);

        // Apply filters if provided
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        if ($request->has('effective_from')) {
            $query->where('effective_from', '>=', $request->effective_from);
        }

        if ($request->has('effective_to')) {
            $query->where('effective_to', '<=', $request->effective_to);
        }

        $settings = $query->get();

        // Transform data for export
        $exportData = $settings->map(function ($setting) {
            return [
                'ID' => $setting->id,
                'Commission Type' => $setting->commission_type,
                'Commission Value' => $setting->commission_value,
                'Min Order Value' => $setting->min_order_value,
                'Applicable To' => $setting->applicable_to,
                'Vendor' => $setting->vendor ? $setting->vendor->business_name : 'N/A',
                'Category' => $setting->category ? $setting->category->name : 'N/A',
                'Product' => $setting->product ? $setting->product->name : 'N/A',
                'Effective From' => $setting->effective_from,
                'Effective To' => $setting->effective_to,
                'Active Status' => $setting->is_active ? 'Active' : 'Inactive',
                'Created At' => $setting->created_at,
                'Updated At' => $setting->updated_at,
            ];
        });

        // Generate CSV
        $filename = 'commission_settings_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($exportData) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, array_keys($exportData->first() ?: []));

            // Add data rows
            foreach ($exportData as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function getFilters()
    {
        $filters = [
            'commission_types' => ['percentage', 'fixed'],
            'applicable_to_options' => ['all', 'vendor', 'category', 'product'],
            'active_statuses' => [
                ['value' => 1, 'label' => 'Active'],
                ['value' => 0, 'label' => 'Inactive']
            ],
            'vendors' => Vendor::with('user')->active()->get(['id', 'business_name']),
            'categories' => ProductCategory::active()->get(['id', 'name']),
            'products' => Product::active()->get(['id', 'name', 'sku']),
        ];

        return response()->json([
            'success' => true,
            'data' => $filters
        ]);
    }

    private function checkOverlappingSettings($request, $excludeId = null)
    {
        $query = CommissionSetting::where('is_active', true)
            ->where('applicable_to', $request->applicable_to);

        // Set specific conditions based on applicable_to
        switch ($request->applicable_to) {
            case 'vendor':
                $query->where('vendor_id', $request->vendor_id);
                break;
            case 'category':
                $query->where('category_id', $request->category_id);
                break;
            case 'product':
                $query->where('product_master_id', $request->product_master_id);
                break;
        }

        // Check date overlap
        $query->where(function ($q) use ($request) {
            $q->where(function ($q2) use ($request) {
                // New setting starts during existing setting
                $q2->where('effective_from', '<=', $request->effective_from)
                    ->where(function ($q3) use ($request) {
                        $q3->where('effective_to', '>=', $request->effective_from)
                            ->orWhereNull('effective_to');
                    });
            })->orWhere(function ($q2) use ($request) {
                // New setting ends during existing setting
                if ($request->effective_to) {
                    $q2->where('effective_from', '<=', $request->effective_to)
                        ->where(function ($q3) use ($request) {
                            $q3->where('effective_to', '>=', $request->effective_to)
                                ->orWhereNull('effective_to');
                        });
                }
            })->orWhere(function ($q2) use ($request) {
                // New setting completely covers existing setting
                $q2->where('effective_from', '>=', $request->effective_from);

                if ($request->effective_to) {
                    $q2->where('effective_to', '<=', $request->effective_to);
                } else {
                    // If new setting has no end date, it covers everything
                    $q2->whereNotNull('effective_to');
                }
            });
        });

        // Exclude current setting for updates
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    private function findApplicableCommissionSetting($vendorId, $categoryId, $productId, $orderValue, $date)
    {
        // Query builder for commission settings
        $query = CommissionSetting::where('is_active', true)
            ->where('effective_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->where('effective_to', '>=', $date)
                    ->orWhereNull('effective_to');
            })
            ->where('min_order_value', '<=', $orderValue)
            ->orderBy('applicable_to', 'desc') // Most specific first: product > category > vendor > all
            ->orderBy('min_order_value', 'desc') // Higher min order value = more specific
            ->orderBy('effective_from', 'desc'); // Most recent first

        // Try to find matching settings in order of specificity
        $possibleSettings = $query->get();

        // Filter to find the most specific applicable setting
        foreach ($possibleSettings as $setting) {
            switch ($setting->applicable_to) {
                case 'product':
                    if ($setting->product_master_id == $productId) {
                        return $setting;
                    }
                    break;
                case 'category':
                    if ($setting->category_id == $categoryId) {
                        return $setting;
                    }
                    break;
                case 'vendor':
                    if ($setting->vendor_id == $vendorId) {
                        return $setting;
                    }
                    break;
                case 'all':
                    return $setting;
            }
        }

        return null;
    }

    private function calculateCommission($setting, $orderValue)
    {
        if ($setting->commission_type === 'percentage') {
            return ($orderValue * $setting->commission_value) / 100;
        }

        return $setting->commission_value;
    }

    public function activateSetting($id)
    {
        $setting = CommissionSetting::findOrFail($id);

        // Check for overlapping settings when activating
        $overlap = $this->checkOverlappingSettings(new Request([
            'applicable_to' => $setting->applicable_to,
            'vendor_id' => $setting->vendor_id,
            'category_id' => $setting->category_id,
            'product_master_id' => $setting->product_master_id,
            'effective_from' => $setting->effective_from,
            'effective_to' => $setting->effective_to,
        ]), $setting->id);

        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot activate setting - overlapping setting exists'
            ], 400);
        }

        $setting->update([
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Commission setting activated successfully',
            'data' => $setting->fresh()
        ]);
    }

    public function validateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'settings' => 'required|array',
            'settings.*.commission_type' => 'required|in:percentage,fixed',
            'settings.*.commission_value' => 'required|numeric|min:0',
            'settings.*.applicable_to' => 'required|in:all,vendor,category,product',
            'settings.*.vendor_id' => 'nullable|required_if:applicable_to,vendor',
            'settings.*.category_id' => 'nullable|required_if:applicable_to,category',
            'settings.*.product_master_id' => 'nullable|required_if:applicable_to,product',
            'settings.*.effective_from' => 'required|date',
            'settings.*.effective_to' => 'nullable|date|after:effective_from',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $validationResults = [];

        foreach ($request->settings as $index => $settingData) {
            $overlap = $this->checkOverlappingSettings(new Request($settingData));

            $validationResults[] = [
                'index' => $index,
                'valid' => !$overlap,
                'overlap' => $overlap,
                'message' => $overlap ? 'Overlapping setting exists' : 'Valid setting',
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $validationResults
        ]);
    }
}
