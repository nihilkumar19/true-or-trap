<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ArticleOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ReportAdminController extends Controller
{
    /**
     * List all reports
     */
    public function index()
    {
        $reports = Report::orderByDesc('id')->paginate(20);
        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Show single report
     */
    public function show($id)
    {
        $report = Report::findOrFail($id);
        return view('admin.reports.show', compact('report'));
    }

    /**
     * Update report status
     */
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->status = $request->status ?? 'pending';
        $report->save();

        return back()->with('success', 'Report updated successfully.');
    }

    /**
     * Delete report
     */
    public function destroy($id)
    {
        Report::findOrFail($id)->delete();
        return back()->with('success', 'Report deleted successfully.');
    }

    /**
     * ⭐ Convert Report → Article Draft
     */
    public function convert($id)
    {
        $report = Report::findOrFail($id);

        // fallback category (your main category)
        $defaultCategory = 1;

        // create draft article
        $draft = ArticleOffer::create([
            'title'         => 'Draft from Report #' . $report->id,
            'slug'          => 'draft-' . $report->id . '-' . time(),
            'category_id'   => $defaultCategory,
            'description'   => $report->description,
            'is_enabled'    => false,
            'status'        => 0,     // not published
            'final_statement' => 3,   // under verification
            'views'         => 0,
            'created_by'    => auth('admin')->id(),
        ]);

        return redirect()->route('admin.offers.edit', $draft->id)
            ->with('success', 'Draft created from report!');
    }

    /**
     * ⭐ Send Email Notification When Report is Submitted
     * (Call this from FRONTEND Report Submit controller)
     */
    public static function notifyAdmin($report)
    {
        Mail::raw(
            'New report submitted: ' . $report->offer_link,
            function ($msg) {
                $msg->to('admin@example.com')
                    ->subject('New Report Submitted');
            }
        );
    }
}
