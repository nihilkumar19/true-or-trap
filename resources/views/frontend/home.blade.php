@extends('layouts.frontend')

@section('title','Home')

@section('content')
<div class="container py-4">
    {{-- Banner carousel --}}
    @include('frontend.partials.banner_carousel', ['banners' => $banners])

    {{-- Categories --}}
    <section class="mt-4">
        <h4>Categories</h4>
        <div class="row">
            @foreach($categories as $cat)
                <div class="col-6 col-md-3 mb-3">
                    <a href="{{ route('category.show', $cat->slug) }}" class="text-decoration-none text-dark d-block p-2 bg-white rounded shadow-sm">
                        @if($cat->icon)
                            <img src="{{ asset($cat->icon) }}" width="40" class="me-2" alt="{{ $cat->name }}">
                        @endif
                        <strong>{{ $cat->name }}</strong>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Latest --}}
    @include('frontend.partials.section_list', ['title' => 'Latest Posts', 'items' => $latest, 'viewAllUrl' => route('offers.index') . '?sort=latest'])

    {{-- True Offers last 7 days --}}
    @include('frontend.partials.section_list', ['title' => 'Current True Offers', 'items' => $trueOffers, 'viewAllUrl' => route('offers.index') . '?final=1'])

    {{-- This Week Trending --}}
    @include('frontend.partials.section_list', ['title' => 'This Week Trending', 'items' => $trendingWeek, 'viewAllUrl' => route('offers.index') . '?sort=views'])

    {{-- This Month Trending --}}
    @include('frontend.partials.section_list', ['title' => 'This Month Trending', 'items' => $trendingMonth, 'viewAllUrl' => route('offers.index') . '?sort=views'])

    {{-- Top True Offers --}}
    @include('frontend.partials.section_list', ['title' => 'Top True Offers', 'items' => $topTrue, 'viewAllUrl' => route('offers.index') . '?final=1&sort=views'])

    {{-- Top False Offers --}}
    @include('frontend.partials.section_list', ['title' => 'Top False Offers', 'items' => $topFalse, 'viewAllUrl' => route('offers.index') . '?final=2&sort=views'])
</div>
@endsection
