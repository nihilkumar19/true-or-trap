<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

// Admin Settings Controller
class SettingController extends Controller
{
    // Show settings page
    public function index()
    {
        $settings = [
            'site_logo'         => Setting::getValue('site_logo'),
            'favicon'           => Setting::getValue('favicon'),
            'seo_title'         => Setting::getValue('seo_title'),
            'seo_description'   => Setting::getValue('seo_description'),
            'announcement_text' => Setting::getValue('announcement_text'),
            'banner_image'      => Setting::getValue('banner_image'),
            'banner_link'       => Setting::getValue('banner_link'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    // Update general settings
    public function update(Request $request)
    {
        $validated = $request->validate([
            'seo_title'         => 'nullable|string|max:255',
            'seo_description'   => 'nullable|string|max:500',
            'announcement_text' => 'nullable|string|max:255',
            'banner_link'       => 'nullable|url',
            'site_logo'         => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'favicon'           => 'nullable|image|mimes:png,ico|max:1024',
            'banner_image'      => 'nullable|image|mimes:png,jpg,jpeg|max:4096',
        ]);

        foreach (['seo_title','seo_description','announcement_text','banner_link'] as $key) {
            Setting::setValue($key, $request->$key);
        }

        // File uploads
        foreach (['site_logo', 'favicon', 'banner_image'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $fileName = $fileKey . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/settings'), $fileName);
                Setting::setValue($fileKey, 'uploads/settings/' . $fileName);
            }
        }

        return back()->with('success', '✅ Settings updated successfully.');
    }

    // Update admin password
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($validated['current_password'], $admin->password)) {
            return back()->with('error', '❌ Current password incorrect.');
        }

        $admin->password = Hash::make($validated['new_password']);
        $admin->save();

        return back()->with('success', '✅ Password updated successfully.');
    }
}
