<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ArticleOffer;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = ArticleOffer::where('is_enabled', true)->where('status', 1);

        // search q
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('title', 'like', "%{$q}%")
                  ->orWhereHas('category', fn($c) => $c->where('name','like',"%{$q}%"));
        }

        // filter final statement
        if ($request->filled('final')) {
            $query->where('final_statement', $request->final);
        }

        // sort
        $sort = $request->get('sort', 'latest');
        if ($sort === 'views') $query->orderByDesc('views'); else $query->orderByDesc('created_at');

        $offers = $query->paginate(15)->withQueryString();

        return view('frontend.offers_index', compact('offers'));
    }
}
