<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReportController extends Controller
{
    public function form()
    {
        return view('frontend.report');
    }

    public function submit(Request $req)
    {
        $data = $req->validate([
            'offer_link'  => 'required|url',
            'platform'    => 'required',
            'description' => 'nullable|string',
            'user_name'   => 'nullable|string',
            'contact'     => 'nullable|string',
            'user_opinion' => 'required|string',
            'screenshot'  => 'nullable|file|max:4096',
        ]);

        // Handle file upload
        if ($req->hasFile('screenshot')) {
            $file = $req->file('screenshot');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/reports/'), $name);
            $data['screenshot'] = $name;
        }

        // Save report
        $report = Report::create($data);

        // Send email to admin
        Mail::raw('New report submitted: ' . $report->offer_link, function ($msg) {
            $msg->to('admin@example.com')  // CHANGE EMAIL
                ->subject('New Offer Report Submitted');
        });

        return back()->with('success', 'Thank you! Our team will review this offer.');
    }
}
