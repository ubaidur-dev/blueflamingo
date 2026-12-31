@php
    // Reusable, CMS-driven testimonials block. Always reads the "home" page's
    // "feedback"/"feedbacks" CMS sections (Admin > Website Pages > Home), so
    // editing it once in the CMS updates it everywhere this partial is used.
    $feedbackPageData = \App\Helpers\CmsHelper::getPageData('home');
    $feedbackHeading = $feedbackPageData['feedback']['heading'] ?? '';
    $feedbackItems = $feedbackPageData['feedbacks']['_items'] ?? $feedbackPageData['feedbacks'] ?? [];
@endphp

<div class="gb-container gb-container-7088dcc0 container">

<h2 class="gb-headline gb-headline-be5bbee4 gb-headline-text" data-aos="fade-up">{{ $feedbackHeading }}</h2>


<div class="gb-container gb-container-7e24e3e2">
<div class="gb-grid-wrapper gb-grid-wrapper-f6d81991">
<div class="gb-container gb-container-7e24e3e2">
    <div class="gb-grid-wrapper gb-grid-wrapper-f6d81991" style="row-gap: 30px;">

        @php
            $columnClasses = [
                0 => ['col' => 'gb-grid-column-65404974', 'cont' => 'gb-container-65404974'],
                1 => ['col' => 'gb-grid-column-88e97a82', 'cont' => 'gb-container-88e97a82'],
                2 => ['col' => 'gb-grid-column-5cb365bd', 'cont' => 'gb-container-5cb365bd'],
            ];

@endphp

        @forelse ($feedbackItems as $index => $item)
            @php
                $safeIndex = $index % 3;
                $classes = $columnClasses[$safeIndex] ?? ['col' => 'gb-grid-column-65404974', 'cont' => 'gb-container-65404974'];

@endphp

            <div class="gb-grid-column {{ $classes['col'] }} review-item" data-review-index="{{ $index }}" @if($index >= 6) style="display:none;" @endif>
                <div class="gb-container {{ $classes['cont'] }}" data-aos="fade-up">
                    @if (!empty($item['avatar']))
                    <div class="wp-block-image">
                        <img src="{{ $item['avatar'] }}" alt="{{ $item['description'] ?? '' }}" loading="lazy" style="width:72px;height:72px;border-radius:50%;object-fit:cover;margin:0 auto;display:block;" />
                    </div>

                    <div style="height:16px" aria-hidden="true" class="wp-block-spacer"></div>
                    @endif

                    <div class="wp-block-image">
                        <figure class="aligncenter size-full is-resized">
                            <img decoding="async" width="512" height="91" src="https://blueflamingo979.e.wpstage.net/wp-content/uploads/2025/06/rating.webp" alt="" class="wp-image-3072" style="width:150px" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp 512w, https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating-300x53.webp 300w" sizes="(max-width: 512px) 100vw, 512px" />
                        </figure>
                    </div>

                    <div style="height:27px" aria-hidden="true" class="wp-block-spacer"></div>

                    <p class="has-text-align-center custom-h5-review wp-block-paragraph">
                        {{ $item['heading'] ?? '' }}
                    </p>

                    <p class="has-text-align-center wp-block-paragraph">
                        {{ $item['description'] ?? '' }}
                    </p>
                </div>
            </div>
        @empty
        @endforelse

    </div>
</div>
</div>
</div>

@if (count($feedbackItems) > 6)
<div style="display:flex;justify-content:center;margin-top:-40px;margin-bottom:80px;">
    <button type="button" id="reviews-toggle-btn" class="gb-button gb-button-text border-pink btn-primary bg-pink btn-hover-white" style="cursor:pointer;border:2px solid var(--pink,#F735F5) !important;display:inline-flex !important;flex-grow:0 !important;flex-shrink:0 !important;align-items:center !important;justify-content:center !important;gap:10px;width:auto !important;padding:16px 40px !important;font-size:1.3rem !important;text-align:center !important;">
        <span id="reviews-toggle-text">Read More</span>
        <span id="reviews-toggle-icon" style="display:inline-flex;transition:transform .2s ease;">&#9660;</span>
    </button>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('reviews-toggle-btn');
    if (!btn) return;

    var items = Array.from(document.querySelectorAll('.review-item'));
    var total = items.length;
    var step = 3;
    var visibleCount = Math.min(6, total);

    function render() {
        items.forEach(function (item, index) {
            item.style.display = index < visibleCount ? '' : 'none';
        });
        if (visibleCount >= total) {
            btn.style.display = 'none';
        }
    }

    btn.addEventListener('click', function () {
        visibleCount = Math.min(total, visibleCount + step);
        render();
    });

    render();
});
</script>
@endif

<a class="gb-button gb-button-d006614a gb-button-text border-pink btn-primary bg-pink btn-hover-white" href="https://clutch.co/profile/blue-flamingo-solutions" target="_blank" rel="noopener noreferrer" data-aos="fade-up">Read In Depth Reviews On Clutch</a>

</div>
