@extends('front.include.app')

@section('title', 'Booking Confirmed - Blue Flamingo Solutions')

@section('content')
<article style="max-width: 640px; margin: 152px auto 80px; padding: 0 20px 80px; text-align: center;">
    <div style="width: 72px; height: 72px; border-radius: 50%; background: #e6ffed; color: #1b5e20; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 24px;">
        ✓
    </div>
    <h1 style="font-size: 2rem; margin-bottom: 12px;">Booking Confirmed</h1>
    <p style="color: var(--contrast-2, #575760); margin-bottom: 32px;">
        Thank you. Your order has been received and is now being confirmed.
    </p>

    <div style="text-align: left; background: #f7f8f9; border-radius: 16px; padding: 24px; margin-bottom: 32px;">
        @foreach ($order->items as $item)
        <div style="padding: 12px 0;">
            <div style="font-size: 1.05rem; font-weight: 600;">{{ $item->product_name }}</div>
            @if (!empty($item->plan_label))
            <div style="font-size: 0.95rem; color: var(--contrast-2, #8a8a93); margin-top: 4px;">{{ $item->plan_label }}</div>
            @endif
        </div>
        @endforeach
        <hr style="border-color: #ddd; margin: 12px 0;">
        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 1.1rem; font-weight: 700;">
            <span>Total Paid</span>
            <span>${{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>

    <a href="{{ url('/') }}" class="gb-button gb-button-ce5358a1 gb-button-text btn-primary"
       style="text-decoration: none;">
        Back to Homepage
    </a>
</article>
@endsection
