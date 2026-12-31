@extends('front.include.app')

@section('title', $category->name . ' - Blue Flamingo Solutions')
@section('meta_description', 'Browse all ' . $category->name . ' articles from Blue Flamingo Solutions.')

@push('styles')
<style>
.gb-container-8a785c0e{padding-bottom:150px;margin-top:150px;}
.load-more-container{margin:40px 0 60px;text-align:center;}
</style>
@endpush

@section('content')
<div class="gb-container gb-container-8a785c0e blog-main-tabs container">
<h1 class="wp-block-query-title">{{ $category->name }}</h1>

<div style="height:65px" aria-hidden="true" class="wp-block-spacer"></div>

<div class="blog-posts-container" id="blog-category-posts">
    @include('front.partials.blog-card-list', ['blogs' => $blogs])
</div>

@if ($blogs->hasMorePages())
<div class="load-more-container">
    <div class="load-more-btn btn-primary" id="load-more-blogs" data-page="1" data-url="{{ route('front.blog-category.show', $category->slug) }}">Load More</div>
</div>
@endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var button = document.getElementById('load-more-blogs');
    if (!button) return;

    button.addEventListener('click', function () {
        var nextPage = parseInt(button.dataset.page, 10) + 1;
        var url = button.dataset.url + '?page=' + nextPage;

        button.textContent = 'Loading…';

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (res) { return res.text(); })
            .then(function (html) {
                if (html.trim() === '') {
                    button.remove();
                    return;
                }
                document.getElementById('blog-category-posts').insertAdjacentHTML('beforeend', html);
                button.dataset.page = nextPage;
                button.textContent = 'Load More';
            })
            .catch(function () {
                button.textContent = 'Load More';
            });
    });
});
</script>
@endpush
