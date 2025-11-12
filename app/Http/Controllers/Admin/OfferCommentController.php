<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferComment;
use Illuminate\Http\Request;

class OfferCommentController extends Controller
{
    // List with filters (by reviewed / offer)
    public function index(Request $request)
    {
        $query = OfferComment::with(['offer:id,title,slug', 'user:id,name,email']);

        if ($request->filled('reviewed')) {
            $query->where('is_reviewed', (bool)$request->boolean('reviewed'));
        }

        if ($request->filled('offer_id')) {
            $query->where('offer_id', $request->offer_id);
        }

        $comments = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.comments.index', compact('comments'));
    }

    // Mark reviewed / unreviewed (PATCH)
    public function update(Request $request, OfferComment $comment)
    {
        $data = $request->validate([
            'is_reviewed' => 'required|boolean',
        ]);

        $comment->update(['is_reviewed' => $data['is_reviewed']]);

        return back()->with('success', $data['is_reviewed'] ? 'Marked reviewed.' : 'Marked unreviewed.');
    }

    // Delete
    public function destroy(OfferComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
