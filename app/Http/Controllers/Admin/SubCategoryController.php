<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = SubCategory::with('category')
            ->orderBy('category_id')
            ->orderBy('display_order')
            ->get();

        return view('admin.subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'icon'           => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'display_order'  => 'required|integer|min:1|max:10|unique:subcategories,display_order,NULL,id,category_id,' . $request->category_id,
        ]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/subcategories'), $fileName);
            $validated['icon'] = 'uploads/subcategories/'.$fileName;
        }

        SubCategory::create($validated);

        return redirect()->route('admin.subcategories.index')->with('success', '✅ Sub Category added successfully.');
    }

    public function edit(SubCategory $subcategory)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.subcategories.edit', compact('subcategory','categories'));
    }

    public function update(Request $request, SubCategory $subcategory)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'icon'           => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'display_order'  => 'required|integer|min:1|max:10|unique:subcategories,display_order,' . $subcategory->id . ',id,category_id,' . $request->category_id,
        ]);

        if ($request->hasFile('icon')) {
            if ($subcategory->icon && file_exists(public_path($subcategory->icon))) {
                unlink(public_path($subcategory->icon));
            }

            $file = $request->file('icon');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/subcategories'), $fileName);
            $validated['icon'] = 'uploads/subcategories/'.$fileName;
        }

        $subcategory->update($validated);

        return redirect()->route('admin.subcategories.index')->with('success', '✅ Sub Category updated successfully.');
    }

    public function destroy(SubCategory $subcategory)
    {
        if ($subcategory->icon && file_exists(public_path($subcategory->icon))) {
            unlink(public_path($subcategory->icon));
        }

        $subcategory->delete();

        return back()->with('success', '🗑 Sub Category deleted successfully.');
    }
}
