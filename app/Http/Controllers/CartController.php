<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\VendorProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    public function getCart(Request $request)
    {
        $user = $request->user();

        $cart = Cart::with(['items.vendorProduct.product', 'vendor.user'])
            ->where('user_id', $user->id)
            ->first();

        if (!$cart) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'Cart is empty'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $cart
        ]);
    }

    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_product_id' => 'required|exists:vendor_products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $vendorProduct = VendorProduct::with('vendor')->find($request->vendor_product_id);

        // Check stock availability
        if ($vendorProduct->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock available'
            ], 400);
        }

        // Check if product is available
        if (!$vendorProduct->is_available || $vendorProduct->isExpired) {
            return response()->json([
                'success' => false,
                'message' => 'Product is not available'
            ], 400);
        }

        // Get or create cart
        $cart = Cart::firstOrCreate(
            [
                'user_id' => $user->id,
                'vendor_id' => $vendorProduct->vendor_id,
            ],
            [
                'session_id' => $request->session()->getId(),
            ]
        );

        // Check if item already in cart
        $cartItem = $cart->items()
            ->where('vendor_product_id', $vendorProduct->id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;

            // Check stock for updated quantity
            if ($vendorProduct->stock_quantity < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock for the requested quantity'
                ], 400);
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->unit_price = $vendorProduct->selling_price;
            $cartItem->save();
        } else {
            // Add new item
            CartItem::create([
                'cart_id' => $cart->id,
                'vendor_product_id' => $vendorProduct->id,
                'quantity' => $request->quantity,
                'unit_price' => $vendorProduct->selling_price,
            ]);
        }

        $cart->load(['items.vendorProduct.product']);

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart successfully',
            'data' => $cart
        ]);
    }

    public function updateCartItem(Request $request, $itemId)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $cartItem = CartItem::with(['cart', 'vendorProduct'])
            ->whereHas('cart', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->findOrFail($itemId);

        // Check stock availability
        if ($cartItem->vendorProduct->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock available'
            ], 400);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $cart = $cartItem->cart->load(['items.vendorProduct.product']);

        return response()->json([
            'success' => true,
            'message' => 'Cart item updated successfully',
            'data' => $cart
        ]);
    }

    public function removeFromCart(Request $request, $itemId)
    {
        $user = $request->user();

        $cartItem = CartItem::whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($itemId);

        $cartId = $cartItem->cart_id;
        $cartItem->delete();

        // Check if cart is empty
        $remainingItems = CartItem::where('cart_id', $cartId)->count();

        if ($remainingItems === 0) {
            Cart::find($cartId)->delete();
            $cart = null;
        } else {
            $cart = Cart::with(['items.vendorProduct.product'])->find($cartId);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart successfully',
            'data' => $cart
        ]);
    }

    public function clearCart(Request $request)
    {
        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)->first();

        if ($cart) {
            $cart->items()->delete();
            $cart->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully'
        ]);
    }

    public function getCartCount(Request $request)
    {
        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)->first();
        $count = $cart ? $cart->items->sum('quantity') : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'item_count' => $count
            ]
        ]);
    }

    public function validateCart(Request $request)
    {
        $user = $request->user();
        $cart = Cart::with(['items.vendorProduct.product'])->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 400);
        }

        $issues = [];
        $totalAmount = 0;

        foreach ($cart->items as $item) {
            $vendorProduct = $item->vendorProduct;

            // Check stock
            if ($vendorProduct->stock_quantity < $item->quantity) {
                $issues[] = "Insufficient stock for {$vendorProduct->product->name}. Available: {$vendorProduct->stock_quantity}";
            }

            // Check if product is still available
            if (!$vendorProduct->is_available) {
                $issues[] = "{$vendorProduct->product->name} is no longer available";
            }

            // Check expiry
            if ($vendorProduct->isExpired) {
                $issues[] = "{$vendorProduct->product->name} has expired";
            }

            // Calculate item total
            $itemTotal = $item->quantity * $item->unit_price;
            $totalAmount += $itemTotal;
        }

        if (!empty($issues)) {
            return response()->json([
                'success' => false,
                'message' => 'Cart validation failed',
                'issues' => $issues,
                'data' => $cart
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart is valid',
            'data' => [
                'cart' => $cart,
                'total_amount' => $totalAmount,
                'item_count' => $cart->items->count()
            ]
        ]);
    }
}
