<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Show all users
    public function index()
    {
        $users = User::orderByDesc('created_at')->get();
        return view('admin.users.index', compact('users'));
    }

    // Update user (block/unblock + mark elite)
    public function update(Request $request, User $user)
    {
        // ⭐ NEW: Validate elite flag
        $data = $request->validate([
            'is_elite' => 'nullable|boolean',
        ]);

        // ⭐ NEW: Normalize to true/false
        $data['is_elite'] = (bool)($data['is_elite'] ?? false);

        // ⭐ Existing block/unblock toggle
        $user->is_blocked = !$user->is_blocked;

        // ⭐ Save elite status + block status
        $user->update($data);

        $user->save();

        return back()->with('success',
            $user->is_blocked
                ? 'User blocked successfully.'
                : 'User unblocked successfully.'
        );
    }
}
