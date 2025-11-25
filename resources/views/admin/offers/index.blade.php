@php
/** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\ArticleOffer[] $offers */
@endphp

@extends('admin.layouts.admin')

@section('title','Manage Offers')

@section('content')
<div class="container mt-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Offers</h3>
        <a href="{{ route('admin.offers.create') }}" class="btn btn-primary">+ Add Offer</a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Search, Filter, Sort --}}
    <form method="GET" action="{{ route('admin.offers.index') }}" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="text" name="q" class="form-control" placeholder="Search title or category"
                   value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Final Types</option>
                <option value="1" {{ request('status')=='1' ? 'selected' : '' }}>True Offer</option>
                <option value="2" {{ request('status')=='2' ? 'selected' : '' }}>False Offer</option>
                <option value="3" {{ request('status')=='3' ? 'selected' : '' }}>Under Verification</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="latest" {{ request('sort')=='latest' ? 'selected' : '' }}>Latest</option>
                <option value="oldest" {{ request('sort')=='oldest' ? 'selected' : '' }}>Oldest</option>
                <option value="views" {{ request('sort')=='views' ? 'selected' : '' }}>Most Viewed</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-success w-100">Apply Filters</button>
        </div>
    </form>

    {{-- Offers Table --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Thumb</th>
                <th>Title</th>
                <th>Category</th>
                <th>Final</th>
                <th>Trending</th>
                <th>Views</th>
                <th>Order</th>
                <th>Status</th>
                <th width="160">Action</th>
            </tr>
            </thead>

            <tbody>
            @forelse($offers as $i => $o)
                <tr>
                    <td>{{ $offers->firstItem() + $i }}</td>

                    {{-- Thumbnail --}}
                    <td>
                        @if($o->thumbnail && file_exists(public_path($o->thumbnail)))
                            <img src="{{ asset($o->thumbnail) }}" width="70" height="50"
                                 class="object-fit-cover rounded">
                        @else
                            <small class="text-muted">No image</small>
                        @endif
                    </td>

                    {{-- TITLE + ⭐ ELITE BADGE --}}
                    <td class="fw-semibold">
                        {{ $o->title }}

                        @if($o->is_elite_content)
                            <span class="badge bg-warning text-dark ms-1">Elite Content</span>
                        @endif
                    </td>

                    {{-- Category --}}
                    <td>{{ optional($o->category)->name ?? '—' }}</td>

                    {{-- Final Statement --}}
                    <td>
                        @if($o->final_statement == 1)
                            <span class="badge bg-success">True</span>
                        @elseif($o->final_statement == 2)
                            <span class="badge bg-danger">False</span>
                        @else
                            <span class="badge bg-warning text-dark">Verifying</span>
                        @endif
                    </td>

                    {{-- Trending --}}
                    <td>
                        @if($o->trending_week)
                            <span class="badge bg-success">Week</span>
                        @endif
                        @if($o->trending_month)
                            <span class="badge bg-info">Month</span>
                        @endif
                    </td>

                    <td>{{ $o->views ?? 0 }}</td>
                    <td>{{ $o->display_order }}</td>

                    {{-- Publish Status --}}
                    <td>
                        @if($o->status == 0)
                            <span class="text-secondary">Draft</span>
                        @elseif($o->status == 1)
                            <span class="text-success">Published</span>
                        @else
                            <span class="text-danger">Unpublished</span>
                        @endif
                    </td>

                    {{-- Action --}}
                    <td>
                        <a href="{{ route('admin.offers.edit', $o->id) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.offers.destroy', $o->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this offer?')"
                                    class="btn btn-sm btn-danger">
                                Del
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">No offers found</td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $offers->withQueryString()->links() }}
    </div>

</div>
@endsection
