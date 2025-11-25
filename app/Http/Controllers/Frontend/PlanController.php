<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    // Show purchase page
    public function purchase($id)
    {
        $plan = Plan::findOrFail($id);

        return view('frontend.plans.purchase', compact('plan'));
    }

    // Save subscription request
    public function storePurchase(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        Subscription::create([
            'user_id' => Auth::id(),
            'plan_id' => $plan->id,
            'status' => 'pending',
            'requested_on' => now(),
        ]);

        return redirect()->route('plans.index')
            ->with('success', 'Your subscription request has been submitted. Admin will approve it soon.');
    }
}
