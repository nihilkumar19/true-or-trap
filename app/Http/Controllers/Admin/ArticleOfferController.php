<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleOffer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ArticleOfferController extends Controller
{
    /** Generate unique slug */
    protected function makeSlug(string $title, $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $orig = $slug;
        $i = 1;

        while (
            ArticleOffer::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $orig . '-' . $i++;
        }

        return $slug;
    }

    /** List all offers */
    public function index(Request $request)
    {
        $query = ArticleOffer::with('category');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('title', 'like', "%{$q}%")
                  ->orWhereHas('category', fn($cat) => $cat->where('name', 'like', "%{$q}%"));
        }

        if ($request->filled('status')) {
            $query->where('final_statement', $request->status);
        }

        $sort = $request->get('sort', 'latest');
        if ($sort === 'views') {
            $query->orderByDesc('views');
        } elseif ($sort === 'oldest') {
            $query->orderBy('created_at');
        } else {
            $query->orderByDesc('created_at');
        }

        $offers = $query->paginate(15)->appends($request->query());

        return view('admin.offers.index', compact('offers'));
    }

    /** Create offer form */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        $falseOptions = [
            'Price Mismatch',
            'Stock Not Available',
            'Fake / Misleading Offer',
            'Offline-Only Offer Trap',
            'Partial Truth',
        ];

        return view('admin.offers.create', compact('categories', 'falseOptions'));
    }

    /** Store offer */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'social_link'      => 'nullable|url|max:1000',
            'thumbnail'        => 'nullable|image|max:4096',
            'description'      => 'nullable|string',
            'final_statement'  => 'required|in:1,2,3',
            'trending_week'    => 'nullable|boolean',
            'trending_month'   => 'nullable|boolean',
            'is_enabled'       => 'nullable|boolean',
            'is_elite_content' => 'nullable|boolean',   // ⭐ NEW
            'subsequent_info'  => 'nullable|array',
            'subsequent_info.*'=> 'string',
            'display_order'    => 'nullable|integer',
            'seo_title'        => 'nullable|string|max:255',
            'seo_description'  => 'nullable|string|max:500',
        ]);

        // ⭐ Trending Logic
        if ($request->trending_week) {
            $data['trending_week'] = 1;
            $data['trending_month'] = 0;
        } elseif ($request->trending_month) {
            $data['trending_week'] = 0;
            $data['trending_month'] = 1;
        } else {
            $data['trending_week'] = 0;
            $data['trending_month'] = 0;
        }

        // ⭐ Elite Content
        $data['is_elite_content'] = (bool)($data['is_elite_content'] ?? false);

        // Slug
        $data['slug'] = $this->makeSlug($data['title']);

        // Thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/articles'), $name);
            $data['thumbnail'] = 'uploads/articles/' . $name;
        }

        // Convert tags to CSV
        $data['subsequent_info'] = !empty($data['subsequent_info'])
            ? implode(',', $data['subsequent_info'])
            : null;

        // Defaults
        $data['is_enabled'] = (bool)($data['is_enabled'] ?? true);
        $data['views']      = 0;
        $data['created_by'] = auth('admin')->id();
        $data['display_order'] = $data['display_order'] ?? 1;

        ArticleOffer::create($data);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offer created successfully.');
    }

    /** Edit offer */
    public function edit(ArticleOffer $offer)
    {
        $categories = Category::orderBy('name')->get();

        $falseOptions = [
            'Price Mismatch',
            'Stock Not Available',
            'Fake / Misleading Offer',
            'Offline-Only Offer Trap',
            'Partial Truth',
        ];

        $selected = $offer->subsequent_info ? explode(',', $offer->subsequent_info) : [];

        return view('admin.offers.edit', compact('offer', 'categories', 'falseOptions', 'selected'));
    }

    /** Update offer */
    public function update(Request $request, ArticleOffer $offer)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'social_link'      => 'nullable|url|max:1000',
            'thumbnail'        => 'nullable|image|max:4096',
            'description'      => 'nullable|string',
            'final_statement'  => 'required|in:1,2,3',
            'subsequent_info'  => 'nullable|array',
            'seo_title'        => 'nullable|string|max:255',
            'seo_description'  => 'nullable|string|max:500',
            'display_order'    => 'nullable|integer',
            'is_enabled'       => 'nullable|boolean',
            'is_elite_content' => 'nullable|boolean',   // ⭐ NEW
            'trending_type'    => 'nullable|string'
        ]);

        // ⭐ Trending Logic
        $type = $request->input('trending_type', 'none');

        if ($type === 'week') {
            $data['trending_week'] = 1;
            $data['trending_month'] = 0;
        } elseif ($type === 'month') {
            $data['trending_week'] = 0;
            $data['trending_month'] = 1;
        } else {
            $data['trending_week'] = 0;
            $data['trending_month'] = 0;
        }

        // ⭐ Elite Content
        $data['is_elite_content'] = (bool)($data['is_elite_content'] ?? false);

        // Update slug only if title changed
        if ($offer->title !== $data['title']) {
            $data['slug'] = $this->makeSlug($data['title'], $offer->id);
        }

        // Thumbnail replacement
        if ($request->hasFile('thumbnail')) {

            if ($offer->thumbnail && File::exists(public_path($offer->thumbnail))) {
                File::delete(public_path($offer->thumbnail));
            }

            $file = $request->file('thumbnail');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/articles'), $name);

            $data['thumbnail'] = 'uploads/articles/'.$name;
        }

        // Convert tags to CSV
        $data['subsequent_info'] = !empty($data['subsequent_info'])
            ? implode(',', $data['subsequent_info'])
            : null;

        // Defaults
        $data['is_enabled'] = (bool)($data['is_enabled'] ?? true);
        $data['display_order'] = $data['display_order'] ?? $offer->display_order;

        // SAVE
        $offer->update($data);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offer updated successfully.');
    }
    public function destroy($id)
{
    $offer = ArticleOffer::findOrFail($id);

    // delete image if exists
    if ($offer->image && file_exists(public_path($offer->image))) {
        @unlink(public_path($offer->image));
    }

    $offer->delete();

    return redirect()->route('admin.offers.index')
        ->with('success', 'Offer deleted successfully.');
}

}
