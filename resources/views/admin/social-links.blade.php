@extends('layouts.admin')

@section('title', 'Social Links')
@section('page_title', 'Social Links')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.social-links.store') }}" class="card p-4 shadow-sm">
                @csrf
                <h2 class="h6">Add Social Link</h2>
                <div class="mb-3">
                    <label class="form-label">Label</label>
                    <input type="text" name="label" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Icon Class</label>
                    <input type="text" id="icon_class" name="icon_class" class="form-control" placeholder="e.g. fab fa-facebook-f">
                    <div class="form-text">Click an icon below to fill this field.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose Icon</label>
                    <div class="d-flex flex-wrap gap-2">
                        @php
                            $iconClasses = [
                                'fab fa-facebook-f',
                                'fab fa-twitter',
                                'fab fa-instagram',
                                'fab fa-linkedin-in',
                                'fab fa-github',
                                'fab fa-dribbble',
                                'fab fa-behance',
                                'fab fa-youtube',
                                'fab fa-tiktok',
                                'fab fa-pinterest-p',
                                'fab fa-whatsapp',
                                'fab fa-telegram-plane',
                                'fab fa-discord',
                                'fab fa-slack',
                                'fas fa-envelope',
                                'fas fa-globe',
                            ];
                        @endphp
                        @foreach ($iconClasses as $iconClass)
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-icon="{{ $iconClass }}">
                                <i class="{{ $iconClass }}"></i>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">URL</label>
                    <input type="text" name="url" class="form-control" required>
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
                    <h2 class="h6 mb-3">Existing Links</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Label</th>
                                <th>Icon</th>
                                <th>URL</th>
                                <th>Order</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($links as $link)
                                <tr>
                                    <td>{{ $link->label }}</td>
                                    <td><i class="{{ $link->icon_class ?? 'far fa-circle' }}"></i> {{ $link->icon_class }}</td>
                                    <td>{{ $link->url }}</td>
                                    <td>{{ $link->sort_order }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.social-links.delete', $link) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No social links yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-icon]').forEach((button) => {
            button.addEventListener('click', () => {
                const iconField = document.getElementById('icon_class');
                iconField.value = button.dataset.icon;
                iconField.focus();
            });
        });
    </script>
@endsection
