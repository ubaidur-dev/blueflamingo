@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.partials.topbar')
    <div class="card mb-3">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Edit Blog</h5>
                    <p class="text-muted mb-0">Update "{{ $blog->title }}"</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Blogs
                    </a>
                </div>
            </div>
        </div>
    </div>
    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" id="blogForm">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Blog Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    name="title" value="{{ old('title', $blog->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Excerpt</label>
                                <textarea class="form-control @error('excerpt') is-invalid @enderror" rows="3" name="excerpt">{{ old('excerpt', $blog->excerpt) }}</textarea>
                                @error('excerpt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Content *</label>
                                <textarea class="form-control summernote @error('content') is-invalid @enderror" rows="10" name="content">{{ old('content', $blog->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Featured Image</h6>
                    </div>
                    <div class="card-body">
                        @if($blog->getFirstMediaUrl('blogs'))
                            <img src="{{ $blog->getFirstMediaUrl('blogs') }}" alt="{{ $blog->title }}" class="img-thumbnail mb-3" style="max-height: 150px;">
                        @endif
                        <label class="form-label fw-bold">Replace Image</label>
                        <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                            name="featured_image" accept="image/*">
                        <small class="form-text text-muted">Leave blank to keep the current image.</small>
                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Categories</h6>
                    </div>
                    <div class="card-body" style="max-height: 220px; overflow-y: auto;">
                        @php $selectedCategories = old('categories', $blog->categories->pluck('id')->toArray()); 
@endphp
                        @forelse($categories as $category)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->id }}"
                                    id="category-{{ $category->id }}" @checked(in_array($category->id, $selectedCategories))>
                                <label class="form-check-label" for="category-{{ $category->id }}">{{ $category->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No blog categories yet.</p>
                        @endforelse
                        @error('categories')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Tags</h6>
                    </div>
                    <div class="card-body" style="max-height: 220px; overflow-y: auto;">
                        @php $selectedTags = old('tags', $blog->tags->pluck('id')->toArray()); 
@endphp
                        @forelse($tags as $tag)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    id="tag-{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No blog tags yet.</p>
                        @endforelse
                        @error('tags')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Publishing</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Published Date</label>
                            <input type="date" class="form-control @error('published_at') is-invalid @enderror"
                                name="published_at" value="{{ old('published_at', $blog->published_at?->format('Y-m-d')) }}">
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                id="is_active" @checked(old('is_active', $blog->is_active))>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <small class="form-text text-muted">Inactive blogs won't be visible on the website.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md">
                        <h5 class="mb-2 mb-md-0">Update Blog</h5>
                        <p class="text-muted mb-0">Save changes to this article</p>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Blog
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('custom-script')
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onChange: function(contents) {
                        $('textarea[name="content"]').val(contents);
                    }
                }
            });

            $('#blogForm').on('submit', function(e) {
                $('textarea[name="content"]').val($('.summernote').summernote('code'));
            });
        });
    </script>
@endpush
