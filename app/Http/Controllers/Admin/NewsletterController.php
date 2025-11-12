<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Display all newsletter subscribers
     */
    public function index()
    {
        $subscribers = Newsletter::orderByDesc('created_at')->paginate(20);
        return view('admin.newsletters.index', compact('subscribers'));
    }

    /**
     * Delete a subscriber
     */
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();
        return redirect()->route('admin.newsletters.index')
            ->with('success', '🗑 Subscriber deleted successfully.');
    }
}
