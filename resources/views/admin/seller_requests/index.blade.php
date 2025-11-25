@extends('admin.layouts.admin')

@section('title','Seller Requests')

@section('content')

<h3 class="mb-3">Seller Collaboration Requests</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Business</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="width:150px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->business_name }}</td>
                    <td>{{ $req->contact_person }}</td>
                    <td>{{ $req->phone }}</td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>

                    <td>{{ $req->created_at->format('d M Y') }}</td>

                    <td>

                        {{-- ⭐ Correct route names (resource = seller-requests not seller_requests) --}}
                        <a href="{{ route('admin.seller-requests.show', $req->id) }}"
                           class="btn btn-sm btn-primary">
                            View
                        </a>

                        <form action="{{ route('admin.seller-requests.destroy', $req->id) }}"
                              method="POST"
                              style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this request?')">
                                Delete
                            </button>

                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            {{ $requests->links() }}
        </div>

    </div>
</div>

@endsection
