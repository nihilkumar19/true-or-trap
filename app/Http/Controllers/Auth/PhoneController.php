<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PhoneController extends Controller
{
    public function showForm()
    {
        return view('auth.verify_phone');
    }

    public function savePhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10'
        ]);
        $user = User::find(Auth::id());
        if (! $user) {
            abort(404);
        }
        $user->phone = $request->phone;
        $user->save();
        $user->save();

        return redirect('/')->with('success', 'Phone verified successfully!');
    }
}
