@extends('front.include.app')

@section('title', 'My Orders - Blue Flamingo Solutions')
@section('meta_description', 'View your orders, subscriptions and requests with Blue Flamingo.')

@push('styles')
<style>
.orders-wizard{max-width:900px;margin:0 auto;padding:152px 20px 60px;}
@media (max-width: 767px){.orders-wizard{padding-top:80px;}}
.orders-wizard h1{font-size:2rem;margin-bottom:4px;text-align:center;}
.orders-subtitle{text-align:center;color:var(--contrast-2,#575760);margin-bottom:40px;}
.order-card{background:#f7f8f9;border-radius:16px;padding:22px 24px;margin-bottom:16px;display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;}
.order-card-main h3{margin:0 0 4px;font-size:1.1rem;}
.order-card-main p{margin:0;color:var(--contrast-2,#575760);font-size:.9rem;}
.order-card-meta{text-align:right;}
.order-card-meta .price{font-weight:700;font-size:1.15rem;margin-bottom:6px;}
.order-status{display:inline-block;padding:4px 12px;border-radius:999px;font-size:.78rem;font-weight:700;text-transform:capitalize;}
.order-status.active,.order-status.trialing{background:#e3f8e9;color:#1b9e4b;}
.order-status.pending,.order-status.incomplete{background:#fff4e0;color:#b97b05;}
.order-status.past_due,.order-status.unpaid{background:#ffe6e6;color:#c0273a;}
.order-status.canceled,.order-status.suspended,.order-status.rejected{background:#ececee;color:#575760;}
.order-status.contacted{background:#e3f1ff;color:#0b63ce;}
.order-status.in_progress{background:#eae6ff;color:#5b3ccf;}
.order-status.completed{background:#e3f8e9;color:#1b9e4b;}
.gateway-badge{display:inline-flex;align-items:center;gap:5px;font-size:.78rem;font-weight:700;padding:3px 10px;border-radius:999px;color:#fff;}
.gateway-badge.stripe{background:#635BFF;}
.gateway-badge.paypal{background:#0070BA;}
.orders-empty{text-align:center;background:#f7f8f9;border-radius:16px;padding:48px 24px;color:var(--contrast-2,#575760);}
.orders-empty a{color:var(--pink,#F735F5);font-weight:600;}
</style>
@endpush

@section('content')
<div class="orders-wizard">
    <h1>My Orders</h1>
    <p class="orders-subtitle">Everything you've requested or subscribed to with Blue Flamingo.</p>

    @if ($subscriptions->isEmpty())
        <div class="orders-empty">
            You haven't placed any orders yet. <a href="{{ url('/') }}">Browse our services</a> to get started.
        </div>
    @else
        @foreach ($subscriptions as $subscription)
            <div class="order-card">
                <div class="order-card-main">
                    <h3>{{ $subscription->service->name ?? 'Service' }} | {{ $subscription->package->name ?? 'Package' }}</h3>
                    <p>{{ $subscription->package->billing_label ?? '' }} | {{ $subscription->created_at->format('d M Y') }}</p>
                    @if ($subscription->paypal_subscription_id)
                        <span class="gateway-badge paypal"><i class="fab fa-paypal"></i> PayPal</span>
                    @elseif ($subscription->stripe_subscription_id)
                        <span class="gateway-badge stripe"><i class="fab fa-stripe"></i> Stripe</span>
                    @endif
                </div>
                <div class="order-card-meta">
                    <div class="price">${{ number_format($subscription->package->price ?? 0, 2) }}</div>
                    <span class="order-status {{ $subscription->status }}">
                        {{ $subscription->status === 'pending' ? 'Request Submitted' : str_replace('_', ' ', $subscription->status) }}
                    </span>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
