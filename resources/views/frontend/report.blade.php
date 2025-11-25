@extends('layouts.frontend')

@section('title','Report Offer')

@section('content')
<div class="container py-4">

    <h3>Report an Offer</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('report.submit') }}" enctype="multipart/form-data">
        @csrf

        {{-- Offer Link --}}
        <label>Offer / Page Link *</label>
        <input name="offer_link" class="form-control mb-3" required>

        {{-- Platform --}}
        <label>Platform *</label>
        <select name="platform" class="form-select mb-3" required>
            <option value="Instagram">Instagram</option>
            <option value="Facebook">Facebook</option>
            <option value="YouTube">YouTube</option>
            <option value="Website">Website</option>
            <option value="Others">Others</option>
        </select>

        {{-- Description --}}
        <label>Description</label>
        <textarea name="description" rows="4" class="form-control mb-3"></textarea>

        {{-- User Name --}}
        <label>Your Name (optional)</label>
        <input name="user_name" class="form-control mb-3">

        {{-- Contact --}}
        <label>Email or Phone (optional)</label>
        <input name="contact" class="form-control mb-3">

        {{-- ⭐ FIXED — USER OPINION --}}
        <label>Your Opinion *</label>
        <select name="user_opinion" class="form-select mb-3" required>
            <option value="True">I think it’s TRUE</option>
            <option value="False">I think it’s FALSE</option>
        </select>

        {{-- Screenshot --}}
        <label>Upload Screenshot (optional)</label>
        <input type="file" name="screenshot" class="form-control mb-3">

        <button class="btn btn-primary">Submit Report</button>

    </form>
</div>
@endsection
