<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionAdminController extends Controller
{
    /**
     * SHOW ALL SUBSCRIPTIONS
     */
    public function index()
    {
        $subscriptions = Subscription::with('user')
            ->orderByDesc('id')
            ->get();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    /**
     * SHOW SINGLE SUBSCRIPTION
     */
    public function show($id)
    {
        $subscription = Subscription::with('user')->findOrFail($id);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    /**
     * UPDATE → APPROVE / EXPIRE / REJECT
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,expired,rejected'
        ]);

        $subscription = Subscription::with('user')->findOrFail($id);

        // update status
        $subscription->status = $request->status;
        $subscription->approved_on = now();

        /**
         * ⭐ APPROVE
         */
        if ($request->status === 'active') {

            $today = Carbon::today();
            $durationDays = $this->convertDurationToDays($subscription->duration);

            $subscription->starts_at = $today;
            $subscription->ends_at = $today->clone()->addDays($durationDays);
            $subscription->valid_till = $subscription->ends_at;

            // Only elite access gives elite status
            if ($subscription->plan_name === "Elite Access") {
                $subscription->user->update(['is_elite' => 1]);
            }
        }

        /**
         * ⭐ REJECT
         */
        if ($request->status === 'rejected') {

            // Only remove elite if the rejected plan is actually elite
            if ($subscription->plan_name === "Elite Access") {
                $subscription->user->update(['is_elite' => 0]);
            }
        }

        /**
         * ⭐ EXPIRED
         */
        if ($request->status === 'expired') {
            if ($subscription->plan_name === "Elite Access") {
                $subscription->user->update(['is_elite' => 0]);
            }
        }

        $subscription->save();

        return back()->with('success', 'Subscription updated successfully.');
    }

    /**
     * DELETE
     */
    public function destroy($id)
    {
        Subscription::destroy($id);
        return back()->with('success', 'Subscription deleted successfully.');
    }

    /**
     * Convert duration to days
     */
    private function convertDurationToDays($duration)
    {
        return match ($duration) {
            '1 Month' => 30,
            '3 Months' => 90,
            '6 Months' => 180,
            '10 Days' => 10,
            '30 Days' => 30,
            default => 30
        };
    }
}
