<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

// Admin Category Management Controller
class CategoryController extends Controller
{
    // List all categories
    public function index()
    {
        $categories = Category::orderBy('display_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    // Show create category form
    public function create()
    {
        return view('admin.categories.create');
    }

    // Store new category
   public function store(Request $request)
{
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'icon'          => 'nullable|image|mimes:jpg,jpeg,png,svg|max:3072',
        'display_order' => 'required|integer|min:1|max:10|unique:categories,display_order',
    ]);

    if ($request->hasFile('icon')) {
        $file = $request->file('icon');
        $fileName = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/categories'), $fileName);
        $validated['icon'] = 'uploads/categories/'.$fileName;
    }

    // ⭐ Auto-generate slug
    $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);

    Category::create($validated);

    return redirect()->route('admin.categories.index')->with('success','Category Created Successfully!');
}

    // Show edit category form
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Update existing category
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'icon'          => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'display_order' => 'required|integer|min:1|max:10|unique:categories,display_order,' . $category->id,
        ]);

        if ($request->hasFile('icon')) {
            if ($category->icon && file_exists(public_path($category->icon))) {
                unlink(public_path($category->icon));
            }

            $file = $request->file('icon');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/categories'), $fileName);
            $validated['icon'] = 'uploads/categories/'.$fileName;
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success','Category Updated Successfully!');
    }

    // Delete category
    public function destroy(Category $category)
    {
        if ($category->icon && file_exists(public_path($category->icon))) {
            unlink(public_path($category->icon));
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success','Category Deleted Successfully!');
    }
}
