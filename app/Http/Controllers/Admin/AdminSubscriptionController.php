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
        $sub = Subscription::findOrFail($id);

        $sub->status = 'approved';
        $sub->approved_on = now();
        $sub->valid_till = now()->addDays($sub->plan->duration);
        $sub->save();

        // mark user as elite
        $sub->user->update(['is_elite' => 1]);

        return back()->with('success', 'Subscription Approved & Elite Activated.');
    }

    public function reject($id)
    {
        $sub = Subscription::findOrFail($id);
        $sub->status = 'rejected';
        $sub->save();

        return back()->with('success', 'Subscription Rejected.');
    }
}
