@extends('layouts.admin')

@section('title', 'Profile')
@section('page_title', 'Profile')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="card p-4 shadow-sm" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $profile->name ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $profile->title ?? '') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Short Bio</label>
                <textarea name="short_bio" class="form-control" rows="3">{{ old('short_bio', $profile->short_bio ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Avatar Image</label>
                @if (!empty($profile?->avatar_image))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $profile->avatar_image) }}" alt="Avatar" class="img-thumbnail" style="max-height: 140px;">
                    </div>
                @endif
                <input type="file" name="avatar_image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hero Image</label>
                @if (!empty($profile?->hero_image))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $profile->hero_image) }}" alt="Hero" class="img-thumbnail" style="max-height: 140px;">
                    </div>
                @endif
                <input type="file" name="hero_image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hero Background</label>
                @if (!empty($profile?->hero_background))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $profile->hero_background) }}" alt="Hero Background" class="img-thumbnail" style="max-height: 140px;">
                    </div>
                @endif
                <input type="file" name="hero_background" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">CV (PDF)</label>
                @if (!empty($profile?->cv_file))
                    <div class="mb-2">
                        <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank" class="btn btn-outline-secondary btn-sm">View current CV</a>
                    </div>
                @endif
                <input type="file" name="cv_file" class="form-control" accept="application/pdf">
            </div>
            <div class="col-md-4">
                <label class="form-label">Country</label>
                <input type="text" name="location_country" class="form-control" value="{{ old('location_country', $profile->location_country ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="location_city" class="form-control" value="{{ old('location_city', $profile->location_city ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control" value="{{ old('age', $profile->age ?? '') }}">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save Profile</button>
        </div>
    </form>
@endsection
