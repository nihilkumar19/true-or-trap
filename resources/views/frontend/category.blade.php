@extends('layouts.frontend')

@section('title', $category->name)

@section('content')
<div class="container py-4">

    <h2 class="mb-3">{{ $category->name }}</h2>

    {{-- Search + Sort Form --}}
    <form class="row g-2 mb-4">
        <div class="col-md-6">
            <input name="q"
                   value="{{ request('q') }}"
                   class="form-control"
                   placeholder="Search in {{ $category->name }}">
        </div>

        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="latest" {{ request('sort')=='latest' ? 'selected':'' }}>Latest</option>
                <option value="views" {{ request('sort')=='views' ? 'selected':'' }}>Most Viewed</option>
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    {{-- Offers Grid --}}
    <div class="row">
        @forelse($offers as $o)
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                @include('frontend.partials.offer_card', ['o' => $o])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5>No offers found in this category.</h5>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $offers->links() }}
    </div>

</div>
@endsection
