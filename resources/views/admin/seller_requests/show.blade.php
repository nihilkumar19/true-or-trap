@extends('admin.layouts.admin')

@section('title','Seller Request Details')

@section('content')

<h3>Seller Collaboration Details</h3>

<a href="{{ route('admin.seller-requests.index') }}" class="btn btn-secondary btn-sm mb-3">
    ← Back to Requests
</a>

<div class="card">
    <div class="card-body">

        <p><strong>Business Name:</strong> {{ $requestData->business_name }}</p>

        <p><strong>Contact Person:</strong> {{ $requestData->contact_person }}</p>

        <p><strong>Phone:</strong> {{ $requestData->phone }}</p>

        <p><strong>Email:</strong> {{ $requestData->email }}</p>

        <p><strong>Social Links:</strong> {{ $requestData->social_links }}</p>

        <p><strong>Website:</strong> {{ $requestData->website }}</p>

        <p><strong>Offer Link:</strong>
            <a href="{{ $requestData->offer_link }}" target="_blank">
                {{ $requestData->offer_link }}
            </a>
        </p>

        <p><strong>Message:</strong><br>{{ $requestData->message }}</p>

        @if($requestData->attachment)
            <p><strong>Attachment:</strong></p>
            <img src="{{ asset($requestData->attachment) }}" style="max-width:250px" class="img-thumbnail">
        @endif

        <hr>

        {{-- Status Update --}}
        <form action="{{ route('admin.seller-requests.update', $requestData->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="pending"   {{ $requestData->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="reviewed"  {{ $requestData->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                <option value="approved"  {{ $requestData->status == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected"  {{ $requestData->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>

            <button class="btn btn-primary">Update Status</button>
        </form>

    </div>
</div>

@endsection
