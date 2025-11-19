@extends('layouts.frontend')

@section('title','Offers')

@section('content')
<div class="container py-4">
    <h3>Offers</h3>

    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-4"><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Search title or category"></div>
        <div class="col-md-3">
            <select name="final" class="form-select">
                <option value="">All Final Types</option>
                <option value="1" {{ request('final')=='1' ? 'selected':'' }}>True</option>
                <option value="2" {{ request('final')=='2' ? 'selected':'' }}>False</option>
                <option value="3" {{ request('final')=='3' ? 'selected':'' }}>Under Verification</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="latest" {{ request('sort')=='latest' ? 'selected':'' }}>Latest</option>
                <option value="views" {{ request('sort')=='views' ? 'selected':'' }}>Most viewed</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div>
    </form>

    <div class="row">
        @forelse($offers as $o)
            <div class="col-12 col-md-6 col-lg-4 mb-3">
                @include('frontend.partials.offer_card', ['o' => $o])
            </div>
        @empty
            <div class="col-12">No offers found.</div>
        @endforelse
    </div>

    <div class="mt-3">{{ $offers->links() }}</div>
</div>
@endsection
