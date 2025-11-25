@extends('layouts.frontend')

@section('title','Home')

@section('content')
<div class="container py-4">

    {{-- ==================== --}}
    {{-- 🎥 Banner Carousel --}}
    {{-- ==================== --}}
    @include('frontend.partials.banner_carousel', ['banners' => $banners])

    {{-- ==================== --}}
    {{-- 🟧 CATEGORIES SECTION (Redesigned) --}}
    {{-- ==================== --}}
    <section class="mt-4">
        <h4 class="mb-3 fw-bold">Categories</h4>

        <div class="d-flex flex-wrap gap-3">

            @foreach($categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}"
                   class="text-decoration-none text-dark category-box">

                    <div class="category-icon-box shadow-sm">
                        @if($cat->icon)
                            <img src="{{ asset($cat->icon) }}" class="category-icon" alt="{{ $cat->name }}">
                        @else
                            <img src="/default-icon.png" class="category-icon" alt="">
                        @endif
                    </div>

                    <p class="text-center mt-2 category-name">{{ $cat->name }}</p>
                </a>
            @endforeach

        </div>
    </section>

    {{-- ==================== --}}
    {{-- 🤝 SELLER COLLABORATION CTA (NEW) --}}
    {{-- ==================== --}}
    <div class="text-center mt-4 mb-5">
        <a href="{{ route('seller.form') }}" class="btn btn-warning btn-lg fw-bold px-4">
            🤝 Partner with Us — For Sellers
        </a>
    </div>

    {{-- ==================== --}}
    {{-- 📰 LATEST POSTS --}}
    {{-- ==================== --}}
    @include('frontend.partials.section_list', [
        'title' => 'Latest Posts',
        'items' => $latest,
        'viewAllUrl' => route('offers.index') . '?sort=latest'
    ])

    {{-- ==================== --}}
    {{-- ✔ TRUE Offers --}}
    {{-- ==================== --}}
    @include('frontend.partials.section_list', [
        'title' => 'Current True Offers',
        'items' => $trueOffers,
        'viewAllUrl' => route('offers.index') . '?final=1'
    ])

    {{-- ==================== --}}
    {{-- 📈 Weekly Trending --}}
    {{-- ==================== --}}
    @include('frontend.partials.section_list', [
        'title' => 'This Week Trending',
        'items' => $trendingWeek,
        'viewAllUrl' => route('offers.index') . '?sort=views'
    ])

    {{-- ==================== --}}
    {{-- 🗓 Monthly Trending --}}
    {{-- ==================== --}}
    @include('frontend.partials.section_list', [
        'title' => 'This Month Trending',
        'items' => $trendingMonth,
        'viewAllUrl' => route('offers.index') . '?sort=views'
    ])

    {{-- ==================== --}}
    {{-- 🟩 Top True --}}
    {{-- ==================== --}}
    @include('frontend.partials.section_list', [
        'title' => 'Top True Offers',
        'items' => $topTrue,
        'viewAllUrl' => route('offers.index') . '?final=1&sort=views'
    ])

    {{-- ==================== --}}
    {{-- 🟥 Top False --}}
    {{-- ==================== --}}
    @include('frontend.partials.section_list', [
        'title' => 'Top False Offers',
        'items' => $topFalse,
        'viewAllUrl' => route('offers.index') . '?final=2&sort=views'
    ])

</div>
@endsection
