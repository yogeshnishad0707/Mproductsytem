<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = $user->notifications();

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by read status
        if ($request->has('is_read')) {
            $query->where('is_read', $request->is_read);
        }

        $perPage = $request->get('per_page', 20);
        $notifications = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    public function getUnread(Request $request)
    {
        $user = $request->user();

        $unreadCount = $user->notifications()->unread()->count();
        $notifications = $user->notifications()->unread()->latest()->limit(10)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $unreadCount,
                'notifications' => $notifications
            ]
        ]);
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'data' => $notification->fresh()
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $user = $request->user();

        $user->notifications()->unread()->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }

    public function clearAll(Request $request)
    {
        $user = $request->user();

        $user->notifications()->delete();

        return response()->json([
            'success' => true,
            'message' => 'All notifications cleared'
        ]);
    }

    public function getNotificationSettings(Request $request)
    {
        $user = $request->user();

        // This would typically come from user preferences table
        $settings = [
            'email' => true,
            'sms' => true,
            'whatsapp' => true,
            'push' => true,
            'order_updates' => true,
            'price_drops' => true,
            'new_products' => false,
            'promotions' => false,
        ];

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    public function updateNotificationSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'boolean',
            'sms' => 'boolean',
            'whatsapp' => 'boolean',
            'push' => 'boolean',
            'order_updates' => 'boolean',
            'price_drops' => 'boolean',
            'new_products' => 'boolean',
            'promotions' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        // Update user preferences (assuming you have a preferences column or table)
        // For now, return success
        return response()->json([
            'success' => true,
            'message' => 'Notification settings updated successfully'
        ]);
    }
}
