<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;       // if you have a Banner model
use App\Models\Category;
use App\Models\ArticleOffer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Banners (ordered)
        $banners = Banner::orderBy('order_no')->get();

        // Categories (show all)
        $categories = Category::orderBy('display_order')->get();

        // Latest verified posts (published and enabled)
        $latest = ArticleOffer::where('is_enabled', true)
                    ->where('status', 1) // published
                    ->orderByDesc('created_at')
                    ->limit(8)
                    ->get();

        // True offers in last 7 days
        $weekAgo = Carbon::now()->subDays(7);
        $trueOffers = ArticleOffer::where('final_statement', 1)
                     ->where('is_enabled', true)
                     ->where('status', 1)
                     ->where('created_at', '>=', $weekAgo)
                     ->orderByDesc('created_at')
                     ->limit(8)
                     ->get();

        // This week trending (either flagged or top views in last 7 days)
        $trendingWeek = ArticleOffer::where('is_enabled', true)
                        ->where('status', 1)
                        ->where(function($q) use ($weekAgo) {
                            $q->where('trending_week', true)
                              ->orWhere('created_at', '>=', $weekAgo);
                        })
                        ->orderByDesc('views')
                        ->limit(8)
                        ->get();

        // This month trending (30 days)
        $monthAgo = Carbon::now()->subDays(30);
        $trendingMonth = ArticleOffer::where('is_enabled', true)
                          ->where('status', 1)
                          ->where(function($q) use ($monthAgo) {
                              $q->where('trending_month', true)
                                ->orWhere('created_at', '>=', $monthAgo);
                          })
                          ->orderByDesc('views')
                          ->limit(8)
                          ->get();

        // Top True Offers (highest viewed true offers)
        $topTrue = ArticleOffer::where('final_statement', 1)
                    ->where('is_enabled', true)
                    ->where('status', 1)
                    ->orderByDesc('views')
                    ->limit(8)
                    ->get();

        // Top False Offers
        $topFalse = ArticleOffer::where('final_statement', 2)
                    ->where('is_enabled', true)
                    ->where('status', 1)
                    ->orderByDesc('views')
                    ->limit(8)
                    ->get();

        return view('frontend.home', compact(
            'banners','categories','latest','trueOffers','trendingWeek','trendingMonth','topTrue','topFalse'
        ));
    }
}
