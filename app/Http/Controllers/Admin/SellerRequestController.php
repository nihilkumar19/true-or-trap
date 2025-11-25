<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SellerRequestController extends Controller
{
    /** List all seller collaboration requests */
    public function index()
    {
        $requests = SellerRequest::orderByDesc('id')->paginate(20);
        return view('admin.seller_requests.index', compact('requests'));
    }

    /** Show a single request */
    public function show($id)
    {
        $requestData = SellerRequest::findOrFail($id);
        return view('admin.seller_requests.show', compact('requestData'));
    }

    /** Update status + send email */
    public function update(Request $req, $id)
    {
        $requestData = SellerRequest::findOrFail($id);

        $requestData->status = $req->status;
        $requestData->save();

        // Optional: SEND REPLY EMAIL
        if ($req->reply_message) {
            Mail::raw($req->reply_message, function ($msg) use ($requestData) {
                $msg->to($requestData->email)
                    ->subject("Regarding Your Seller Collaboration Request");
            });
        }

        return back()->with('success', 'Status updated and reply sent successfully.');
    }

    /** Delete Request */
    public function destroy($id)
    {
        SellerRequest::findOrFail($id)->delete();
        return back()->with('success', 'Request deleted successfully.');
    }
}
