<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\VendorProduct;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $request->validate([
            'vendor_product_id' => 'required|exists:vendor_products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = Auth::user();

        DB::beginTransaction();

        try {

            /* -----------------------------
               PRODUCT
            ------------------------------*/
            $product = VendorProduct::findOrFail($request->vendor_product_id);

            /* -----------------------------
               CART (CREATE IF NOT EXISTS)
            ------------------------------*/
            $cart = Cart::firstOrCreate(
                ['user_id' => $user->id],
                ['total_amount' => 0, 'gst_amount' => 0, 'final_amount' => 0]
            );

            /* -----------------------------
               CHECK ITEM EXISTS
            ------------------------------*/
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('vendor_product_id', $product->id)
                ->first();

            $qty = $request->quantity;
            $price = $product->price;
            $gstPercent = $product->gst_percentage;

            $lineTotal = $qty * $price;
            $gstAmount = ($lineTotal * $gstPercent) / 100;

            if ($cartItem) {
                // UPDATE QUANTITY
                $cartItem->quantity += $qty;
                $cartItem->gst_amount += $gstAmount;
                $cartItem->total_price += ($lineTotal + $gstAmount);
                $cartItem->save();
            } else {
                // CREATE ITEM
                CartItem::create([
                    'cart_id' => $cart->id,
                    'vendor_product_id' => $product->id,
                    'product_name' => $product->product_name,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'gst_percentage' => $gstPercent,
                    'gst_amount' => $gstAmount,
                    'total_price' => $lineTotal + $gstAmount,
                ]);
            }

            /* -----------------------------
               RECALCULATE CART TOTALS
            ------------------------------*/
            $cart->total_amount = $cart->items()->sum(DB::raw('quantity * unit_price'));
            $cart->gst_amount   = $cart->items()->sum('gst_amount');
            $cart->final_amount = $cart->total_amount + $cart->gst_amount;
            $cart->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart',
                'data' => $cart->load('items')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateItem(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $user = auth('sanctum')->user();

        if ($item->cart->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        DB::beginTransaction();

        try {

            $qty = $request->quantity;
            $price = $item->unit_price;

            $lineTotal = $qty * $price;
            $gstAmount = ($lineTotal * $item->gst_percentage) / 100;

            $item->update([
                'quantity' => $qty,
                'gst_amount' => $gstAmount,
                'total_price' => $lineTotal + $gstAmount
            ]);

            $cart = $item->cart;

            $cart->total_amount = $cart->items()->sum(DB::raw('quantity * unit_price'));
            $cart->gst_amount   = $cart->items()->sum('gst_amount');
            $cart->final_amount = $cart->total_amount + $cart->gst_amount;
            $cart->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cart item updated',
                'data' => $cart->load('items')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function removeItem(CartItem $item)
    {
        $user = auth('sanctum')->user();

        if ($item->cart->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        DB::beginTransaction();

        try {

            $cart = $item->cart;
            $item->delete();

            $cart->total_amount = $cart->items()->sum(DB::raw('quantity * unit_price'));
            $cart->gst_amount   = $cart->items()->sum('gst_amount');
            $cart->final_amount = $cart->total_amount + $cart->gst_amount;
            $cart->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'data' => $cart->load('items')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function clearCart()
    {
        $user = auth('sanctum')->user();

        DB::beginTransaction();

        try {

            $cart = Cart::where('user_id', $user->id)->first();

            if (!$cart) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cart already empty'
                ]);
            }

            $cart->items()->delete();

            $cart->update([
                'total_amount' => 0,
                'gst_amount' => 0,
                'final_amount' => 0
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
