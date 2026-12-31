@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Blog Posts</h5>
                <p class="text-muted mb-0">Manage all blog / news articles</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Create New Blog
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($blogs->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Categories</th>
                        <th>Tags</th>
                        <th>Published</th>
                        <th>Status</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $blog)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($blog->getFirstMediaUrl('blogs'))
                            <img src="{{ $blog->getFirstMediaUrl('blogs') }}" alt="{{ $blog->title }}" class="img-thumbnail" style="max-height: 50px; max-width: 80px;">
                            @else
                            <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td><strong>{{ $blog->title }}</strong></td>
                        <td>
                            @foreach($blog->categories as $category)
                                <span class="badge bg-info mb-1">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            @foreach($blog->tags as $tag)
                                <span class="badge bg-secondary mb-1">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $blog->published_at?->format('M d, Y') ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $blog->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $blog->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger delete-blog" data-id="{{ $blog->id }}" data-name="{{ $blog->title }}" title="Delete">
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
            <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
            <h4>No Blog Posts Found</h4>
            <p class="text-muted">No blog posts have been created yet.</p>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Create First Blog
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
        $('.delete-blog').on('click', function() {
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
                    const deleteUrl = "{{ route('admin.blogs.destroy', ':id') }}".replace(':id', id);
                    form.attr('action', deleteUrl);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
