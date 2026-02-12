<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\UserSubscription;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id'
        ]);

        $user = auth('sanctum')->user();
        $plan = Subscription::findOrFail($request->plan_id);

        $start = now();
        $end   = now()->addDays($plan->duration_days);

        Subscription::updateOrCreate(
            ['user_id' => $user->id],
            [
                'subscription_plan_id' => $plan->id,
                'starts_at' => $start,
                'ends_at' => $end,
                'is_active' => true
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Subscription activated',
            'valid_till' => $end
        ]);
    }
}
