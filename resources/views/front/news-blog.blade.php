@extends('front.include.app')

@section('title', 'News &amp; Insights - Web Design Company in London | Blue Flamingo Solutions')
@section('meta_description', 'Read the latest news and insights from Blue Flamingo Solutions.')
@section('og_image', $featuredBlog->featured_image ?? 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'wp-singular page-template-default page page-id-498 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover')

@push('styles')
<style>
.load-more-container{margin:40px 0 60px;text-align:center;}
.gb-container-88a76a94{background:#000;border-radius:60px;padding:60px 20px;text-align:center;color:#fff;margin-bottom:80px;}
.gb-container-88a76a94 h2,
.gb-container-88a76a94 p{color:#fff;}
.gb-container-a3edfb38.blog_service_button,
.gb-container-49c6352f.btn-group{display:flex;flex-wrap:wrap;justify-content:center;gap:12px;max-width:1100px;margin:0 auto;}
.gb-container-88a76a94 .btn-group-item{padding:14px 26px;}
.gb-container-88a76a94 .btn-group-item p{margin:0;color:inherit;}

.gb-container-0909e14f{display:flex;align-items:flex-start;justify-content:space-between;margin-top:152px;}
.gb-container-fd165e3e{position:relative !important;overflow:hidden;border-radius:24px;}
.gb-container-fd165e3e .featured-image{margin:0;}
.gb-container-fd165e3e .featured-image img{width:100%;border-radius:24px;}

#featured-post{margin-top:28px;}
#featured-post h2.wp-block-post-title{font-size:20px !important;}

.gb-container-1d083773.blog-main-tabs{margin-top:48px;}
.gb-container-a66114a3.gb-tabs__buttons{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:40px;}
.gb-container-ffefcc3b{display:flex;flex-wrap:wrap;gap:12px;}
</style>
@endpush

@section('content')
<article id="post-498" class="post-498 page type-page status-publish" itemtype="https://schema.org/CreativeWork" itemscope>
	<div class="inside-article">

		<div class="entry-content" itemprop="text">
			<div class="gb-container gb-container-0909e14f">
<div class="gb-container gb-container-d595b680 container">
<div class="gb-container gb-container-e4ac0d48">

<h1 class="gb-headline gb-headline-e170b6da gb-headline-text sub-heading-font-size h2-to-h1-big">News &amp; Insights</h1>

</div>

@if ($featuredBlog)
<div class="gb-grid-wrapper gb-grid-wrapper-841f034d gb-query-loop-wrapper" id="featured-post">
<div class="gb-grid-column gb-grid-column-47127c2a gb-query-loop-item post-{{ $featuredBlog->id }}"><div class="gb-container gb-container-47127c2a">
<div class="gb-container gb-container-fd165e3e">
<div class="gb-container gb-container-720767fb tab-btn-wrapper">
@if ($featuredBlog->tags->isNotEmpty())
@php $firstTag = $featuredBlog->tags->first(); 
@endphp
<div class="taxonomy-post_tag featured-btn wp-block-post-terms"><a href="{{ route('front.blog-tag.show', $firstTag->slug) }}" rel="tag">{{ $firstTag->name }}</a></div>
@endif
@if ($featuredBlog->categories->isNotEmpty())
@php $firstCategory = $featuredBlog->categories->first(); 
@endphp
<div class="taxonomy-category featured-btn wp-block-post-terms"><a href="{{ route('front.blog-category.show', $firstCategory->slug) }}" rel="tag">{{ $firstCategory->name }}</a></div>
@endif
</div>

</div>

<h2 class="wp-block-post-title"><a href="{{ route('front.blog.show', $featuredBlog->slug) }}" target="_self">{{ $featuredBlog->title }}</a></h2>
</div></div>
</div>
@endif

</div>
</div>

<div class="gb-container gb-container-1d083773 blog-main-tabs">
<div class="gb-container gb-container-72b0917c container gb-tabs">
<div class="gb-container gb-container-a66114a3 gb-tabs__buttons">
<div class="gb-container gb-container-ffefcc3b" id="news-blog-tabs">

<button type="button" class="gb-button gb-button-text btn-primary btn-hover-pink pink-border all-categories-btn news-blog-tab {{ !$activeCategorySlug ? 'gb-block-is-current' : '' }}" data-category="">All News &amp; Insights</button>

@foreach ($tabCategories as $category)
<button type="button" class="gb-button gb-button-text btn-primary news-blog-tab {{ $activeCategorySlug === $category->slug ? 'gb-block-is-current' : '' }} {{ $loop->iteration % 2 === 0 ? 'pink-border btn-hover-pink' : 'blue-border btn-hover-blue' }}" data-category="{{ $category->slug }}">{{ $category->name }}</button>
@endforeach

</div>

<div class="gb-container gb-container-273b64c2 blog-arrow-img">
<figure class="gb-block-image gb-block-image-12ada940"><img decoding="async" width="61" height="61" class="gb-image gb-image-12ada940" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/Arrow-4.png" alt="" title="Arrow 4"/></figure>
</div>
</div>

<div class="blog-posts-container" id="all-blogs-posts">
    @include('front.partials.blog-card-list', ['blogs' => $blogs])
</div>

<div class="load-more-container" id="load-more-container" style="{{ $blogs->hasMorePages() ? '' : 'display:none;' }}">
    <div class="load-more-btn btn-primary" id="load-more-blogs" data-page="1" data-category="{{ $activeCategorySlug }}" data-url="{{ route('front.news-blog') }}">Load More</div>
</div>
</div>
</div>

</div>

<div class="gb-container gb-container-88a76a94 container">
<div class="gb-container gb-container-2165ce1a">

<h2 class="gb-headline gb-headline-8e8dedec gb-headline-text">How can we help?</h2>



<div class="gb-container gb-container-a3edfb38 blog_service_button">
<div class="gb-container gb-container-49c6352f btn-group">
    @foreach ($navServices as $service)
    @php $btnColor = $loop->index % 2 === 0 ? '#f735f5' : '#00b7e5'; 
@endphp
    <div class=" ">
        <a href="{{ url('/services/' . $service->slug) }}">
            <div class="btn-group-item service-button-{{ $service->id }}"
                 style="border-color: {{ $btnColor }}; color: {{ $btnColor }};"
                 onmouseover="this.style.backgroundColor='{{ $btnColor }}'; this.style.color='#fff';"
                 onmouseout="this.style.backgroundColor=''; this.style.color='{{ $btnColor }}';">
				                <p>{{ $service->name }}</p>
				            </div>
        </a>
    </div>
    @endforeach


</div>
</div>
</div>
</div>		</div>

			</div>
</article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var PAGE_SIZE = 9;
    var button = document.getElementById('load-more-blogs');
    var loadMoreContainer = document.getElementById('load-more-container');
    var postsContainer = document.getElementById('all-blogs-posts');
    var tabs = document.querySelectorAll('.news-blog-tab');

    function countCards(html) {
        var wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        return wrapper.querySelectorAll('.gb-grid-column').length;
    }

    function fetchBlogs(category, page) {
        var url = button.dataset.url + '?page=' + page + (category ? '&category=' + encodeURIComponent(category) : '');
        return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(function (res) {
            return res.text();
        });
    }

    if (button) {
        button.addEventListener('click', function () {
            var nextPage = parseInt(button.dataset.page, 10) + 1;
            button.textContent = 'Loading…';

            fetchBlogs(button.dataset.category, nextPage).then(function (html) {
                if (html.trim() === '') {
                    loadMoreContainer.style.display = 'none';
                    return;
                }
                postsContainer.insertAdjacentHTML('beforeend', html);
                button.dataset.page = nextPage;
                button.textContent = 'Load More';
                if (countCards(html) < PAGE_SIZE) {
                    loadMoreContainer.style.display = 'none';
                }
            }).catch(function () {
                button.textContent = 'Load More';
            });
        });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var category = tab.dataset.category;

            tabs.forEach(function (t) { t.classList.remove('gb-block-is-current'); });
            tab.classList.add('gb-block-is-current');

            postsContainer.style.opacity = '0.5';

            fetchBlogs(category, 1).then(function (html) {
                postsContainer.innerHTML = html;
                postsContainer.style.opacity = '';

                if (button) {
                    button.dataset.page = 1;
                    button.dataset.category = category;
                    button.textContent = 'Load More';
                }
                if (loadMoreContainer) {
                    loadMoreContainer.style.display = countCards(html) < PAGE_SIZE ? 'none' : '';
                }
            }).catch(function () {
                postsContainer.style.opacity = '';
            });
        });
    });
});
</script>
@endpush
