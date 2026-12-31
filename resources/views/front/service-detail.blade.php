@extends('front.include.app')

@section('title', $service->name . ' - Blue Flamingo Solutions')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($service->short_description ?? $service->description), 155))
@section('og_image', $service->getFirstMediaUrl('services') ?: 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')

@push('styles')
<style>
.service-hero{background:#000;color:#fff;padding:120px 20px 80px;text-align:center;}
.service-hero h1{font-size:clamp(2.2rem,4vw,3.4rem);margin-bottom:16px;}
.service-hero p{max-width:720px;margin:0 auto 32px;font-size:1.15rem;color:rgba(255,255,255,.8);}
.service-hero .cta-group{display:flex;gap:16px;justify-content:center;flex-wrap:wrap;}
.service-btn{display:inline-block;padding:14px 32px;border-radius:999px;text-decoration:none;font-weight:600;line-height:1.2;background:var(--pink,#F735F5);color:#fff;border:2px solid var(--pink,#F735F5);}
.service-btn:hover,
.service-btn:focus,
.package-card:hover .service-btn{
    color:#fff;
}
.service-body{max-width:1140px;margin:0 auto;padding:60px 20px;}
.service-layout{display:flex;gap:48px;align-items:flex-start;flex-wrap:wrap;}
.service-main{flex:2 1 480px;min-width:0;}
.service-aside{flex:1 1 320px;min-width:260px;position:sticky;top:20px;}
.service-aside img{width:100%;border-radius:16px;margin-bottom:16px;}

.service-main h2{font-size:clamp(1.6rem,2.5vw,2.2rem);margin:48px 0 16px;}
.service-main h2:first-child{margin-top:0;}
.service-main h3{font-size:1.3rem;margin:32px 0 12px;color:var(--pink,#F735F5);}
.service-main h4{font-size:1.1rem;margin:24px 0 8px;}
.service-main p{color:var(--contrast-2,#575760);line-height:1.7;margin-bottom:16px;}
.service-main ul{padding-left:20px;margin-bottom:20px;}
.service-main li{color:var(--contrast-2,#575760);line-height:1.7;margin-bottom:10px;}
.service-main blockquote{border-left:4px solid var(--pink,#F735F5);margin:32px 0;padding:8px 24px;font-size:1.2rem;font-style:italic;color:var(--contrast,#111);}

.packages-section{max-width:1140px;margin:0 auto;padding:20px 20px 60px;}
.packages-section h2{font-size:clamp(1.8rem,3vw,2.6rem);text-align:center;margin-bottom:24px;font-weight:800;}
.billing-toggle{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-bottom:40px;min-height:56px;}
.billing-toggle.hidden{visibility:hidden;}
.billing-toggle.hidden button{pointer-events:none;}
.billing-toggle button{padding:12px 26px;border-radius:999px;border:2px solid var(--pink,#F735F5);background:#fff;color:var(--pink,#F735F5);font-weight:700;cursor:pointer;font-size:.85rem;letter-spacing:.02em;}
.billing-toggle button.active{background:var(--pink,#F735F5);color:#fff;}
.packages-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:24px;align-items:stretch;}
.package-card{width:320px;max-width:100%;max-height:640px;border-radius:28px;padding:40px 32px 32px;background:linear-gradient(180deg,rgba(247,53,245,.14),rgba(247,53,245,.02) 55%,#fff);display:flex;flex-direction:column;}
.package-card h3{font-size:1.3rem;font-weight:800;text-transform:uppercase;letter-spacing:.04em;text-align:center;margin-bottom:16px;min-height:2.6em;display:flex;align-items:center;justify-content:center;}
.package-card .package-price{font-size:2.8rem;font-weight:800;text-align:center;margin-bottom:28px;letter-spacing:-.01em;}
.package-card .package-features{flex:1 1 auto;min-height:0;overflow-y:auto;overscroll-behavior:contain;scroll-behavior:smooth;margin:0 0 32px;padding-right:12px;text-align:left;}
.package-card .service-btn{margin-top:auto;}
.package-card .package-features::-webkit-scrollbar{width:5px;}
.package-card .package-features::-webkit-scrollbar-track{background:#e2e2ea;border-radius:999px;}
.package-card .package-features::-webkit-scrollbar-thumb{background:var(--pink,#F735F5);border-radius:999px;}
.package-card ul{list-style:none;padding:0;margin:0;padding-left:0;}
.package-card li{position:relative;padding-left:24px;padding-top:8px;padding-bottom:8px;margin:0;text-align:left;color:var(--contrast-2,#575760);font-size:.95rem;line-height:1.6;}
.package-card li::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:8px;height:8px;border-radius:50%;background:#000;}
.package-card .service-btn{text-align:center;width:100%;box-sizing:border-box;}
.package-empty{text-align:center;color:var(--contrast-2,#575760);padding:40px 0;}
.service-categories{margin-top:24px;}
.service-categories span{display:inline-block;padding:6px 16px;border-radius:999px;background:#f0f0f0;margin:0 8px 8px 0;}
.service-gallery{display:flex;flex-wrap:wrap;gap:12px;}
.service-gallery img{width:100%;border-radius:12px;margin-bottom:0;}

@media (max-width: 800px){
    .service-aside{position:static;}
}

.service-other{background:#f7f8f9;padding:60px 20px;text-align:center;}
.service-other h2{margin-bottom:24px;}
.service-other-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:10px 20px;max-width:1100px;margin:0 auto;}
</style>
@endpush

@section('content')
<div class="service-hero">
    <h1>{{ $service->name }}</h1>
    @if ($service->short_description)
        <p>{{ $service->short_description }}</p>
    @endif
    @if ($service->packages->isNotEmpty())
    <div class="cta-group">
        <a href="#packages" class="service-btn">View Packages</a>
    </div>
    @endif
</div>

<article class="service-body">
    <div class="service-layout">
        <div class="service-main">
            @if ($service->description)
                {!! $service->description !!}
            @endif

            @if ($service->category)
            <div class="service-categories">
                <span>{{ $service->category->name }}</span>
            </div>
            @endif
        </div>

        <div class="service-aside">
            @if ($service->getFirstMediaUrl('services'))
            <img src="{{ $service->getFirstMediaUrl('services') }}" alt="{{ $service->name }}">
            @endif

            @if ($service->getMedia('gallery')->isNotEmpty())
            <div class="service-gallery">
                @foreach ($service->getMedia('gallery') as $image)
                    <img src="{{ $image->getUrl() }}" alt="{{ $service->name }}">
                @endforeach
            </div>
            @endif
        </div>
    </div>
</article>

<div class="packages-section" id="packages">
    @if ($service->packages->isNotEmpty())
        <h2>Choose a Package</h2>
        <div class="packages-grid">
            @foreach ($service->packages as $package)
            <div class="package-card">
                <h3>{{ $package->name }}</h3>
                <div class="package-price">
                    $<span class="price-value">{{ number_format($package->price, 2) }}</span>
                    <small>/ {{ $package->billing_label }}</small>
                </div>
                @if (!empty($package->features))
                <div class="package-features" data-lenis-prevent>
                    <ul>
                        @foreach ($package->features as $feature)
                            @php $feature = ltrim(preg_replace('/^[\s\p{P}\p{S}]+/u', '', $feature)); 
@endphp
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <a href="{{ route('front.order.create', $service->slug) }}?package={{ $package->id }}"
                   class="service-btn package-cta">
                    Let's Get Started
                </a>
            </div>
            @endforeach
        </div>
    @else
        <p class="package-empty">Packages for this service will be available soon. Please <a href="{{ url('/contact') }}">get in touch</a> for a custom quote.</p>
    @endif
</div>

@if ($navServices->where('id', '!=', $service->id)->isNotEmpty())
<div class="service-other">
    <h2>Other services</h2>
    <div class="service-other-grid">
        @foreach ($navServices->where('id', '!=', $service->id) as $other)
        <div class=" ">
            <a href="{{ route('front.service.show', $other->slug) }}">
                <div class="btn-group-item service-button-{{ $other->id }}"
                     style="border-color: #f735f5;"
                     onmouseover="this.style.backgroundColor='#f735f5'; this.style.color='#fff';"
                     onmouseout="this.style.backgroundColor=''; this.style.color='var(--black)';">
                    <p>{{ $other->name }}</p>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

@include('front.partials.feedback-section')

@endsection

