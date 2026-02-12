<?php

namespace App\Http\Controllers;

use App\Models\VendorProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class VendorProductController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isVendor() && $user->vendor) {
            $query = $user->vendor->vendorProducts();
        } else {
            $query = VendorProduct::query();
        }

        $query->with(['product.category', 'vendor.user']);

        // Filter by product
        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter by vendor
        if ($request->has('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        // Filter by availability
        if ($request->has('available')) {
            $query->available();
        }

        // Filter by expiring soon
        if ($request->has('expiring_soon')) {
            $query->expiringSoon();
        }

        // Filter by verification
        if ($request->has('is_verified')) {
            $query->where('is_verified', $request->is_verified);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand_name', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 20);
        $vendorProducts = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $vendorProducts
        ]);
    }

    public function show($id)
    {
        $vendorProduct = VendorProduct::with([
            'product.category',
            'vendor.user',
            'vendor.addresses'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $vendorProduct
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user->isVendor() || !$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Only vendors can add products'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'packing_type' => 'required|in:strip,box,bottle,vial,packet,other',
            'pack_size' => 'nullable|string|max:50',
            'units_per_pack' => 'required|integer|min:1',
            'mrp' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|lt:mrp',
            'batch_number' => 'required|string|max:100',
            'manufacturing_date' => 'required|date',
            'expiry_date' => 'required|date|after:manufacturing_date',
            'stock_quantity' => 'required|integer|min:0',
            'min_order_quantity' => 'required|integer|min:1',
            'max_order_quantity' => 'nullable|integer|min:1',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'special_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if vendor already has this product with same batch
        $existing = VendorProduct::where('vendor_id', $user->vendor->id)
            ->where('product_id', $request->product_id)
            ->where('batch_number', $request->batch_number)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Product with this batch already exists'
            ], 400);
        }

        $data = $request->all();
        $data['vendor_id'] = $user->vendor->id;

        $vendorProduct = VendorProduct::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully',
            'data' => $vendorProduct->load('product')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $vendorProduct = VendorProduct::findOrFail($id);

        // Check ownership
        if ($user->isVendor() && $vendorProduct->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this product'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'selling_price' => 'sometimes|required|numeric|min:0',
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'min_order_quantity' => 'sometimes|required|integer|min:1',
            'max_order_quantity' => 'nullable|integer|min:1',
            'is_available' => 'boolean',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'special_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendorProduct->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $vendorProduct->fresh()->load('product')
        ]);
    }

    public function destroy($id, Request $request)
    {
        $user = $request->user();
        $vendorProduct = VendorProduct::findOrFail($id);

        // Check ownership
        if ($user->isVendor() && $vendorProduct->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this product'
            ], 403);
        }

        // Check if product has orders
        if ($vendorProduct->orderItems()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete product with order history'
            ], 400);
        }

        $vendorProduct->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed successfully'
        ]);
    }

    public function updateStock(Request $request, $id)
    {
        $user = $request->user();
        $vendorProduct = VendorProduct::findOrFail($id);

        // Check ownership
        if ($user->isVendor() && $vendorProduct->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update stock'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer',
            'operation' => 'required|in:add,subtract,set',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $newQuantity = $vendorProduct->stock_quantity;

            switch ($request->operation) {
                case 'add':
                    $newQuantity += $request->quantity;
                    break;
                case 'subtract':
                    $newQuantity -= $request->quantity;
                    if ($newQuantity < 0) $newQuantity = 0;
                    break;
                case 'set':
                    $newQuantity = $request->quantity;
                    break;
            }

            $vendorProduct->stock_quantity = $newQuantity;
            $vendorProduct->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Stock updated successfully',
                'data' => $vendorProduct->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to update stock'
            ], 500);
        }
    }

    public function verify(Request $request, $id)
    {
        $vendorProduct = VendorProduct::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'is_verified' => 'required|boolean',
            'verified_by' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendorProduct->update([
            'is_verified' => $request->is_verified
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product verification status updated',
            'data' => $vendorProduct->fresh()
        ]);
    }

    public function getLowStock(Request $request)
    {
        $user = $request->user();

        if ($user->isVendor() && $user->vendor) {
            $query = $user->vendor->vendorProducts();
        } else {
            $query = VendorProduct::query();
        }

        $lowStockProducts = $query->with('product')
            ->where('stock_quantity', '<=', DB::raw('min_order_quantity'))
            ->where('is_available', true)
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $lowStockProducts
        ]);
    }

    public function getExpiringSoon(Request $request)
    {
        $user = $request->user();

        if ($user->isVendor() && $user->vendor) {
            $query = $user->vendor->vendorProducts();
        } else {
            $query = VendorProduct::query();
        }

        $expiringProducts = $query->with('product')
            ->expiringSoon()
            ->where('stock_quantity', '>', 0)
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $expiringProducts
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $user = $request->user();

        if (!$user->isVendor() || !$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Only vendors can perform bulk updates'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'products' => 'required|array',
            'products.*.id' => 'required|exists:vendor_products,id',
            'products.*.selling_price' => 'nullable|numeric|min:0',
            'products.*.stock_quantity' => 'nullable|integer|min:0',
            'products.*.is_available' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $updatedCount = 0;

            foreach ($request->products as $productData) {
                $vendorProduct = VendorProduct::find($productData['id']);

                // Check ownership
                if ($vendorProduct->vendor_id !== $user->vendor->id) {
                    continue;
                }

                $updateData = [];

                if (isset($productData['selling_price'])) {
                    $updateData['selling_price'] = $productData['selling_price'];
                }

                if (isset($productData['stock_quantity'])) {
                    $updateData['stock_quantity'] = $productData['stock_quantity'];
                }

                if (isset($productData['is_available'])) {
                    $updateData['is_available'] = $productData['is_available'];
                }

                if (!empty($updateData)) {
                    $vendorProduct->update($updateData);
                    $updatedCount++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Updated {$updatedCount} products successfully",
                'updated_count' => $updatedCount
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to perform bulk update'
            ], 500);
        }
    }
}
