<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvoiceItemController extends Controller
{
    public function index(Request $request, $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $invoice->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view invoice items'
            ], 403);
        }

        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view invoice items'
            ], 403);
        }

        $items = $invoice->items()
            ->with('orderItem.vendorProduct.product')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    public function show($id)
    {
        $item = InvoiceItem::with(['invoice', 'orderItem.vendorProduct.product'])->findOrFail($id);
        $user = request()->user();

        // Check permissions
        $invoice = $item->invoice;
        if ($user->isBuyer() && $invoice->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this item'
            ], 403);
        }

        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this item'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $item
        ]);
    }

    public function store(Request $request, $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $user = $request->user();

        // Check permissions - only vendor can add items to their invoice
        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to add items to this invoice'
            ], 403);
        }

        if (!$user->isVendor() && !$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to add invoice items'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'order_item_id' => 'required|exists:order_items,id',
            'product_name' => 'required|string|max:255',
            'batch_number' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'gst_percentage' => 'required|numeric|min:0|max:100',
            'gst_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if order item belongs to the same order as invoice
        $orderItem = \App\Models\OrderItem::find($request->order_item_id);
        if ($orderItem->order_id !== $invoice->order_id) {
            return response()->json([
                'success' => false,
                'message' => 'Order item does not belong to the invoice order'
            ], 400);
        }

        // Check if item already exists in invoice
        $existingItem = InvoiceItem::where('invoice_id', $invoice->id)
            ->where('order_item_id', $request->order_item_id)
            ->first();

        if ($existingItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item already exists in invoice'
            ], 400);
        }

        $item = InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'order_item_id' => $request->order_item_id,
            'product_name' => $request->product_name,
            'batch_number' => $request->batch_number,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'gst_percentage' => $request->gst_percentage,
            'gst_amount' => $request->gst_amount,
            'total_amount' => $request->total_amount,
        ]);

        // Recalculate invoice totals
        $this->recalculateInvoiceTotals($invoice);

        return response()->json([
            'success' => true,
            'message' => 'Invoice item added successfully',
            'data' => $item->load('orderItem')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $item = InvoiceItem::with('invoice')->findOrFail($id);
        $user = $request->user();

        // Check permissions
        $invoice = $item->invoice;
        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this item'
            ], 403);
        }

        if (!$user->isVendor() && !$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update invoice items'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'sometimes|required|integer|min:1',
            'unit_price' => 'sometimes|required|numeric|min:0',
            'gst_percentage' => 'sometimes|required|numeric|min:0|max:100',
            'gst_amount' => 'sometimes|required|numeric|min:0',
            'total_amount' => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $item->update($request->all());

        // Recalculate invoice totals
        $this->recalculateInvoiceTotals($invoice);

        return response()->json([
            'success' => true,
            'message' => 'Invoice item updated successfully',
            'data' => $item->fresh()->load('orderItem')
        ]);
    }

    public function destroy($id)
    {
        $item = InvoiceItem::with('invoice')->findOrFail($id);
        $user = request()->user();

        // Check permissions
        $invoice = $item->invoice;
        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this item'
            ], 403);
        }

        if (!$user->isVendor() && !$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete invoice items'
            ], 403);
        }

        $item->delete();

        // Recalculate invoice totals
        $this->recalculateInvoiceTotals($invoice);

        return response()->json([
            'success' => true,
            'message' => 'Invoice item deleted successfully'
        ]);
    }

    public function getItemSummary(Request $request, $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $invoice->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view invoice summary'
            ], 403);
        }

        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view invoice summary'
            ], 403);
        }

        $items = $invoice->items()->get();

        $summary = [
            'total_items' => $items->count(),
            'total_quantity' => $items->sum('quantity'),
            'subtotal' => $items->sum('total_amount') - $items->sum('gst_amount'),
            'gst_amount' => $items->sum('gst_amount'),
            'total_amount' => $items->sum('total_amount'),
            'items_by_product' => $items->groupBy('product_name')->map(function ($group) {
                return [
                    'quantity' => $group->sum('quantity'),
                    'total_amount' => $group->sum('total_amount'),
                    'gst_amount' => $group->sum('gst_amount'),
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    public function bulkUpdate(Request $request, $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $user = $request->user();

        // Check permissions
        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update invoice items'
            ], 403);
        }

        if (!$user->isVendor() && !$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update invoice items'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'items' => 'required|array',
            'items.*.id' => 'required|exists:invoice_items,id',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = 0;

        foreach ($request->items as $itemData) {
            $item = InvoiceItem::find($itemData['id']);

            // Verify item belongs to this invoice
            if ($item->invoice_id !== $invoice->id) {
                continue;
            }

            $updateData = [];
            
            if (isset($itemData['quantity'])) {
                $updateData['quantity'] = $itemData['quantity'];
                // Recalculate amounts
                $updateData['gst_amount'] = ($itemData['quantity'] * $item->unit_price * $item->gst_percentage) / 100;
                $updateData['total_amount'] = ($itemData['quantity'] * $item->unit_price) + $updateData['gst_amount'];
            }
            
            if (isset($itemData['unit_price'])) {
                $updateData['unit_price'] = $itemData['unit_price'];
                $quantity = isset($itemData['quantity']) ? $itemData['quantity'] : $item->quantity;
                $updateData['gst_amount'] = ($quantity * $itemData['unit_price'] * $item->gst_percentage) / 100;
                $updateData['total_amount'] = ($quantity * $itemData['unit_price']) + $updateData['gst_amount'];
            }

            if (!empty($updateData)) {
                $item->update($updateData);
                $updatedCount++;
            }
        }

        // Recalculate invoice totals
        $this->recalculateInvoiceTotals($invoice);

        return response()->json([
            'success' => true,
            'message' => "Updated {$updatedCount} items successfully",
            'updated_count' => $updatedCount,
            'invoice_total' => $invoice->fresh()->total_amount
        ]);
    }

    private function recalculateInvoiceTotals($invoice)
    {
        $items = $invoice->items()->get();
        
        $subtotal = $items->sum('total_amount') - $items->sum('gst_amount');
        $gstAmount = $items->sum('gst_amount');
        $totalAmount = $items->sum('total_amount');

        $invoice->update([
            'subtotal' => $subtotal,
            'gst_amount' => $gstAmount,
            'total_amount' => $totalAmount,
            'balance_due' => $totalAmount - $invoice->amount_paid,
        ]);
    }

    public function exportItems(Request $request, $invoiceId)
    {
        $invoice = Invoice::with(['items.orderItem.vendorProduct.product'])->findOrFail($invoiceId);
        $user = $request->user();

        // Check permissions
        if ($user->isBuyer() && $invoice->buyer_id !== $user->buyer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to export invoice items'
            ], 403);
        }

        if ($user->isVendor() && $invoice->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to export invoice items'
            ], 403);
        }

        $exportData = $invoice->items->map(function ($item) {
            return [
                'Product Name' => $item->product_name,
                'Batch Number' => $item->batch_number,
                'Quantity' => $item->quantity,
                'Unit Price' => $item->unit_price,
                'GST %' => $item->gst_percentage,
                'GST Amount' => $item->gst_amount,
                'Total Amount' => $item->total_amount,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'invoice_number' => $invoice->invoice_number,
                'invoice_date' => $invoice->invoice_date,
                'items' => $exportData,
                'summary' => [
                    'Subtotal' => $invoice->subtotal,
                    'GST Amount' => $invoice->gst_amount,
                    'Total Amount' => $invoice->total_amount,
                    'Amount Paid' => $invoice->amount_paid,
                    'Balance Due' => $invoice->balance_due,
                ],
                'exported_at' => now()->format('Y-m-d H:i:s'),
            ],
            'message' => 'Export data ready. In production, this would generate CSV/PDF.'
        ]);
    }
}
