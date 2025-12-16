<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->is_main_admin) {
                abort(403, 'Only main administrators can manage users.');
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of users requiring approval.
     */
    public function index()
    {
        $pendingUsers = User::where('approval_status', 'pending')
            ->where('is_main_admin', false)
            ->orderBy('created_at', 'asc')
            ->get();

        $approvedUsers = User::where('approval_status', 'approved')
            ->where('is_main_admin', false)
            ->orderBy('approved_at', 'desc')
            ->get();

        $rejectedUsers = User::where('approval_status', 'rejected')
            ->where('is_main_admin', false)
            ->orderBy('approved_at', 'desc')
            ->get();

        return view('user-management.index', compact('pendingUsers', 'approvedUsers', 'rejectedUsers'));
    }

    /**
     * Show detailed view of a user.
     */
    public function show(User $user)
    {
        if ($user->is_main_admin && !auth()->user()->is_main_admin) {
            abort(403, 'Cannot view main administrator details.');
        }

        return view('user-management.show', compact('user'));
    }

    /**
     * Approve a user.
     */
    public function approve(User $user)
    {
        if ($user->is_main_admin) {
            return redirect()->back()->with('error', 'Cannot modify main administrator status.');
        }

        if ($user->approve(auth()->user())) {
            return redirect()->back()->with('success', "User {$user->name} has been approved successfully.");
        }

        return redirect()->back()->with('error', 'Failed to approve user.');
    }

    /**
     * Reject a user.
     */
    public function reject(Request $request, User $user)
    {
        if ($user->is_main_admin) {
            return redirect()->back()->with('error', 'Cannot modify main administrator status.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        if ($user->reject(auth()->user(), $request->rejection_reason)) {
            return redirect()->back()->with('success', "User {$user->name} has been rejected.");
        }

        return redirect()->back()->with('error', 'Failed to reject user.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(User $user)
    {
        if ($user->is_main_admin) {
            return redirect()->back()->with('error', 'Cannot modify main administrator status.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "User {$user->name} has been {$status}.");
    }

    /**
     * Create a new user (admin only).
     */
    public function create()
    {
        $roles = [
            'admin' => 'Administrator',
            'farm_manager' => 'Farm Manager',
            'veterinarian' => 'Veterinarian',
            'milker' => 'Milk Technician',
            'accountant' => 'Accountant',
            'user' => 'Basic User'
        ];

        return view('user-management.create', compact('roles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|string|in:admin,farm_manager,veterinarian,milker,accountant,user',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
            'is_main_admin' => 'boolean',
            'approval_status' => 'required|in:pending,approved,rejected'
        ]);

        $userData = $request->all();
        $userData['password'] = Hash::make($request->password);
        
        // Only current main admin can create another main admin
        if ($request->is_main_admin && !auth()->user()->is_main_admin) {
            return redirect()->back()->with('error', 'Only main administrators can create other main administrators.');
        }

        // If creating as approved, set approval details
        if ($request->approval_status === 'approved') {
            $userData['approved_by'] = auth()->id();
            $userData['approved_at'] = now();
        }

        $user = User::create($userData);

        return redirect()->route('user-management.index')
            ->with('success', "User {$user->name} has been created successfully.");
    }

    /**
     * Update user details.
     */
    public function update(Request $request, User $user)
    {
        if ($user->is_main_admin && !auth()->user()->is_main_admin) {
            abort(403, 'Cannot modify main administrator.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|string|in:admin,farm_manager,veterinarian,milker,accountant,user',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        $user->update($request->all());

        return redirect()->back()->with('success', "User {$user->name} has been updated successfully.");
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        if ($user->is_main_admin) {
            return redirect()->back()->with('error', 'Cannot delete main administrator.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Cannot delete your own account.');
        }

        $name = $user->name;

        try {
            // Check for foreign key constraints and handle them
            \DB::beginTransaction();
            
            // Update all foreign key references to NULL before deleting
            // Handle orders table references
            \DB::table('orders')->where('fine_approved_by', $user->id)->update(['fine_approved_by' => null]);
            
            // Handle users table references (approved_by)
            \DB::table('users')->where('approved_by', $user->id)->update(['approved_by' => null]);
            
            // Handle any other potential foreign key references
            // Add more as needed based on your database schema
            
            $user->delete();
            
            \DB::commit();

            return redirect()->route('user-management.index')
                ->with('success', "User {$name} has been deleted successfully. All related references have been cleared.");
                
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollback();
            
            // Check if it's a foreign key constraint error
            if ($e->getCode() == '23000') {
                return redirect()->back()->with('error', 
                    "Cannot delete user {$name} because they have associated records in the system. " .
                    "Consider deactivating the user instead to maintain data integrity."
                );
            }
            
            // For other database errors
            return redirect()->back()->with('error', 
                "Failed to delete user {$name}. Error: " . $e->getMessage()
            );
            
        } catch (\Exception $e) {
            \DB::rollback();
            
            return redirect()->back()->with('error', 
                "An unexpected error occurred while deleting user {$name}. Please try again."
            );
        }
    }

    /**
     * Bulk approve users.
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $users = User::whereIn('id', $request->user_ids)
            ->where('is_main_admin', false)
            ->get();

        $approvedCount = 0;
        foreach ($users as $user) {
            if ($user->approve(auth()->user())) {
                $approvedCount++;
            }
        }

        return redirect()->back()->with('success', "{$approvedCount} users have been approved successfully.");
    }

    /**
     * Bulk reject users.
     */
    public function bulkReject(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'rejection_reason' => 'required|string|max:500'
        ]);

        $users = User::whereIn('id', $request->user_ids)
            ->where('is_main_admin', false)
            ->get();

        $rejectedCount = 0;
        foreach ($users as $user) {
            if ($user->reject(auth()->user(), $request->rejection_reason)) {
                $rejectedCount++;
            }
        }

        return redirect()->back()->with('success', "{$rejectedCount} users have been rejected.");
    }
}
