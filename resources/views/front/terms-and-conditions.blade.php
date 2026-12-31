@extends('front.include.app')

@section('title', 'Terms & Conditions - Web Design Company in London')
@section('meta_description', 'Terms & Conditions - The use of this Website and/ or our services constitutes your agreement to the following terms and conditions.')
@section('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'wp-singular page-template-default page page-id-787 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover')

@push('styles')
<style>
#post-787 .gb-container-f5575bf1 {
    margin-bottom: 120px;
}
#post-787 .entry-content h3 {
    margin-top: 48px;
    margin-bottom: 16px;
}
#post-787 .entry-content p {
    line-height: 1.7;
    margin-bottom: 16px;
}
#post-787 .entry-content ol,
#post-787 .entry-content ul {
    margin: 0 0 16px;
    padding-left: 24px;
}
#post-787 .entry-content li {
    line-height: 1.6;
    margin-bottom: 8px;
}
@media (max-width: 767px) {
    #post-787 .gb-container-f5575bf1 {
        margin-bottom: 80px;
    }
    #post-787 .entry-content h3 {
        margin-top: 32px;
    }
}
</style>
@endpush

@section('content')
<article id="post-787" class="post-787 page type-page status-publish" itemtype="https://schema.org/CreativeWork" itemscope>
	<div class="inside-article">

		<div class="entry-content" itemprop="text">

<p class="wp-block-paragraph"></p>


<div class="gb-container gb-container-3f6c918f container">
<div class="gb-container gb-container-0909e14f">
<div class="gb-container gb-container-d595b680">
<div class="gb-container gb-container-e4ac0d48">

<h1 class="gb-headline gb-headline-e170b6da gb-headline-text sub-heading-font-size">{{ $pageData['hero']['heading'] ?? 'Terms & Conditions' }}</h1>

</div>
</div>
</div>

<div class="gb-container gb-container-f5575bf1">
<div class="gb-container gb-container-aee6db0d">
<div class="gb-container gb-container-b4d79afd">

@include('front.partials.legal-body', ['body' => $pageData['content']['body'] ?? ''])

</div>
</div>
</div>		</div>

			</div>
</article>
@endsection
