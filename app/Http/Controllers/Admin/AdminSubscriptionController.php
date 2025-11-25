<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\User;
use Carbon\Carbon;

class AdminSubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['user', 'plan'])
            ->orderByDesc('id')
            ->get();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function approve($id)
{
    Subscription::where('id', $id)->update([
        'status' => 'active',
        'approved_on' => now(),
        'valid_till' => now()->addDays($sub->plan->duration_days)
    ]);

    return back()->with('success', 'Subscription Approved');
}

public function reject($id)
{
    Subscription::where('id', $id)->update([
        'status' => 'rejected'
    ]);

    return back()->with('error', 'Subscription Rejected');
}
};