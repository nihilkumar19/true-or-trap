@extends('layouts.frontend')

@section('title', 'Subscribe to Our Newsletter')

@section('content')
<div class="container py-5 text-center" style="max-width: 600px;">

    {{-- 🧭 Header --}}
    <h1 class="mb-3 fw-bold text-primary">Join Our Newsletter</h1>
    <p class="text-muted mb-4">
        Get the latest trending offers, deals, and updates directly in your inbox — no spam, we promise!
    </p>

    {{-- 🎉 If subscribed successfully --}}
    @if(session('success'))
        <div class="p-4 rounded shadow-sm bg-white">
            <div class="mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#198754" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.08.022l3.992-4.99a.75.75 0 1 0-1.15-.96L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06l2.646 2.647z"/>
                </svg>
            </div>
            <h4 class="text-success fw-semibold mb-2">Thank You for Subscribing!</h4>
            <p class="text-muted">You’re now part of our offer community. Keep an eye on your inbox for exciting updates 🎁</p>
            <a href="/" class="btn btn-outline-primary mt-3">Go Back Home</a>
        </div>
    @else
        {{-- 📰 Subscription Form --}}
        <form action="{{ route('newsletter.subscribe') }}" method="POST" 
              class="d-flex justify-content-center align-items-center flex-column flex-sm-row gap-2 mb-4">
            @csrf
            <input type="email" 
                   name="email" 
                   class="form-control" 
                   style="max-width: 350px;" 
                   placeholder="Enter your email address" 
                   required>
            <button class="btn btn-primary px-4">Subscribe</button>
        </form>

        {{-- 📱 Info text --}}
        <p class="text-secondary small">
            📩 You can unsubscribe anytime. We respect your privacy.
        </p>
    @endif
</div>
@endsection
