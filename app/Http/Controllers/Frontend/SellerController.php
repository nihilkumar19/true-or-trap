<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SellerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SellerController extends Controller
{
    /**
     * Show Seller Collaboration Form
     */
    public function showForm()
{
    return view('frontend.seller_form');
}


    /**
     * Submit Seller Form
     */
    public function submitForm(Request $req)
    {
        // ✅ Validate fields
        $data = $req->validate([
            'business_name'   => 'required|string|max:255',
            'contact_person'  => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'email'           => 'required|email',
            'social_links'    => 'nullable|string',
            'website'         => 'nullable|url',
            'offer_link'      => 'nullable|url',
            'message'         => 'nullable|string',
            'attachment'      => 'nullable|file|max:4096',
            'terms'           => 'required',
        ]);

        // ✅ Handle attachment upload
        if ($req->hasFile('attachment')) {
            $file = $req->file('attachment');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/seller/'), $name);
            $data['attachment'] = $name;  // store only file name
        }

        // ✅ Save in DB
        $seller = SellerRequest::create($data);

        // OPTIONAL: Email admin
        /*
        Mail::raw("New Seller Collaboration Request from: {$seller->business_name}", function($msg) {
            $msg->to('admin@example.com')->subject('New Seller Collaboration Request');
        });
        */

        return back()->with('success', 'Your request has been submitted. Our team will contact you soon.');
    }
}
