<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

// Static Pages Controller 
class PageController extends Controller
{
    // About Us Page 
    public function about()
    {
        return view('frontend.pages.about');
    }

    // Terms and Conditions Page 
    public function terms()
    {
        return view('frontend.pages.terms');
    }

    // Privacy Policy Page 
    public function privacy()
    {
        return view('frontend.pages.privacy');
    }

    // Contact Us Page 
    public function contact()
    {
        return view('frontend.pages.contact');
    }
}
