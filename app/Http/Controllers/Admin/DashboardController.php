<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleOffer;
use App\Models\Category;
use App\Models\Report;
use App\Models\SellerRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // TOP METRIC CARDS
        // ==========================
        $stats = [
            'offers'          => ArticleOffer::count(),
            'reports'         => Report::count(),
            'seller_requests' => SellerRequest::count(),
            'users'           => User::count(),
        ];

        // ==========================
        // LAST 7 DAYS DATA
        // ==========================
        $dates       = [];
        $usersChart  = [];
        $reportsChart= [];
        $offersChart = [];

        $start = Carbon::today()->subDays(6);

        for ($i = 0; $i < 7; $i++) {
            $date = (clone $start)->addDays($i);
            $label = $date->format('Y-m-d');

            $dates[]        = $label;
            $usersChart[]   = User::whereDate('created_at', $date)->count();
            $reportsChart[] = Report::whereDate('created_at', $date)->count();
            $offersChart[]  = ArticleOffer::whereDate('created_at', $date)->count();
        }

        // ==========================
        // OFFER VERIFICATION STATUS
        // final_statement: 1=true, 2=false, 3=under review (assumption)
        // ==========================
        $offer_true  = ArticleOffer::where('final_statement', 1)->count();
        $offer_false = ArticleOffer::where('final_statement', 2)->count();
        $offer_check = ArticleOffer::where('final_statement', 3)->count();

        // ==========================
        // PLATFORM DISTRIBUTION (Reports)
        // ==========================
        $platformAgg = Report::select('platform', DB::raw('COUNT(*) as total'))
            ->groupBy('platform')
            ->orderByDesc('total')
            ->get();

        $platform_labels = $platformAgg->pluck('platform')->toArray();
        $platform_data   = $platformAgg->pluck('total')->toArray();

        // ==========================
        // TOP 5 VIEWED OFFERS
        // ==========================
        $topOffers = ArticleOffer::orderByDesc('views')
            ->take(5)
            ->get(['title', 'views']);

        $topOffersLabels = $topOffers->pluck('title')->toArray();
        $topOffersViews  = $topOffers->pluck('views')->toArray();

        // ==========================
        // TOP CATEGORIES BY OFFER COUNT
        // ==========================
        // assumes Category has relation: public function offers() { return $this->hasMany(ArticleOffer::class); }
        $categoriesAgg = Category::withCount('offers')
            ->orderByDesc('offers_count')
            ->take(5)
            ->get();

        $categoriesLabels = $categoriesAgg->pluck('name')->toArray();
        $categoriesData   = $categoriesAgg->pluck('offers_count')->toArray();

        // ==========================
        // RETURN VIEW
        // ==========================
        return view('admin.dashboard', compact(
            'stats',
            'dates',
            'usersChart',
            'reportsChart',
            'offersChart',
            'offer_true',
            'offer_false',
            'offer_check',
            'platform_labels',
            'platform_data',
            'topOffersLabels',
            'topOffersViews',
            'categoriesLabels',
            'categoriesData'
        ));
    }
}
