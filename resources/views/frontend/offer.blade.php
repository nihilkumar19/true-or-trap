@extends('layouts.frontend')

@php
use Illuminate\Support\Str;
@endphp

@section('title', $offer->seo_title ?? $offer->title)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>

            @if($offer->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('category.show', $offer->category->slug) }}">
                        {{ $offer->category->name }}
                    </a>
                </li>
            @endif

            <li class="breadcrumb-item active" aria-current="page">{{ $offer->title }}</li>
        </ol>
    </nav>

    <div class="row">

        {{-- LEFT SECTION --}}
        <div class="col-lg-8 mb-4">

            {{-- Thumbnail --}}
            @if($offer->thumbnail)
                <img src="{{ asset($offer->thumbnail) }}"
                     alt="{{ $offer->title }}"
                     class="img-fluid rounded mb-3"
                     style="max-height:380px;object-fit:cover;width:100%;">
            @endif

            {{-- Title --}}
            <h1 class="h3 mb-2">{{ $offer->title }}</h1>

            {{-- Category + Badge --}}
            <div class="mb-2">
                @if($offer->category)
                    <span class="badge bg-secondary me-2">
                        {{ $offer->category->name }}
                    </span>
                @endif

                @if($offer->final_statement == 1)
                    <span class="badge bg-success">True Offer</span>
                @elseif($offer->final_statement == 2)
                    <span class="badge bg-danger">False Offer</span>
                @else
                    <span class="badge bg-warning text-dark">Under Verification</span>
                @endif
            </div>

            {{-- ⭐⭐⭐ ELITE LOCK BLOCK (inserted here) ⭐⭐⭐ --}}
            @if($locked ?? false)
                <div class="alert alert-warning mt-3">
                    🔒 This post is for <strong>Elite members</strong> only.
                    @guest
                        <br> Please <a href="{{ route('google.login') }}">login with Google</a> and request Elite access.
                    @else
                        <br>
                        <a href="{{ route('plans.index') }}" class="btn btn-sm btn-primary mt-2">
                            Subscribe Now
                        </a>
                    @endguest
                </div>

                {{-- PREVIEW ONLY --}}
                <div class="mt-3 mb-5">
                    <p class="text-muted">Preview:</p>
                    {!! Str::limit(strip_tags($offer->description), 180) !!}
                </div>

                {{-- STOP THE REST OF THE PAGE --}}
                @php return; @endphp
            @endif
            {{-- ⭐⭐⭐ END ELITE LOCK BLOCK ⭐⭐⭐ --}}

            {{-- Social Media Link --}}
            @if($offer->social_link)

                @php
                    $url = $offer->social_link;
                    $icon = 'bi-link-45deg';

                    if (str_contains($url, 'facebook.com'))  $icon = 'bi-facebook';
                    if (str_contains($url, 'instagram.com')) $icon = 'bi-instagram';
                    if (str_contains($url, 'twitter.com'))   $icon = 'bi-twitter';
                    if (str_contains($url, 'x.com'))         $icon = 'bi-twitter-x';
                    if (str_contains($url, 'youtube.com'))   $icon = 'bi-youtube';
                    if (str_contains($url, 'youtu.be'))      $icon = 'bi-youtube';
                    if (str_contains($url, 'whatsapp.com'))  $icon = 'bi-whatsapp';
                    if (str_contains($url, 't.me'))          $icon = 'bi-telegram';
                    if (str_contains($url, 'linkedin.com'))  $icon = 'bi-linkedin';
                @endphp

                <p>
                    <a href="{{ $url }}"
                       class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                       target="_blank" rel="noopener">
                       <i class="bi {{ $icon }}"></i>
                       Visit Source
                    </a>
                </p>
            @endif

            {{-- Views + Posted --}}
            <p class="text-muted small mb-3">
                👁 Views: {{ $offer->views }} <br>
                🗓 Posted: {{ $offer->created_at->format('d M Y') }}
            </p>

            {{-- Description --}}
            <div class="mb-4">
                @if(Str::contains($offer->description, ['<p','<div','<br','<ul','<ol','<strong']))
                    {!! $offer->description !!}
                @else
                    {!! nl2br(e($offer->description)) !!}
                @endif
            </div>

            {{-- Subsequent Info --}}
            @php $subs = $offer->subsequent_array ?? []; @endphp
            @if(count($subs))
                <h6>Why this offer is flagged?</h6>
                @foreach($subs as $tag)
                    <span class="badge rounded-pill bg-light text-dark border me-1 mb-1">{{ $tag }}</span>
                @endforeach
                <hr>
            @endif

            {{-- Feedback Form --}}
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Share Your Feedback</h5>
                    <p class="small text-muted">Your feedback is private (only admin will see it).</p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('offer.comment.store', $offer->id) }}" method="POST">
                        @csrf
                        <textarea class="form-control mb-3"
                                  name="comment_text"
                                  rows="3"
                                  placeholder="Write your feedback...">{{ old('comment_text') }}</textarea>

                        <button class="btn btn-primary">Submit Feedback</button>
                    </form>
                </div>
            </div>

        </div>

        {{-- RIGHT SECTION --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Offer Status</h6>

                    @if($offer->final_statement == 1)
                        <p>✅ <strong>True Offer</strong></p>
                    @elseif($offer->final_statement == 2)
                        <p>❌ <strong>False Offer</strong></p>
                    @else
                        <p>⏳ <strong>Under Verification</strong></p>
                    @endif

                    <p class="text-muted small">This is only for awareness.</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
