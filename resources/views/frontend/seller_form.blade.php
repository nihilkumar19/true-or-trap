@extends('layouts.frontend')

@section('title', 'Seller Collaboration')

@section('content')
<div class="container py-5">

    <h2 class="mb-4 fw-bold">🤝 Partner with Us – Seller Collaboration</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('seller.submit') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    <!-- Business Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Business Name *</label>
                        <input name="business_name" class="form-control @error('business_name') is-invalid @enderror" required>
                        @error('business_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Contact Person -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Contact Person *</label>
                        <input name="contact_person" class="form-control @error('contact_person') is-invalid @enderror" required>
                        @error('contact_person') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone Number *</label>
                        <input name="phone" class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Social Media -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Social Media Handles</label>
                        <input name="social_links" class="form-control" placeholder="Instagram, Facebook, etc.">
                    </div>

                    <!-- Website -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Website (optional)</label>
                        <input name="website" class="form-control" placeholder="https://example.com">
                    </div>

                    <!-- Offer Link -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Offer Link to Verify (optional)</label>
                        <input name="offer_link" class="form-control" placeholder="https://...">
                    </div>

                    <!-- Message -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Message / Reason for Collaboration</label>
                        <textarea name="message" rows="4" class="form-control"></textarea>
                    </div>

                    <!-- File Upload -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload Brand Proof (optional)</label>
                        <input type="file" name="attachment" class="form-control">
                    </div>

                    <!-- Terms -->
                    <div class="col-md-12 mt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="terms" required id="termsCheck">
                            <label class="form-check-label fw-semibold" for="termsCheck">
                                I confirm that all information provided is true.
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <button class="btn btn-primary px-4">Submit Request</button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
