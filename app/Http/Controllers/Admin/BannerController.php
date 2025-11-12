<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    // List all banners
    public function index()
    {
        $banners = Banner::orderBy('order_no')->get();
        return view('admin.banners.index', compact('banners'));
    }

    // Show create form
    public function create()
    {
        return view('admin.banners.create');
    }

    // Store banner
    public function store(Request $request)
    {
        $data = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'link' => 'nullable|url|max:500',
            'order_no' => 'nullable|integer|min:1|max:100',
        ]);

        // Upload image
        $file = $request->file('image');
        $name = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads/banners'), $name);
        $data['image'] = 'uploads/banners/' . $name;

        Banner::create($data);

        return redirect()->route('admin.banners.index')->with('success', '✅ Banner added successfully.');
    }

    // Edit banner
    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    // Update banner
    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'link' => 'nullable|url|max:500',
            'order_no' => 'nullable|integer|min:1|max:100',
        ]);

        if ($request->hasFile('image')) {
            if ($banner->image && File::exists(public_path($banner->image))) {
                File::delete(public_path($banner->image));
            }

            $file = $request->file('image');
            $name = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/banners'), $name);
            $data['image'] = 'uploads/banners/' . $name;
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', '✅ Banner updated successfully.');
    }

    // Delete banner
    public function destroy(Banner $banner)
    {
        if ($banner->image && File::exists(public_path($banner->image))) {
            File::delete(public_path($banner->image));
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', '🗑 Banner deleted successfully.');
    }
}
