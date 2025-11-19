@extends('layouts.frontend')

@section('title', $category->name)

@section('content')
<div class="container py-4">
    <h2>{{ $category->name }}</h2>

    <form class="row g-2 mb-3">
        <div class="col-md-6">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search in {{ $category->name }}">
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="latest" {{ request('sort')=='latest' ? 'selected':'' }}>Latest</option>
                <option value="views" {{ request('sort')=='views' ? 'selected':'' }}>Most viewed</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <div class="row">
        @forelse($offers as $o)
            <div class="col-12 col-md-6 col-lg-4 mb-3">
                @include('frontend.partials.offer_card', ['o' => $o])
            </div>
        @empty
            <div class="col-12"><p>No offers in this category.</p></div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $offers->links() }}
    </div>
</div>
@endsection
