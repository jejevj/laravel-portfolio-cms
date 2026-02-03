@extends('layouts.admin')

@section('title', 'Languages')
@section('page_title', 'Languages')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.languages.store') }}" class="card p-4 shadow-sm">
                @csrf
                <h2 class="h6">Add Language</h2>
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Proficiency (%)</label>
                    <input type="number" name="proficiency_percent" class="form-control" value="0" min="0" max="100" required>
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
                    <h2 class="h6 mb-3">Existing Languages</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Proficiency</th>
                                <th>Order</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($languages as $language)
                                <tr>
                                    <td>{{ $language->name }}</td>
                                    <td>{{ $language->proficiency_percent }}%</td>
                                    <td>{{ $language->sort_order }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.languages.delete', $language) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No languages yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
