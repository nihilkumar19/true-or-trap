@extends('layouts.frontend')

@section('title', 'Home')

@section('content')

<div class="container mt-4">

    {{-- === BANNER CAROUSEL === --}}
    @if($banners->count() > 0)
        <div id="bannerCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            
            <div class="carousel-inner">

                @foreach($banners as $index => $banner)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <a href="{{ $banner->link ?? '#' }}">
                            <img src="{{ asset($banner->image) }}" class="d-block w-100" 
                                 style="height: 350px; object-fit: cover; border-radius: 10px;">
                        </a>
                    </div>
                @endforeach

            </div>

            {{-- Carousel controls --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    @endif


    <h2 class="mt-4 mb-3">Latest Offers</h2>

    {{-- You can load offers here too --}}
    <p>Homepage content coming here…</p>

</div>

@endsection
