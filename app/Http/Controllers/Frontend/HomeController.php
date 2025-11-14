<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch active banners ordered by order_no for homepage
        $banners = Banner::orderBy('order_no')->get();

        return view('frontend.home', compact('banners'));
    }
}
