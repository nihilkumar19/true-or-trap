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
     */
    public function store($offerId, Request $request)
    {
        // Validate comment
        $data = $request->validate([
            'comment_text' => 'required|string|max:1000',
        ]);

        // Check offer exists and is public
        $offer = ArticleOffer::where('id', $offerId)
            ->where('is_enabled', true)
            ->where('status', 1)
            ->firstOrFail();

        $user = auth()->user(); // logged-in user

        // Save comment with correct column names
        OfferComment::create([
            'offer_id'     => $offer->id,
            'user_id'      => $user?->id,       // save logged user id
            'user_name'    => $user?->name,     // correct column
            'user_email'   => $user?->email,    // correct column
            'user_phone'   => $user?->phone,    // correct column
            'comment_text' => $data['comment_text'],
            'is_reviewed'  => 0,                // pending review
        ]);

        return back()->with('success', 'Your feedback has been recorded.');
    }
}
