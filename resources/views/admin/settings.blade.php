@extends('layouts.admin')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="card p-4 shadow-sm" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Site Title</label>
                <input type="text" name="site_title" class="form-control" value="{{ old('site_title', $settings->site_title ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Theme Color</label>
                <input type="text" name="theme_color" class="form-control" value="{{ old('theme_color', $settings->theme_color ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Favicon</label>
                @if (!empty($settings?->favicon))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $settings->favicon) }}" alt="Favicon" class="img-thumbnail" style="max-height: 80px;">
                    </div>
                @endif
                <input type="file" name="favicon" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Footer Text</label>
                <input type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $settings->footer_text ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Author Name</label>
                <input type="text" name="author_name" class="form-control" value="{{ old('author_name', $settings->author_name ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Author URL</label>
                <input type="text" name="author_url" class="form-control" value="{{ old('author_url', $settings->author_url ?? '') }}">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
@endsection
