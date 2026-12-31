<div class="gb-grid-column gb-query-loop-item post-{{ $blog->id }}">
    <div class="gb-container single-post-card">
        <figure class="gb-block-image">
            <a href="{{ route('front.blog.show', $blog->slug) }}">
                <img src="{{ $blog->featured_image }}" class="attachment-full size-full wp-post-image" alt="{{ $blog->title }}" loading="lazy" decoding="async">
            </a>
        </figure>
        <h3 class="gb-headline gb-headline-text">
            <a href="{{ route('front.blog.show', $blog->slug) }}">{{ $blog->title }}</a>
        </h3>
        @if($blog->categories->isNotEmpty())
        <div class="taxonomy-category blog-btn post-cat-btn wp-block-post-terms">
            {{ $blog->categories->first()->name }}
        </div>
        @endif
    </div>
</div>
