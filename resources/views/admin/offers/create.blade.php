@php
/** @var \Illuminate\Support\Collection|\App\Models\Category[] $categories */
/** @var array $falseOptions */
@endphp

@extends('admin.layouts.admin')

@section('title','Add Offer')

@section('content')
<div class="container mt-4">
    <h3>Add Offer</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.offers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label>Title</label>
            <input name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id')==$c->id ? 'selected':'' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Social Link --}}
        <div class="mb-3">
            <label>Social Media Link</label>
            <input name="social_link" class="form-control" value="{{ old('social_link') }}" placeholder="https://...">
        </div>

        {{-- Thumbnail --}}
        <div class="mb-3">
            <label>Thumbnail (image)</label>
            <input type="file" name="thumbnail" class="form-control">
            <small class="text-muted">Saved in /public/uploads/articles</small>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="6" class="form-control rich-text">{{ old('description') }}</textarea>
        </div>

        {{-- Final Statement --}}
        <div class="mb-3">
            <label>Final Statement</label>
            <select name="final_statement" class="form-select" required>
                <option value="3" {{ old('final_statement')==3 ? 'selected':'' }}>Under Verification</option>
                <option value="1" {{ old('final_statement')==1 ? 'selected':'' }}>True Offer</option>
                <option value="2" {{ old('final_statement')==2 ? 'selected':'' }}>False Offer</option>
            </select>
        </div>

        {{-- Subsequent Info --}}
        <div class="mb-3">
            <label>Subsequent Info (if False Offer)</label>
            @foreach($falseOptions as $opt)
                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="subsequent_info[]"
                           value="{{ $opt }}"
                           id="sub_{{ Str::slug($opt) }}"
                           {{ in_array($opt, old('subsequent_info', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="sub_{{ Str::slug($opt) }}">{{ $opt }}</label>
                </div>
            @endforeach
        </div>

        {{-- Trending Selection --}}
        <div class="row mb-3">
            <label class="form-label">Trending Type:</label>

            <div class="col-md-4">
                <div class="form-check">
                    <input type="radio" name="trending_type" value="week"
                           class="form-check-input"
                           {{ old('trending_type','none')=='week' ? 'checked' : '' }}>
                    <label class="form-check-label">This Week Trending</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-check">
                    <input type="radio" name="trending_type" value="month"
                           class="form-check-input"
                           {{ old('trending_type','none')=='month' ? 'checked' : '' }}>
                    <label class="form-check-label">This Month Trending</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-check">
                    <input type="radio" name="trending_type" value="none"
                           class="form-check-input"
                           {{ old('trending_type','none')=='none' ? 'checked' : '' }}>
                    <label class="form-check-label">Not Trending</label>
                </div>
            </div>
        </div>

        {{-- Enable Post --}}
        <div class="form-check">
            <input type="checkbox" name="is_enabled" value="1"
                   class="form-check-input"
                   {{ old('is_enabled',1) ? 'checked':'' }}>
            <label class="form-check-label">Enable Post</label>
        </div>

        {{-- Elite Content (Locked) --}}
        <div class="form-check mt-3">
            <input type="checkbox" name="is_elite_content" value="1"
                   class="form-check-input"
                   {{ old('is_elite_content') ? 'checked' : '' }}>
            <label class="form-check-label">Elite Content (locked)</label>
        </div>

        {{-- 🔥 SEO FIELDS --}}
        <h4 class="mt-4">SEO Settings</h4>
        <hr>

        <div class="mb-3">
            <label>SEO Title</label>
            <input type="text" name="seo_title" class="form-control" value="{{ old('seo_title') }}" placeholder="SEO title for Google">
        </div>

        <div class="mb-3">
            <label>SEO Description</label>
            <textarea name="seo_description" rows="3" class="form-control" placeholder="Short SEO description">{{ old('seo_description') }}</textarea>
        </div>

        {{-- Status + Order + Views --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="0">Draft</option>
                    <option value="1">Published</option>
                    <option value="2">Unpublished</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Display Order</label>
                <input type="number" name="display_order" class="form-control" min="1" max="100" value="{{ old('display_order',1) }}">
            </div>

            <div class="col-md-4">
                <label>Views Count</label>
                <input type="number" class="form-control" value="0" readonly>
            </div>
        </div>

        <button class="btn btn-success">Save Offer</button>
        <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
