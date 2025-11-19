@php /** $items collection */ @endphp
<section class="mt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h5>{{ $title }}</h5>
        @if(!empty($viewAllUrl))
            <a href="{{ $viewAllUrl }}" class="btn btn-sm btn-link">View All</a>
        @endif
    </div>

    <div class="row">
        @forelse($items as $it)
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <div class="card h-100">
                    @if($it->thumbnail)
                        <img src="{{ asset($it->thumbnail) }}" class="card-img-top" style="height:140px; object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title">
                            <a href="{{ route('offer.view', [$it->category->slug ?? 'unknown', $it->slug]) }}">
                                {{ \Illuminate\Support\Str::limit($it->title, 70) }}
                            </a>
                        </h6>
                        <p class="small text-muted mb-0">{{ optional($it->category)->name }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">No items found.</p>
            </div>
        @endforelse
    </div>
</section>
