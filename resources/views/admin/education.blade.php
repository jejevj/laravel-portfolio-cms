@extends('layouts.admin')

@section('title', 'Education')
@section('page_title', 'Education')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.education.store') }}" class="card p-4 shadow-sm" enctype="multipart/form-data">
                @csrf
                <h2 class="h6">Add Education</h2>
                <div class="mb-3">
                    <label class="form-label">Institution</label>
                    <input type="text" name="institution" class="form-control" required>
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
                    <label class="form-label">Certificate</label>
                    <input type="file" name="certificate_file" class="form-control" accept="application/pdf,image/*">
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
                    <h2 class="h6 mb-3">Existing Education</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Institution</th>
                                <th>Role</th>
                                <th>Date</th>
                                <th>Certificate</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>{{ $item->institution }}</td>
                                    <td>{{ $item->role }}</td>
                                    <td>{{ $item->date_range }}</td>
                                    <td>
                                        @if ($item->certificate_file)
                                            <a href="{{ asset('storage/' . $item->certificate_file) }}" target="_blank">View</a>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.education.delete', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No education items yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
