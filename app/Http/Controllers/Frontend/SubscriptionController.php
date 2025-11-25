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
     * Show all available plans
     */
    public function index()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();

        $user = Auth::user();
        $currentSubscription = null;

        if ($user) {
            $currentSubscription = Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->orderByDesc('id')
                ->first();
        }

        return view('frontend.plans', compact('plans', 'currentSubscription'));
    }


    /**
     * STEP 1 → Purchase PAGE (summary page)
     */
    public function purchasePage($planId)
    {
        $plan = SubscriptionPlan::findOrFail($planId);

        return view('frontend.purchase', compact('plan'));
    }


    /**
     * STEP 2 → Confirm Purchase (save in DB)
     */
    public function purchaseConfirm($planId)
    {
        $plan = SubscriptionPlan::findOrFail($planId);
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('google.login');
        }

        // Cancel previous active subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        // Create new subscription
        $today = Carbon::today();
        $endDate = (clone $today)->addDays($plan->duration_days);

        Subscription::create([
            'user_id'   => $user->id,
            'plan_id'   => $plan->id,
            'status'    => 'active',
            'starts_at' => $today,
            'ends_at'   => $endDate,
        ]);

        return redirect()->route('user.myplan')
            ->with('success', 'You have successfully subscribed to: ' . $plan->name);
    }


    /**
     * USER → My Plan Page
     */
    public function myPlan()
    {
        $user = Auth::user();

        $subscription = Subscription::where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();

        return view('frontend.my-plan', compact('subscription'));
    }
}
