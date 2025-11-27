@extends('admin.layouts.admin')

@section('title','Report Details')

@section('content')

<a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm mb-3">
    ← Back to Reports
</a>

<div class="card">
    <div class="card-body">

        <h4 class="mb-3">Report Details</h4>

        <p><strong>Platform:</strong> {{ $report->platform }}</p>

        <p><strong>Offer Link:</strong>
            <a href="{{ $report->offer_link }}" target="_blank">
                {{ $report->offer_link }}
            </a>
        </p>

        <p><strong>User Opinion:</strong> {{ $report->user_opinion }}</p>

        <p><strong>Description:</strong><br>
            {{ $report->description ?? '—' }}
        </p>

        <p><strong>User Name:</strong> {{ $report->user_name ?? '—' }}</p>

        <p><strong>Email:</strong> {{ $report->email }}</p>

        <p><strong>Phone:</strong> {{ $report->phone }}</p>

        @if($report->screenshot)
            <p><strong>Screenshot:</strong></p>
            <img src="{{ asset('uploads/reports/' . $report->screenshot) }}" 
                 class="img-fluid img-thumbnail mb-3"
                 style="max-width: 350px;">
        @endif

        <hr>

        {{-- Update Status --}}
        <form action="{{ route('admin.reports.update', $report->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="Pending"   {{ $report->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Reviewed"  {{ $report->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                <option value="Approved"  {{ $report->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Rejected"  {{ $report->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>

            <button class="btn btn-primary">Update Status</button>
        </form>

        <a href="{{ route('admin.reports.convert', $report->id) }}"
           class="btn btn-success mt-3">
           Convert to Article Draft
        </a>

    </div>
</div>

@endsection
