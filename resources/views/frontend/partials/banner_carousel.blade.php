@if($banners->count())
<div id="homeBanners"
     class="carousel slide"
     data-bs-ride="carousel"
     data-bs-interval="3000">

    <div class="carousel-inner">

        @foreach($banners as $i => $b)
            <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">

                {{-- ⭐ CLICKABLE BANNER IMAGE --}}
                <a href="{{ $b->link ?? '#' }}" 
                   target="_blank" 
                   style="display:block;">

                    <img 
                        src="{{ asset($b->image) }}" 
                        alt="Banner Image"
                        class="d-block w-100"
                        style="max-height:360px; object-fit:cover;">
                </a>

            </div>
        @endforeach

    </div>

    {{-- Controls --}}
    <button class="carousel-control-prev" type="button"
            data-bs-target="#homeBanners" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#homeBanners" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>
@endif
