@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <h3>Verify Phone Number</h3>
    <p>Enter your mobile number to complete registration.</p>

    <form action="/verify-phone" method="POST">
        @csrf

        <input type="text" name="phone" class="form-control mb-3" placeholder="Enter 10-digit phone" required>

        <button class="btn btn-primary w-100">Verify</button>
    </form>
</div>
@endsection
