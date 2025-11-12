@extends('layouts.frontend')

@section('title', $offer->seo_title ?? $offer->title)

@section('content')
<div class="container py-5">
    <h1>{{ $offer->title }}</h1>

    @if($offer->thumbnail)
        <img src="{{ asset($offer->thumbnail) }}" class="img-fluid mb-4" alt="{{ $offer->title }}">
    @endif

    <p><strong>Category:</strong> {{ $offer->category->name ?? 'N/A' }}</p>

    <p><strong>Status:</strong>
        @if($offer->final_statement == 1)
            <span class="badge bg-success">True Offer</span>
        @elseif($offer->final_statement == 2)
            <span class="badge bg-danger">False Offer</span>
        @else
            <span class="badge bg-warning text-dark">Under Verification</span>
        @endif
    </p>

    <div class="mb-3">{!! nl2br(e($offer->description)) !!}</div>

    <p class="text-muted">
        👁 Views: {{ $offer->views }} <br>
        🗓 Posted: {{ $offer->created_at->format('d M Y') }}
    </p>

    @if($offer->social_link)
        <a href="{{ $offer->social_link }}" class="btn btn-primary" target="_blank">
            View Original Source
        </a>
    @endif
</div>
@endsection
