@extends('front.include.app')

@section('title', 'Privacy Policy - Web Design Company in London')
@section('meta_description', 'Privacy Policy - This notice discloses the privacy practices for our website, including what personal identifiable information is collected, how it is used, and with whom it may be shared.')
@section('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'wp-singular page-template-default page page-id-786 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover')

@push('styles')
<style>
#post-786 .gb-container-f5575bf1 {
    margin-bottom: 120px;
}
#post-786 .entry-content h3 {
    margin-top: 48px;
    margin-bottom: 16px;
}
#post-786 .entry-content p {
    line-height: 1.7;
    margin-bottom: 16px;
}
#post-786 .entry-content ol,
#post-786 .entry-content ul {
    margin: 0 0 16px;
    padding-left: 24px;
}
#post-786 .entry-content li {
    line-height: 1.6;
    margin-bottom: 8px;
}
@media (max-width: 767px) {
    #post-786 .gb-container-f5575bf1 {
        margin-bottom: 80px;
    }
    #post-786 .entry-content h3 {
        margin-top: 32px;
    }
}
</style>
@endpush

@section('content')
<article id="post-786" class="post-786 page type-page status-publish" itemtype="https://schema.org/CreativeWork" itemscope>
	<div class="inside-article">

		<div class="entry-content" itemprop="text">

<p class="wp-block-paragraph"></p>


<div class="gb-container gb-container-3f6c918f container">
<div class="gb-container gb-container-0909e14f">
<div class="gb-container gb-container-d595b680">
<div class="gb-container gb-container-e4ac0d48">

<h1 class="gb-headline gb-headline-e170b6da gb-headline-text sub-heading-font-size">{{ $pageData['hero']['heading'] ?? 'Privacy Policy' }}</h1>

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
