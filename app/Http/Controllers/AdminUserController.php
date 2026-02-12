<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminUserController extends Controller
{
    /**
     * List admins
     */
    public function index()
    {
        $admins = User::latest()->get();
        return view('admin.users.index', compact('admins'));
    }

    /**
     * Block / Unblock admin
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot block yourself.');
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        return back()->with('success', 'Admin status updated.');
    }
}
