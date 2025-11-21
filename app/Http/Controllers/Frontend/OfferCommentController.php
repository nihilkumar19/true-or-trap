<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ArticleOffer;
use App\Models\OfferComment;
use Illuminate\Http\Request;

class OfferCommentController extends Controller
{
    /**
     * Store user comment for an offer.
     * Comment is NOT shown publicly – only visible in admin panel.
     */
    public function store($offerId, Request $request)
    {
        // Validate input (text only as per requirement)
        $data = $request->validate([
            'comment_text' => 'required|string|max:1000',
        ]);

        // Ensure offer exists and is enabled/public
        $offer = ArticleOffer::where('id', $offerId)
            ->where('is_enabled', true)
            ->where('status', 1)
            ->firstOrFail();

        // Create comment (no public display)
        OfferComment::create([
            'offer_id'     => $offer->id,
            'user_id'      => null,               // later you can link logged-in user
            'name'         => null,               // or collect in future
            'email'        => null,
            'phone'        => null,
            'comment_text' => $data['comment_text'],
            'is_reviewed'  => false,              // admin will review later
        ]);

        return back()->with('success', 'Your feedback has been recorded.');
    }
}
