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
    /** 
     * Generate a unique slug for offers.
     */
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

    /**
     * 🧭 Display all offers — now supports Search, Filter, and Sort
     */
    public function index(Request $request)
    {
        $query = ArticleOffer::with('category');

        // 🔍 Search (title or category name)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhereHas('category', fn($cat) => $cat->where('name', 'like', "%{$q}%"));
            });
        }

        // ⚙️ Filter by Final Statement
        if ($request->filled('status')) {
            $query->where('final_statement', $request->status);
        }

        // 🔽 Sorting
        $sort = $request->get('sort', 'latest');
        if ($sort === 'views') {
            $query->orderByDesc('views');
        } elseif ($sort === 'oldest') {
            $query->orderBy('created_at');
        } else {
            $query->orderByDesc('created_at');
        }

        // 📄 Paginate and preserve query
        $offers = $query->paginate(15)->appends($request->query());

        return view('admin.offers.index', compact('offers'));
    }

    /** 
     * Show the form to create a new offer
     */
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

    /** 
     * Store a newly created offer
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'social_link'      => 'nullable|url|max:1000',
            'thumbnail'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'description'      => 'nullable|string',
            'final_statement'  => 'required|in:1,2,3',
            'trending_week'    => 'nullable|boolean',
            'trending_month'   => 'nullable|boolean',
            'is_enabled'       => 'nullable|boolean',
            'subsequent_info'  => 'nullable|array',
            'subsequent_info.*'=> 'string',
            'status'           => 'nullable|in:0,1,2',
            'display_order'    => 'nullable|integer|min:1|max:100',
            'seo_title'        => 'nullable|string|max:255',
            'seo_description'  => 'nullable|string|max:500',
        ]);

        // ✅ Auto-generate slug
        $data['slug'] = $this->makeSlug($data['title']);

        // ✅ Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $name = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/articles'), $name);
            $data['thumbnail'] = 'uploads/articles/' . $name;
        }

        // ✅ Convert subsequent_info to comma-separated string
        $data['subsequent_info'] = !empty($data['subsequent_info'])
            ? implode(',', $data['subsequent_info'])
            : null;

        // ✅ Default Values
        $data['trending_week']  = (bool) ($data['trending_week'] ?? false);
        $data['trending_month'] = (bool) ($data['trending_month'] ?? false);
        $data['is_enabled']     = (bool) ($data['is_enabled'] ?? true);
        $data['status']         = $data['status'] ?? 0;
        $data['views']          = 0; // used for tracking view count
        $data['created_by']     = auth('admin')->id() ?? null;
        $data['display_order']  = $data['display_order'] ?? 1;

        ArticleOffer::create($data);

        return redirect()->route('admin.offers.index')
            ->with('success', '✅ Offer created successfully.');
    }

    /** 
     * Show edit form
     */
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

    /** 
     * Update offer
     */
    public function update(Request $request, ArticleOffer $offer)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'social_link'      => 'nullable|url|max:1000',
            'thumbnail'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'description'      => 'nullable|string',
            'final_statement'  => 'required|in:1,2,3',
            'trending_week'    => 'nullable|boolean',
            'trending_month'   => 'nullable|boolean',
            'is_enabled'       => 'nullable|boolean',
            'subsequent_info'  => 'nullable|array',
            'subsequent_info.*'=> 'string',
            'status'           => 'nullable|in:0,1,2',
            'display_order'    => 'nullable|integer|min:1|max:100',
            'seo_title'        => 'nullable|string|max:255',
            'seo_description'  => 'nullable|string|max:500',
        ]);

        // ✅ Update slug only if title changed
        if ($offer->title !== $data['title']) {
            $data['slug'] = $this->makeSlug($data['title'], $offer->id);
        }

        // ✅ Replace thumbnail if new one uploaded
        if ($request->hasFile('thumbnail')) {
            if ($offer->thumbnail && File::exists(public_path($offer->thumbnail))) {
                File::delete(public_path($offer->thumbnail));
            }
            $file = $request->file('thumbnail');
            $name = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/articles'), $name);
            $data['thumbnail'] = 'uploads/articles/' . $name;
        }

        // ✅ Convert array → string
        $data['subsequent_info'] = !empty($data['subsequent_info'])
            ? implode(',', $data['subsequent_info'])
            : null;

        // ✅ Defaults
        $data['trending_week']  = (bool) ($data['trending_week'] ?? false);
        $data['trending_month'] = (bool) ($data['trending_month'] ?? false);
        $data['is_enabled']     = (bool) ($data['is_enabled'] ?? true);
        $data['status']         = $data['status'] ?? $offer->status;
        $data['display_order']  = $data['display_order'] ?? $offer->display_order;

        $offer->update($data);

        return redirect()->route('admin.offers.index')
            ->with('success', '✅ Offer updated successfully.');
    }

    /** 
     * Delete an offer
     */
    public function destroy(ArticleOffer $offer)
    {
        if ($offer->thumbnail && File::exists(public_path($offer->thumbnail))) {
            File::delete(public_path($offer->thumbnail));
        }

        $offer->delete();

        return redirect()->route('admin.offers.index')
            ->with('success', '🗑 Offer deleted successfully.');
    }
}
