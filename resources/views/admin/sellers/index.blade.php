@extends('layouts.admin')

@section('title','Seller Requests')

@section('content')
<h3>Seller Collaboration Requests</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Business</th><th>Person</th><th>Phone</th><th>Status</th><th>Action</th>
        </tr>
    </thead>

    <tbody>
    @foreach($requests as $req)
        <tr>
            <td>{{ $req->id }}</td>
            <td>{{ $req->business_name }}</td>
            <td>{{ $req->person_name }}</td>
            <td>{{ $req->phone }}</td>
            <td><span class="badge bg-info">{{ $req->status }}</span></td>

            <td>
                <a href="{{ route('admin.seller-requests.show', $req->id) }}" class="btn btn-sm btn-primary">View</a>

                <form action="{{ route('admin.seller-requests.destroy', $req->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Del</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $requests->links() }}

@endsection
