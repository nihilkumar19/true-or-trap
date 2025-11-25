<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    /**
     * SHOW ALL AVAILABLE PLANS (Paid + Elite)
     */
    public function index()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price')
            ->get();

        $user = Auth::user();
        $currentSubscription = null;
        $existing = null;

        if ($user) {
            // Get user's active paid plan
            $currentSubscription = Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->orderByDesc('id')
                ->first();

            // Get latest ANY subscription (paid or elite)
            $existing = Subscription::where('user_id', $user->id)
                ->orderByDesc('id')
                ->first();
        }

        return view('frontend.plans',
            compact('plans', 'currentSubscription', 'user', 'existing')
        );
    }



    /**
     * PAID SUBSCRIPTION — Purchase Page
     */
    public function purchasePage($planId)
    {
        $plan = SubscriptionPlan::findOrFail($planId);
        return view('frontend.purchase', compact('plan'));
    }



    /**
     * PAID SUBSCRIPTION — Purchase Confirm (Auto Activate)
     */
    public function purchaseConfirm(Request $request, SubscriptionPlan $plan)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('google.login');
        }

        // Expire old active subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('valid_till', '<', now())
            ->update(['status' => 'expired']);

        // Activate new plan
        $today = Carbon::today();
        $endDate = $today->clone()->addDays($plan->duration_days);

        Subscription::create([
            'user_id'      => $user->id,
            'plan_id'      => $plan->id,
            'plan_name'    => $plan->name, // store readable plan name
            'duration'     => $plan->duration_days . ' Days',
            'status'       => 'active',
            'starts_at'    => $today,
            'ends_at'      => $endDate,
            'valid_till'   => $endDate,
            'requested_on' => now(),
            'approved_on'  => now(),
        ]);

        return redirect()->route('user.myplan')
            ->with('success', 'You have successfully subscribed to: ' . $plan->name);
    }



    /**
     * USER → View Current Plan
     */
    public function myPlan()
    {
        $user = Auth::user();

        $subscription = Subscription::where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();

        return view('frontend.my-plan', compact('subscription'));
    }



    /* ============================================================================
        ⭐ ELITE MEMBERSHIP — BASIC MANUAL REQUEST
       ============================================================================ */

    /**
     * Show Elite Request Form
     */
    public function showForm()
    {
        $user = Auth::user();
        $existing = $user->subscriptions()->latest()->first();

        return view('frontend.plans', compact('user', 'existing'));
    }



    /**
     * Save Elite Request (Pending)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'plan_name' => 'required|string|max:100',
            'duration'  => 'required|string|max:50',
            'reason'    => 'nullable|string|max:1000',
        ]);

        Subscription::create([
            'user_id'      => $user->id,
            'plan_name'    => $data['plan_name'],
            'duration'     => $data['duration'],
            'reason'       => $data['reason'], // ⭐ FIX: Save reason
            'status'       => 'Pending',
            'requested_on' => now(),
        ]);

        return back()->with('success', 'Your subscription request has been sent. We will review and upgrade your account manually.');
    }
}
