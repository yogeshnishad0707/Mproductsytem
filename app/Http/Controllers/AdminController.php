<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProductCategory;
use App\Models\SubCategory;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['role:super_admin|admin']);
    // }
   


    public function indexUsers(Request $request)
    {
        $query = User::query();

        // Filter by user type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter by verification status
        if ($request->has('is_verified')) {
            $query->where('is_verified', $request->is_verified);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Eager load relationships based on type
        $query->with(['buyer', 'vendor', 'roles']);

        $perPage = $request->get('per_page', 15);
        $users = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function showUser($id)
    {
        $user = User::with(['buyer', 'vendor', 'roles.permissions'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function createUser(Request $request)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can create users'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'type' => 'required|in:admin,buyer,vendor,operations',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
            'role' => 'required|string|exists:roles,name',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'type' => $request->type,
            'is_active' => $request->boolean('is_active', true),
            'is_verified' => $request->boolean('is_verified', true),
            'email_verified_at' => now(),
        ];

        $newUser = User::create($userData);
        $newUser->assignRole($request->role);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $newUser->load('roles')
        ], 201);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = $request->user();

        // Only super admin can update other admins
        if ($user->isAdmin() && !$currentUser->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can update admin users'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'sometimes|required|string|unique:users,phone,' . $user->id,
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update($request->only(['name', 'email', 'phone', 'is_active', 'is_verified']));

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $user->fresh()
        ]);
    }

    public function updateUserRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = $request->user();

        if (!$currentUser->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can update user roles'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'role' => 'required|string|exists:roles,name',
            'remove_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->boolean('remove_existing', false)) {
            $user->roles()->detach();
        }

        $user->syncRoles([$request->role]);

        // Update user type based on role
        $role = Role::findByName($request->role);
        if (in_array($role->name, ['buyer', 'vendor', 'admin', 'operations'])) {
            $user->type = $role->name;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'User role updated successfully',
            'data' => $user->load('roles')
        ]);
    }

    public function deleteUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = $request->user();

        // Prevent self-deletion
        if ($user->id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account'
            ], 400);
        }

        // Only super admin can delete admin users
        if ($user->isAdmin() && !$currentUser->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can delete admin users'
            ], 403);
        }

        // Check if user has associated data
        if ($user->isBuyer() && $user->buyer && $user->buyer->orders()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete buyer with order history'
            ], 400);
        }

        if ($user->isVendor() && $user->vendor && $user->vendor->orders()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete vendor with order history'
            ], 400);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    public function resetUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = $request->user();

        if (!$currentUser->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can reset passwords'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
    }

    public function toggleUserStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = $request->user();

        // Check permissions
        if ($user->isAdmin() && !$currentUser->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can toggle admin user status'
            ], 403);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success' => true,
            'message' => "User {$status} successfully",
            'data' => [
                'id' => $user->id,
                'is_active' => $user->is_active
            ]
        ]);
    }

    public function verifyUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->is_verified = true;
        $user->email_verified_at = now();
        $user->save();

        // Update associated buyer/vendor verification
        if ($user->buyer) {
            $user->buyer->update([
                'is_verified' => true,
                'verified_by' => $request->user()->id,
                'verification_date' => now(),
            ]);
        }

        if ($user->vendor) {
            $user->vendor->update([
                'is_verified' => true,
                'verified_by' => $request->user()->id,
                'verification_date' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'User verified successfully',
            'data' => $user->fresh()
        ]);
    }

    public function getUserStats(Request $request)
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'verified_users' => User::where('is_verified', true)->count(),
            'buyers' => User::buyers()->count(),
            'vendors' => User::vendors()->count(),
            'admins' => User::admins()->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_users_week' => User::where('created_at', '>=', now()->subWeek())->count(),
            'new_users_month' => User::where('created_at', '>=', now()->subMonth())->count(),
        ];

        // User growth over time
        $growthData = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonth())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // User type distribution
        $typeDistribution = [
            'buyer' => User::buyers()->count(),
            'vendor' => User::vendors()->count(),
            'admin' => User::admins()->count(),
            'operations' => User::where('type', 'operations')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'growth_data' => $growthData,
                'type_distribution' => $typeDistribution
            ]
        ]);
    }

    public function getRoles()
    {
        $roles = Role::with('permissions')->get();

        return response()->json([
            'success' => true,
            'data' => $roles
        ]);
    }

    public function getPermissions()
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            $parts = explode('_', $permission->name);
            return $parts[0];
        });

        return response()->json([
            'success' => true,
            'data' => $permissions
        ]);
    }

    public function createRole(Request $request)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can create roles'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully',
            'data' => $role->load('permissions')
        ], 201);
    }

    public function updateRole(Request $request, $id)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can update roles'
            ], 403);
        }

        $role = Role::findOrFail($id);

        // Prevent modification of default roles
        $defaultRoles = ['super_admin', 'admin', 'vendor', 'buyer', 'operations'];
        if (in_array($role->name, $defaultRoles)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify default roles'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->has('name')) {
            $role->name = $request->name;
            $role->save();
        }

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully',
            'data' => $role->fresh()->load('permissions')
        ]);
    }

    public function deleteRole(Request $request, $id)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can delete roles'
            ], 403);
        }

        $role = Role::findOrFail($id);

        // Prevent deletion of default roles
        $defaultRoles = ['super_admin', 'admin', 'vendor', 'buyer', 'operations'];
        if (in_array($role->name, $defaultRoles)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete default roles'
            ], 400);
        }

        // Check if role has users
        if ($role->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete role that has users assigned'
            ], 400);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Role deleted successfully'
        ]);
    }

    public function auditLogs(Request $request)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can view audit logs'
            ], 403);
        }

        $query = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email');

        // Filter by action
        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('audit_logs.created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('audit_logs.created_at', '<=', $request->date_to);
        }

        $perPage = $request->get('per_page', 20);
        $logs = $query->orderBy('audit_logs.created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    public function systemHealth(Request $request)
    {
        $user = $request->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can view system health'
            ], 403);
        }

        $health = [
            'database' => [
                'status' => $this->checkDatabaseConnection(),
                'tables' => $this->getDatabaseStats(),
            ],
            'storage' => [
                'total' => disk_total_space(storage_path()),
                'free' => disk_free_space(storage_path()),
                'used' => disk_total_space(storage_path()) - disk_free_space(storage_path()),
                'percent_used' => round((1 - (disk_free_space(storage_path()) / disk_total_space(storage_path()))) * 100, 2),
            ],
            'cache' => [
                'status' => $this->checkCacheConnection(),
            ],
            'queue' => [
                'status' => $this->checkQueueStatus(),
            ],
            'last_backup' => $this->getLastBackupTime(),
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
            'server_uptime' => $this->getServerUptime(),
        ];

        return response()->json([
            'success' => true,
            'data' => $health
        ]);
    }

    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return [
                'status' => 'connected',
                'message' => 'Database connection successful'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'disconnected',
                'message' => $e->getMessage()
            ];
        }
    }

    private function getDatabaseStats()
    {
        $tables = [
            'users' => DB::table('users')->count(),
            'buyers' => DB::table('buyers')->count(),
            'vendors' => DB::table('vendors')->count(),
            'products' => DB::table('products')->count(),
            'vendor_products' => DB::table('vendor_products')->count(),
            'orders' => DB::table('orders')->count(),
            'invoices' => DB::table('invoices')->count(),
            'payments' => DB::table('payments')->count(),
        ];

        return $tables;
    }

    private function checkCacheConnection()
    {
        try {
            cache()->put('health_check', 'ok', 1);
            $value = cache()->get('health_check');
            return $value === 'ok' ? 'connected' : 'disconnected';
        } catch (\Exception $e) {
            return 'disconnected';
        }
    }

    private function checkQueueStatus()
    {
        // Check if queue worker is running
        // This is a simplified check
        return 'running'; // In production, implement actual queue check
    }

    private function getLastBackupTime()
    {
        $backupPath = storage_path('app/backups');

        if (!file_exists($backupPath)) {
            return null;
        }

        $files = scandir($backupPath);
        $backupFiles = array_filter($files, function ($file) {
            return pathinfo($file, PATHINFO_EXTENSION) === 'zip';
        });

        if (empty($backupFiles)) {
            return null;
        }

        rsort($backupFiles);
        $latestFile = $backupFiles[0];
        $fileTime = filemtime($backupPath . '/' . $latestFile);

        return date('Y-m-d H:i:s', $fileTime);
    }

    private function getServerUptime()
    {
        // This works on Linux servers
        if (function_exists('shell_exec')) {
            $uptime = shell_exec('uptime -p');
            return $uptime ? trim($uptime) : 'Unknown';
        }

        return 'Unknown';
    }
}
