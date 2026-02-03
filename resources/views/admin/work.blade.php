@extends('layouts.admin')

@section('title', 'Work Experience')
@section('page_title', 'Work Experience')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.work.store') }}" class="card p-4 shadow-sm">
                @csrf
                <h2 class="h6">Add Work Experience</h2>
                <div class="mb-3">
                    <label class="form-label">Company</label>
                    <input type="text" name="company" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" name="role" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Date Range</label>
                    <input type="text" name="date_range" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Recommendation (Testimonial)</label>
                    <select name="testimonial_id" class="form-select">
                        <option value="">None</option>
                        @foreach ($testimonials as $testimonial)
                            <option value="{{ $testimonial->id }}">{{ $testimonial->name }} - {{ $testimonial->role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 mb-3">Existing Work</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Role</th>
                                <th>Date</th>
                                <th>Recommendation</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>{{ $item->company }}</td>
                                    <td>{{ $item->role }}</td>
                                    <td>{{ $item->date_range }}</td>
                                    <td>{{ $item->testimonial?->name }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.work.delete', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No work experiences yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
