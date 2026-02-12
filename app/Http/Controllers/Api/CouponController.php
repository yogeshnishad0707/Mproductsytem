<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Cart;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $user = auth('sanctum')->user();

        $cart = Cart::where('user_id', $user->id)->firstOrFail();

        $coupon = Coupon::where('code', $request->code)
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            return response()->json(['message' => 'Invalid coupon'], 422);
        }

        if ($coupon->expires_at && now()->gt($coupon->expires_at)) {
            return response()->json(['message' => 'Coupon expired'], 422);
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return response()->json(['message' => 'Coupon limit reached'], 422);
        }

        if ($cart->final_amount < $coupon->min_cart_amount) {
            return response()->json(['message' => 'Cart amount too low'], 422);
        }

        // DISCOUNT
        $discount = $coupon->type === 'percentage'
            ? ($cart->final_amount * $coupon->value) / 100
            : $coupon->value;

        $cart->final_amount = max(0, $cart->final_amount - $discount);
        $cart->save();

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'final_amount' => $cart->final_amount
        ]);
    }

    
}

