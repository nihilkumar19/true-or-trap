@extends('admin.layouts.admin')

@section('title', 'Report Details')

@section('content')

<h3>Report Details</h3>

<a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm mb-3">
    ← Back to Reports
</a>

<div class="card">
    <div class="card-body">

        <h5><strong>Platform:</strong> {{ $report->platform }}</h5>

        <p><strong>Offer Link:</strong> 
            <a href="{{ $report->offer_link }}" target="_blank">{{ $report->offer_link }}</a>
        </p>

        <p><strong>User Opinion:</strong> {{ $report->user_opinion }}</p>

        <p><strong>Description:</strong><br>
            {{ $report->description }}
        </p>

        @if($report->attachment)
            <p><strong>Attachment:</strong></p>
            <img src="{{ asset('uploads/reports/' . $report->attachment) }}" 
                 style="max-width:300px;" 
                 class="img-thumbnail">
        @endif

        <hr>

        {{-- Update Status --}}
        <form action="{{ route('admin.reports.update', $report->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="pending"   {{ $report->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="reviewed"  {{ $report->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                    <option value="approved"  {{ $report->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected"  {{ $report->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <button class="btn btn-primary">Update Status</button>
        </form>

        {{-- ⭐ Convert Report → Article Draft --}}
        <form action="{{ route('admin.reports.convert', $report->id) }}" method="GET">
            @csrf
            <button class="btn btn-success mt-3">
                Convert to Article Draft
            </button>
        </form>

    </div>
</div>

@endsection
