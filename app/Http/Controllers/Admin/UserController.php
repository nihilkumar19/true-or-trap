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

    // Toggle block/unblock
    public function update(User $user)
    {
        $user->is_blocked = !$user->is_blocked;
        $user->save();

        return back()->with('success', $user->is_blocked ? 'User blocked successfully.' : 'User unblocked successfully.');
    }
}
