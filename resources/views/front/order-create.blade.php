@extends('front.include.app')

@section('title', 'Book ' . $service->name . ' - Blue Flamingo Solutions')
@section('meta_description', 'Book and pay for ' . $service->name . ' online.')

@php $cycleLabel = ucfirst($cycle); 
@endphp

@push('styles')
<style>
.order-wizard{max-width:1040px;margin:0 auto;padding:152px 20px 60px;}
@media (max-width: 767px){
    .order-wizard{padding-top:80px;}
}
.order-wizard h1{font-size:2rem;margin-bottom:4px;text-align:center;}
.order-subtitle{text-align:center;color:var(--contrast-2,#575760);margin-bottom:40px;}

.order-layout{display:flex;gap:32px;align-items:flex-start;flex-wrap:wrap;}
.order-main{flex:1 1 420px;min-width:280px;}
.order-side h3{margin:0 0 4px;}
.order-side .price{font-size:1.75rem;font-weight:700;color:var(--pink,#F735F5);margin-bottom:16px;}
.order-side p{color:var(--contrast-2,#575760);font-size:.95rem;}
.order-side ul{list-style:none;padding:0;margin:0 0 20px;}
.order-side li{position:relative;padding-left:22px;margin-bottom:10px;line-height:1.6;color:var(--contrast-2,#575760);font-size:.95rem;}
.order-side li::before{content:'';position:absolute;left:0;top:0.75rem;width:7px;height:7px;border-radius:50%;background:#000;}
.order-side{flex:0 1 280px;min-width:240px;background:#f7f8f9;border-radius:16px;padding:24px;position:sticky;top:20px;max-height:calc(100vh - 120px);overflow-y:auto;}
.order-side::-webkit-scrollbar{width:9px;}
.order-side::-webkit-scrollbar-track{background:transparent;}
.order-side::-webkit-scrollbar-thumb{background:rgba(0,0,0,.2);border-radius:999px;}
.order-side{-ms-overflow-style:thin-scrollbar;scrollbar-width:thin;scrollbar-color:rgba(0,0,0,.2) transparent;}

.order-field{margin-bottom:18px;}
.order-field label{display:block;font-weight:600;margin-bottom:6px;font-size:.9rem;}
.order-field input,.order-field select,.order-field textarea{width:100%;padding:12px 14px;border-radius:8px;border:1px solid #ddd;font-size:1rem;font-family:inherit;resize:vertical;}
.order-field input:read-only{background:#f2f2f4;color:#666;}
.order-input-wrap{position:relative;}
.order-input-wrap input{padding-right:38px;}
.order-field-tick{display:none;position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#1b9e4b;font-weight:700;font-size:1.1rem;}
.order-input-wrap.is-valid .order-field-tick{display:block;}
.order-input-wrap.is-valid input{border-color:#1b9e4b;}

.order-checkbox{display:flex;align-items:flex-start;gap:8px;margin-bottom:20px;font-size:.9rem;color:var(--contrast-2,#575760);}
.order-checkbox input{width:auto;margin-top:3px;}


.order-btn{width:100%;padding:16px;border-radius:999px;border:none;font-size:1.1rem;cursor:pointer;color:#fff;background:var(--pink,#F735F5);}
.order-btn:disabled{opacity:.6;cursor:not-allowed;}
</style>
@endpush

@section('content')
@if (!$checkoutReady)
<div class="order-wizard">
    <h1>Book: {{ $service->name }}</h1>
    <p class="order-subtitle">{{ $package->name }} | {{ $cycleLabel }} billing. Please provide the information requested below.</p>

    <div class="order-layout">
        <div class="order-main">
            <form method="POST" action="{{ route('front.order.request', $service->slug) }}" id="request-form">
                @csrf
                <input type="hidden" name="package_id" value="{{ $package->id }}">
                <div class="order-field">
                    <label>Name *</label>
                    <input type="text" name="name" placeholder="Alex Carter" required>
                </div>
                <div class="order-field">
                    <label>Email Address *</label>
                    <div class="order-input-wrap">
                        <input type="email" name="email" id="order-email-input" placeholder="alex@company.com" required>
                        <span class="order-field-tick">&#10003;</span>
                    </div>
                </div>
                <div class="order-field">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" id="order-phone-input" inputmode="tel" pattern="[0-9+]+" placeholder="+44 7911 123456" required>
                </div>
                <div class="order-field">
                    <label>Address</label>
                    <input type="text" name="address" placeholder="10 Downing Street, London">
                </div>
                <div class="order-field">
                    <label>Project Brief</label>
                    <textarea name="message" rows="4" placeholder="Tell us a bit about what you need"></textarea>
                </div>
                <label class="order-checkbox">
                    <input type="checkbox" name="consent" required>
                    <span>I understand that Blue Flamingo will securely hold my data in accordance with their <a href="{{ route('front.privacy-policy') }}" target="_blank">privacy policy</a>.</span>
                </label>
                <button type="submit" class="order-btn" id="request-submit-btn" disabled>Submit Request</button>
            </form>
        </div>

        <div class="order-side" data-lenis-prevent>
            <h3>{{ $service->name }}</h3>
            <p style="font-weight:600;margin-bottom:4px;">{{ $package->name }} | {{ $cycleLabel }}</p>
            <div class="price">${{ number_format($amount, 2) }}</div>
            @if ($package->features)
                <ul>
                    @foreach ($package->features as $feature)
                        @php $feature = ltrim(preg_replace('/^[\s\p{P}\p{S}]+/u', '', $feature));
@endphp
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            @endif
            @if ($service->short_description)
                <p>{{ $service->short_description }}</p>
            @endif
        </div>
    </div>
</div>
@else
<div class="order-wizard">
    <x-services::checkout
        :service="$service"
        :package="$package"
        :success-url="route('front.order.paid', ['slug' => $service->slug, 'package_id' => $package->id])" />
</div>
@endif
@endsection

@push('scripts')
@if (!$checkoutReady)
<script>
(function () {
    var form = document.getElementById('request-form');
    var submitBtn = document.getElementById('request-submit-btn');
    if (!form || !submitBtn) return;

    var name = form.querySelector('[name="name"]');
    var email = form.querySelector('[name="email"]');
    var phone = form.querySelector('[name="phone"]');
    var consent = form.querySelector('[name="consent"]');

    function refresh() {
        var valid = name.value.trim() && email.value.trim() && phone.value.trim() && consent.checked;
        submitBtn.disabled = !valid;
    }

    
    if (email) {
        var emailWrap = email.closest('.order-input-wrap');
        email.addEventListener('input', function () {
            if (emailWrap) {
                emailWrap.classList.toggle('is-valid', email.checkValidity() && email.value.trim() !== '');
            }
        });
    }

    
    if (phone) {
        phone.addEventListener('input', function () {
            var cleaned = phone.value.replace(/[^0-9+]/g, '');
            if (cleaned !== phone.value) {
                phone.value = cleaned;
            }
        });
    }

    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    refresh();
})();
</script>
@endif
@endpush
