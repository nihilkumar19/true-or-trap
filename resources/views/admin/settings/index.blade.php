@extends('admin.layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="container mt-4">

    <h3>Site Settings</h3>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('POST')

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">Homepage Banner</div>
            <div class="card-body">
                <div class="mb-3">
                    <label>Banner Image</label>
                    <input type="file" name="banner_image" class="form-control">
                    @if($settings['banner_image'])
                        <img src="{{ asset($settings['banner_image']) }}" width="120" class="mt-2">
                    @endif
                </div>
                <div class="mb-3">
                    <label>Banner Link</label>
                    <input type="url" name="banner_link" class="form-control" value="{{ $settings['banner_link'] }}">
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">Site Info</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Logo</label>
                        <input type="file" name="site_logo" class="form-control">
                        @if($settings['site_logo'])
                            <img src="{{ asset($settings['site_logo']) }}" width="80" class="mt-2">
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Favicon</label>
                        <input type="file" name="favicon" class="form-control">
                        @if($settings['favicon'])
                            <img src="{{ asset($settings['favicon']) }}" width="40" class="mt-2">
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label>SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="{{ $settings['seo_title'] }}">
                </div>
                <div class="mb-3">
                    <label>SEO Description</label>
                    <textarea name="seo_description" class="form-control">{{ $settings['seo_description'] }}</textarea>
                </div>
                <div class="mb-3">
                    <label>Announcement Bar Text</label>
                    <input type="text" name="announcement_text" class="form-control" value="{{ $settings['announcement_text'] }}">
                </div>
            </div>
        </div>

        <button class="btn btn-success">💾 Save Settings</button>
    </form>

    <hr>

    <h4 class="mt-4">Change Admin Password</h4>
    <form action="{{ route('admin.settings.updatePassword') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control">
        </div>
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="new_password_confirmation" class="form-control">
        </div>
        <button class="btn btn-primary">🔑 Update Password</button>
    </form>
</div>
@endsection
