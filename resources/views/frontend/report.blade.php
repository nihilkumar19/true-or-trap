@extends('layouts.frontend')

@section('title','Report Offer')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Report an Offer</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('report.submit') }}" enctype="multipart/form-data">
        @csrf

        {{-- Offer Link --}}
        <label class="fw-semibold">Offer / Page Link *</label>
        <input type="url" name="offer_link" class="form-control mb-3" placeholder="https://example.com"
               value="{{ old('offer_link') }}" required>

        {{-- Platform --}}
        <label class="fw-semibold">Platform *</label>
        <select name="platform" class="form-select mb-3" required>
            <option value="">Select Platform</option>
            <option value="Instagram">Instagram</option>
            <option value="Facebook">Facebook</option>
            <option value="YouTube">YouTube</option>
            <option value="Website">Website</option>
            <option value="Others">Others</option>
        </select>

        {{-- Description --}}
        <label class="fw-semibold">Description</label>
        <textarea name="description" rows="4" class="form-control mb-3"
                  placeholder="Describe the offer briefly...">{{ old('description') }}</textarea>

        {{-- User Name --}}
        <label class="fw-semibold">Your Name *</label>
        <input type="text" name="user_name" class="form-control mb-3" value="{{ old('user_name') }}">

        {{-- REQUIRED EMAIL --}}
        <label class="fw-semibold">Email *</label>
        <input type="email" name="email" class="form-control mb-3"
               placeholder="Enter your email"
               value="{{ old('email') }}" required>

        {{-- REQUIRED PHONE --}}
        <label class="fw-semibold">Phone *</label>
        <input type="text" name="phone" class="form-control mb-3"
               placeholder="Enter your phone number"
               value="{{ old('phone') }}" required>

        {{-- Opinion --}}
        <label class="fw-semibold">Your Opinion *</label>
        <select name="user_opinion" class="form-select mb-3" required>
            <option value="True">I think it’s TRUE</option>
            <option value="False">I think it’s FALSE</option>
        </select>

        {{-- Screenshot --}}
        <label class="fw-semibold">Upload Screenshot (optional)</label>
        <input type="file" name="screenshot" class="form-control mb-3">

        <button class="btn btn-primary px-4">
            Submit Report
        </button>

    </form>

</div>
@endsection
