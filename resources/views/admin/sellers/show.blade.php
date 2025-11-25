@extends('layouts.admin')

@section('title','Request Details')

@section('content')

<h3>Seller Request Details</h3>

<a href="{{ route('admin.seller-requests.index') }}" class="btn btn-secondary btn-sm mb-3">← Back</a>

<div class="card">
    <div class="card-body">

        <p><strong>Business:</strong> {{ $req->business_name }}</p>
        <p><strong>Person:</strong> {{ $req->person_name }}</p>
        <p><strong>Phone:</strong> {{ $req->phone }}</p>
        <p><strong>Email:</strong> {{ $req->email }}</p>

        <p><strong>Social:</strong> {{ $req->social_links }}</p>
        <p><strong>Website:</strong> {{ $req->website }}</p>

        <p><strong>Offer Link:</strong> <a href="{{ $req->offer_link }}" target="_blank">Open</a></p>

        <p><strong>Message:</strong><br>{{ $req->message }}</p>

        @if($req->attachment)
            <p><strong>Attachment:</strong></p>
            <img src="{{ asset('uploads/seller/'.$req->attachment) }}" width="300" class="img-thumbnail">
        @endif

        <hr>

        <form method="POST" action="{{ route('admin.seller-requests.update',$req->id) }}">
            @csrf @method('PUT')

            <select name="status" class="form-control mb-3">
                <option value="pending"  {{ $req->status=='pending'?'selected':'' }}>Pending</option>
                <option value="approved" {{ $req->status=='approved'?'selected':'' }}>Approved</option>
                <option value="rejected" {{ $req->status=='rejected'?'selected':'' }}>Rejected</option>
            </select>

            <button class="btn btn-primary">Update</button>
        </form>

    </div>
</div>

@endsection
