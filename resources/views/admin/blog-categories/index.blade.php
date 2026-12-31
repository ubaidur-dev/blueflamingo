@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Blog Categories</h5>
                <p class="text-muted mb-0">Manage categories used to group blog posts</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Create New Category
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($blogCategories->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Blog Posts</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogCategories as $blogCategory)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $blogCategory->name }}</strong></td>
                        <td><code>{{ $blogCategory->slug }}</code></td>
                        <td><span class="badge bg-primary">{{ $blogCategory->blogs()->count() }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.blog-categories.edit', $blogCategory->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger delete-blog-category" data-id="{{ $blogCategory->id }}" data-name="{{ $blogCategory->name }}" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
            <h4>No Blog Categories Found</h4>
            <p class="text-muted">No blog categories have been created yet.</p>
            <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Create First Category
            </a>
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('custom-script')
<script>
    $(document).ready(function() {
        $('.delete-blog-category').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete "${name}". This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('#delete-form');
                    const deleteUrl = "{{ route('admin.blog-categories.destroy', ':id') }}".replace(':id', id);
                    form.attr('action', deleteUrl);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
