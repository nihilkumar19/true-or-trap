<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ArticleOffer;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $query = ArticleOffer::where('category_id', $category->id)
                  ->where('is_enabled', true)
                  ->where('status', 1);

        // 🔍 Search within category
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        // 🔽 Sorting
        $sort = $request->get('sort', 'latest');

        if ($sort === 'views') {
            $query->orderByDesc('views');
        } else {
            $query->orderByDesc('created_at');
        }

        $offers = $query->paginate(12)->withQueryString();

        return view('frontend.category', compact('category','offers'));
    }
}
