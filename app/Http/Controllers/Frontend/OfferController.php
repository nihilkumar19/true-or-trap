<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ArticleOffer;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    /**
     * Show single offer by SEO-friendly slug.
     * Example: /{category}/{slug}
     */
    public function show($categorySlug, $slug)
    {
        // Fetch offer
        $offer = ArticleOffer::with('category')
            ->where('slug', $slug)
            ->whereHas('category', fn($cat) => $cat->where('slug', $categorySlug))
            ->where('is_enabled', true)
            ->firstOrFail();

        // Increase views
        $offer->increment('views');

        // Check user
        $user = Auth::user();
        $locked = false;

        /**
         * ⭐ ELITE LOCK LOGIC
         * If offer is elite content:
         *  - Lock if user is NOT logged in
         *  - OR logged in but NOT elite
         */
        if ($offer->is_elite_content) {
            if (!$user || !$user->is_elite) {
                $locked = true;
            }
        }

        // Return view with lock status
        return view('frontend.offer', compact('offer', 'locked'));
    }
}
