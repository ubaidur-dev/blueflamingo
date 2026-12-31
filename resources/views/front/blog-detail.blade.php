@extends('front.include.app')

@section('title', $blog->title . ' - Blue Flamingo Solutions')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($blog->excerpt ?? $blog->content), 155))
@section('og_image', $blog->featured_image)

@push('styles')
<style>
.blog-detail-body{max-width:900px;margin:0 auto;padding:60px 20px;}
.blog-detail-body h2{font-size:clamp(1.5rem,2.5vw,2rem);margin:40px 0 16px;}
.blog-detail-body h3{font-size:1.25rem;margin:32px 0 12px;}
.blog-detail-body p{color:var(--contrast-2,#575760);line-height:1.75;margin-bottom:18px;}
.blog-detail-body ul,.blog-detail-body ol{padding-left:22px;margin-bottom:18px;}
.blog-detail-body li{color:var(--contrast-2,#575760);line-height:1.75;margin-bottom:8px;}
.blog-detail-body img{max-width:100%;border-radius:12px;height:auto;}
.blog-detail-body blockquote{border-left:4px solid var(--pink,#F735F5);margin:24px 0;padding:8px 24px;font-style:italic;}
.blog-detail-body a{color:var(--pink,#F735F5);}

.blog-hero-image-outer{max-width:900px;margin:0 auto;padding:0 20px;}
.blog-hero-image-wrap{width:100%;}
.gb-container-fd165e3e.blog-hero-image-wrap img.wp-post-image{width:100% !important;height:clamp(280px,45vw,520px) !important;object-fit:cover;display:block;border-radius:24px;}
</style>
@endpush

@section('content')
<section class="dynamic-content-template">
<div class="gb-container gb-container-0909e14f" id="single-news-hero">
<div class="gb-container gb-container-d595b680 container">
<div class="gb-container gb-container-e4ac0d48">
<div class="gb-container gb-container-026fe291">

<div class="gb-container gb-container-720767fb tab-btn-wrapper single-post-page-btn">
@if ($blog->tags->isNotEmpty())
@php $firstTag = $blog->tags->first(); 
@endphp
<div class="taxonomy-post_tag blog-single-btn wp-block-post-terms">
    <a href="{{ route('front.blog-tag.show', $firstTag->slug) }}" rel="tag">{{ $firstTag->name }}</a>
</div>
@endif
@if ($blog->categories->isNotEmpty())
@php $firstCategory = $blog->categories->first(); 
@endphp
<div class="taxonomy-category blog-single-btn wp-block-post-terms">
    <a href="{{ route('front.blog-category.show', $firstCategory->slug) }}" rel="tag">{{ $firstCategory->name }}</a>
</div>
@endif
</div>

<h1 class="gb-headline gb-headline-e170b6da gb-headline-text sub-heading-font-size">{{ $blog->title }}</h1>
</div>

<div class="gb-container gb-container-6e610177">
<div class="wp-block-post-date">
    <time datetime="{{ $blog->published_at?->toIso8601String() }}">{{ $blog->published_at?->format('F j, Y') }}</time>
</div>
</div>
</div>
</div>

@if ($blog->featured_image)
<div class="blog-hero-image-outer">
<div class="gb-grid-wrapper gb-query-loop-wrapper" id="featured-post">
<div class="gb-grid-column"><div class="gb-container">
<div class="gb-container gb-container-fd165e3e blog-hero-image-wrap">
<figure class="custom-image-or-video wp-block-post-featured-image">
    <img src="{{ $blog->featured_image }}" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="{{ $blog->title }}">
</figure>
</div>
</div></div>
</div>
</div>
@endif

<article class="blog-detail-body">
    {!! $blog->content !!}
</article>
</section>
@endsection
