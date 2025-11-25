<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ArticleOffer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Banners
        $banners = Banner::where('is_enabled', 1)
                        ->orderBy('order_no')
                        ->get();

        // Categories
        $categories = Category::orderBy('display_order')->get();

        // Latest Offers
        $latest = ArticleOffer::where('is_enabled', 1)
                    ->where('status', 1)
                    ->orderByDesc('created_at')
                    ->limit(8)
                    ->get();

        // True Offers
        $trueOffers = ArticleOffer::where('final_statement', 1)
                        ->where('is_enabled', 1)
                        ->where('status', 1)
                        ->orderByDesc('created_at')
                        ->limit(8)
                        ->get();

        // ⭐⭐ FIXED — Show ONLY manually selected WEEK trending
        $trendingWeek = ArticleOffer::where('is_enabled', 1)
                            ->where('status', 1)
                            ->where('trending_week', 1)
                            ->orderByDesc('created_at')
                            ->limit(8)
                            ->get();

        // ⭐⭐ FIXED — Show ONLY manually selected MONTH trending
        $trendingMonth = ArticleOffer::where('is_enabled', 1)
                            ->where('status', 1)
                            ->where('trending_month', 1)
                            ->orderByDesc('created_at')
                            ->limit(8)
                            ->get();

        // Top True Offers
        $topTrue = ArticleOffer::where('final_statement', 1)
                        ->where('is_enabled', 1)
                        ->where('status', 1)
                        ->orderByDesc('views')
                        ->limit(8)
                        ->get();

        // Top False Offers
        $topFalse = ArticleOffer::where('final_statement', 2)
                        ->where('is_enabled', 1)
                        ->where('status', 1)
                        ->orderByDesc('views')
                        ->limit(8)
                        ->get();

        return view('frontend.home', compact(
            'banners',
            'categories',
            'latest',
            'trueOffers',
            'trendingWeek',
            'trendingMonth',
            'topTrue',
            'topFalse'
        ));
    }
}
