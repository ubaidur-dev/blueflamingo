@php
    
    
    $domainServiceSlugs = [
        'web-design' => [
            'web-development',
            'ecommerce-solutions',
            'mobile-application-development',
            'game-development',
            'logo-design',
            'video-animation',
            'crm-solutions',
            'nft',
        ],
        'marketing' => [
            'digital-marketing',
            'seo-services',
            'facebook-marketing',
            'instagram-marketing',
            'social-media-marketing',
            'social-media-advertising',
            'google-local-ads',
            'gmb-listing',
            'influencer-marketing',
            'marketing-collateral',
            'creative-copywriting',
            'app-store-optimization',
            'e-book',
            'google-screened',
        ],
    ];

    $servicesBySlug = collect($navServices ?? [])->keyBy('slug');

    $domainServices = collect($domainServiceSlugs)->map(
        fn ($slugs) => collect($slugs)->map(fn ($slug) => $servicesBySlug->get($slug))->filter()->values()
    );

@endphp

@push('styles')
<style>
.domain-step-label {
    font-weight: 600;
    margin-bottom: 14px !important;
}
.domain-step-label .required-mark {
    color: var(--pink, #F735F5);
}
.domain-service-group {
    margin-top: 20px;
}
.domain-service-label {
    font-weight: 600;
    margin-bottom: 14px !important;
}
.button-width input.wpcf7-form-control.wpcf7-submit[disabled] {
    opacity: .45;
    cursor: not-allowed;
    pointer-events: none;
}
#interest-selector {
    margin-top: 8px;
    margin-bottom: 24px !important;
}
</style>
@endpush

<div class="contact-interested-btn" id="interest-selector">
	<p class="domain-step-label">Which domain are you interested in?<span class="required-mark"> *</span></p>
	<p><span class="wpcf7-form-control-wrap"><span class="wpcf7-form-control wpcf7-checkbox contact-btn-grp">
		<span class="wpcf7-list-item first"><label><input type="checkbox" class="domain-checkbox" data-domain="web-design" /><span class="wpcf7-list-item-label">Web Design &amp; Development</span></label></span>
		<span class="wpcf7-list-item"><label><input type="checkbox" class="domain-checkbox" data-domain="marketing" /><span class="wpcf7-list-item-label">Marketing &amp; Growth</span></label></span>
		<span class="wpcf7-list-item"><label><input type="checkbox" class="domain-checkbox" data-domain="ai" /><span class="wpcf7-list-item-label">AI</span></label></span>
		<span class="wpcf7-list-item last"><label><input type="checkbox" class="domain-checkbox" data-domain="hosting" /><span class="wpcf7-list-item-label">Hosting &amp; Maintenance</span></label></span>
	</span></span>
	</p>

	<div class="domain-service-group" data-domain-group="web-design" hidden>
		<p class="domain-service-label">Web Design &amp; Development | pick the specific service(s):</p>
		<p><span class="wpcf7-form-control-wrap" data-name="IntrestedButton"><span class="wpcf7-form-control wpcf7-checkbox contact-btn-grp">
			@foreach ($domainServices['web-design'] as $service)
			<span class="wpcf7-list-item @if($loop->first) first @endif @if($loop->last) last @endif"><label><input type="checkbox" name="IntrestedButton[]" value="{{ $service->name }}" /><span class="wpcf7-list-item-label">{{ $service->name }}</span></label></span>
			@endforeach
		</span></span>
		</p>
	</div>

	<div class="domain-service-group" data-domain-group="marketing" hidden>
		<p class="domain-service-label">Marketing &amp; Growth | pick the specific service(s):</p>
		<p><span class="wpcf7-form-control-wrap" data-name="IntrestedButton"><span class="wpcf7-form-control wpcf7-checkbox contact-btn-grp">
			@foreach ($domainServices['marketing'] as $service)
			<span class="wpcf7-list-item @if($loop->first) first @endif @if($loop->last) last @endif"><label><input type="checkbox" name="IntrestedButton[]" value="{{ $service->name }}" /><span class="wpcf7-list-item-label">{{ $service->name }}</span></label></span>
			@endforeach
		</span></span>
		</p>
	</div>

	<div class="domain-service-group" data-domain-group="ai" hidden>
		<p class="domain-service-label">AI | pick the specific service(s):</p>
		<p><span class="wpcf7-form-control-wrap" data-name="IntrestedButton"><span class="wpcf7-form-control wpcf7-checkbox contact-btn-grp">
			<span class="wpcf7-list-item first last"><label><input type="checkbox" name="IntrestedButton[]" value="AI" /><span class="wpcf7-list-item-label">AI</span></label></span>
		</span></span>
		</p>
	</div>

	<div class="domain-service-group" data-domain-group="hosting" hidden>
		<p class="domain-service-label">Hosting &amp; Maintenance | pick the specific service(s):</p>
		<p><span class="wpcf7-form-control-wrap" data-name="IntrestedButton"><span class="wpcf7-form-control wpcf7-checkbox contact-btn-grp">
			<span class="wpcf7-list-item first last"><label><input type="checkbox" name="IntrestedButton[]" value="Hosting  &amp; Maintenance" /><span class="wpcf7-list-item-label">Hosting &amp; Maintenance</span></label></span>
		</span></span>
		</p>
	</div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var selector = document.getElementById('interest-selector');
    if (!selector) return;

    var form = selector.closest('form');
    var submitBtn = form ? form.querySelector('.button-width input[type="submit"]') : null;
    var domainCheckboxes = selector.querySelectorAll('.domain-checkbox');

    function groupFor(domain) {
        return selector.querySelector('.domain-service-group[data-domain-group="' + domain + '"]');
    }

    function isValid() {
        var anyDomainChecked = Array.from(domainCheckboxes).some(function (c) { return c.checked; });
        var anyServiceChecked = Array.from(selector.querySelectorAll('input[name="IntrestedButton[]"]')).some(function (c) { return c.checked; });
        return anyDomainChecked && anyServiceChecked;
    }

    function refresh() {
        domainCheckboxes.forEach(function (checkbox) {
            var group = groupFor(checkbox.dataset.domain);
            if (!group) return;

            if (checkbox.checked) {
                group.hidden = false;
            } else {
                group.hidden = true;
                group.querySelectorAll('input[type="checkbox"]').forEach(function (serviceCheckbox) {
                    serviceCheckbox.checked = false;
                });
            }
        });

        if (submitBtn) {
            submitBtn.disabled = !isValid();
        }
    }

    selector.addEventListener('change', function (e) {
        if (e.target.matches('.domain-checkbox, input[name="IntrestedButton[]"]')) {
            refresh();
        }
    });

    if (form) {
        form.addEventListener('submit', function (e) {
            if (!isValid()) {
                e.preventDefault();
            }
        });
    }

    refresh();
});
</script>
@endpush
