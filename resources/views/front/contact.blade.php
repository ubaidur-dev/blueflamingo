@extends('front.include.app')

@section('title', 'Contact Us - Blue Flamingo Solutions')
@section('meta_description', 'Get in touch with Blue Flamingo Solutions to discuss your web design, development or digital marketing project.')
@section('body_class', 'page-template-default page no-sidebar one-container')

@push('styles')
<style>
#consultation {
    margin-bottom: 150px;
    row-gap: 0 !important;
}
#consultation .gb-container-aee6db0d {
    row-gap: 0 !important;
}
#consultation p.wp-block-paragraph {
    margin-bottom: 60px !important;
}
#consultation h5.gb-headline-ef2cabe3 {
    margin-bottom: 16px !important;
}
#consultation .screen-reader-response {
    margin: 0 !important;
    display: none !important;
}
#consultation #interest-selector {
    margin-top: 0 !important;
}
#consultation .width-wrapper {
    align-items: center;
}
#consultation .button-width {
    align-items: center;
    justify-content: flex-end;
}
@media (max-width: 767px) {
    #consultation {
        margin-bottom: 80px;
    }
}
</style>
@endpush

@section('content')
<article id="post-contact" class="post page type-page status-publish" itemscope>
    <div class="inside-article">
        <div class="entry-content">

<div class="gb-container gb-container-3f6c918f container" id="consultation">
<div class="gb-container gb-container-0909e14f" data-aos="fade-up">
<div class="gb-container gb-container-d595b680">
<div class="gb-container gb-container-e4ac0d48">

<h1 class="gb-headline gb-headline-e170b6da gb-headline-text sub-heading-font-size">Contact Us</h1>

<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>

<h3 class="wp-block-heading">What happens next?<strong> </strong></h3>

<p class="wp-block-paragraph">Once you submit the form below one of our experts will contact you to set up a meeting to clarify your requirements and build a quote. <br>We can sign an NDA if you need us to.</p>

</div>
</div>

</div>

<div class="gb-container gb-container-f5575bf1" data-aos="fade-up">
<div class="gb-container gb-container-aee6db0d">
<div class="gb-container gb-container-b4d79afd">

<h5 class="gb-headline gb-headline-ef2cabe3 gb-headline-text">I’m interested in:</h5>

</div>

<div class="gb-container gb-container-f8deaf2f contact-main-form">

<div class="wpcf7 no-js" id="wpcf7-f2852-p293-o1" lang="en-US" dir="ltr" data-wpcf7-id="2852">
<div class="screen-reader-response"><p role="status" aria-live="polite" aria-atomic="true"></p> <ul></ul></div>
<form action="{{ route('contact.submit') }}" method="POST" class="wpcf7-form init" aria-label="Contact form">
@csrf
@include('front.partials.interest-selector')
<div class="half-width-wrapper">
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="first-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="First Name*" value="" type="text" name="first-name" /></span>
		</p>
	</div>
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="last-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Last Name*" value="" type="text" name="last-name" /></span>
		</p>
	</div>
</div>
<div class="half-width-wrapper">
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="your-phone"><input size="40" maxlength="20" pattern="[0-9+\-\s()]+" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" aria-required="true" aria-invalid="false" placeholder="Phone Number*" value="" type="tel" name="your-phone" /></span>
		</p>
	</div>
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="your-company"><input size="40" maxlength="255" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Company / Website" value="" type="text" name="your-company" /></span>
		</p>
	</div>
</div>
<div class="half-width-wrapper">
	<div class="half-width" style="width:100%">
		<p><span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Email*" value="" type="email" name="your-email" /></span>
		</p>
	</div>
</div>
<p><span class="wpcf7-form-control-wrap" data-name="your-message"><textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Message" name="your-message"></textarea></span>
</p>
<div class="width-wrapper">
	<div class="check-width">
		<p><span class="wpcf7-form-control-wrap" data-name="your-consent"><span class="wpcf7-form-control wpcf7-checkbox wpcf7-validates-as-required"><span class="wpcf7-list-item first last"><input type="checkbox" name="your-consent[]" value="I understand that Blue Flamingo will securely hold my data in accordance with their privacy policy." /><span class="wpcf7-list-item-label">I understand that Blue Flamingo will securely hold my data in accordance with their privacy policy.</span></span></span></span><br />
		<input class="wpcf7-form-control wpcf7-hidden" value="UK" type="hidden" name="country" />
		</p>
	</div>
	<div class="button-width">
		<p><input class="wpcf7-form-control wpcf7-submit has-spinner" type="submit" value="Submit" />
		</p>
	</div>
</div></form>
</div>

</div>
</div>
</div>
</div></div>
</div>
</div>

        </div>
    </div>
</article>

@include('front.partials.feedback-section')

@endsection
