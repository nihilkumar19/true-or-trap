<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ArticleOffer;

class OfferController extends Controller
{
    /**
     * Show single offer by SEO-friendly slug.
     * Example: /{category}/{slug}
     */

    // Show single offer
    public function show($categorySlug, $slug)
    {
        $offer = ArticleOffer::with('category')
            ->where('slug', $slug)
            ->whereHas('category', fn($cat) => $cat->where('slug', $categorySlug))
            ->where('is_enabled', true)
            ->firstOrFail();

        // 👁 Increment view count
        $offer->increment('views');

        return view('frontend.offer', compact('offer'));
    }
}
