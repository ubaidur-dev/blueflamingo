@extends('front.include.app')

@section('title', 'Thank You - Blue Flamingo Solutions')

@section('content')
<article style="max-width: 640px; margin: 0 auto; padding: 80px 20px; text-align: center;">
    <div style="width: 72px; height: 72px; border-radius: 50%; background: #e6ffed; color: #1b5e20; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 24px;">
        ✓
    </div>
    <h1 style="font-size: 2rem; margin-bottom: 12px;">Thank You</h1>
    <p style="color: var(--contrast-2, #575760); margin-bottom: 32px;">
        We've received your request and will be in touch shortly.
    </p>

    <a href="{{ url('/') }}" class="gb-button gb-button-ce5358a1 gb-button-text btn-primary"
       style="text-decoration: none;">
        Back to Homepage
    </a>
</article>
@endsection
