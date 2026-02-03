@extends('layouts.admin')

@section('title', 'Counters')
@section('page_title', 'Counters')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.counters.store') }}" class="card p-4 shadow-sm">
                @csrf
                <h2 class="h6">Add Counter</h2>
                <div class="mb-3">
                    <label class="form-label">Label</label>
                    <input type="text" name="label" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Value</label>
                    <input type="number" name="value" class="form-control" value="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Suffix</label>
                    <input type="text" name="suffix" class="form-control" placeholder="+">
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
                    <h2 class="h6 mb-3">Existing Counters</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Label</th>
                                <th>Value</th>
                                <th>Suffix</th>
                                <th>Order</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>{{ $item->label }}</td>
                                    <td>{{ $item->value }}</td>
                                    <td>{{ $item->suffix }}</td>
                                    <td>{{ $item->sort_order }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.counters.delete', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No counters yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
