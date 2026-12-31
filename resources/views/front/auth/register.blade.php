@extends('front.include.app')

@section('title', 'Create an Account - Blue Flamingo Solutions')
@section('meta_description', 'Create a Blue Flamingo account to track your orders and subscriptions.')

@push('styles')
<style>
.auth-wizard{max-width:460px;margin:0 auto;padding:152px 20px 60px;}
@media (max-width: 767px){.auth-wizard{padding-top:80px;}}
.auth-wizard h1{font-size:2rem;margin-bottom:4px;text-align:center;}
.auth-subtitle{text-align:center;color:var(--contrast-2,#575760);margin-bottom:32px;}
.auth-card{background:#f7f8f9;border-radius:16px;padding:28px;}
.order-field{margin-bottom:18px;}
.order-field label{display:block;font-weight:600;margin-bottom:6px;font-size:.9rem;}
.order-field input{width:100%;padding:12px 14px;border-radius:8px;border:1px solid #ddd;font-size:1rem;font-family:inherit;}
.order-btn{width:100%;padding:16px;border-radius:999px;border:none;font-size:1.1rem;cursor:pointer;color:#fff;background:var(--pink,#F735F5);}
.auth-switch{text-align:center;margin-top:20px;font-size:.95rem;color:var(--contrast-2,#575760);}
.auth-switch a{color:var(--pink,#F735F5);font-weight:600;}
</style>
@endpush

@section('content')
<div class="auth-wizard">
    <h1>Create Account</h1>
    <p class="auth-subtitle">Sign up to track your orders and subscriptions.</p>

    <div class="auth-card">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="order-field">
                <label>Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Alex Carter" required autofocus>
            </div>
            <div class="order-field">
                <label>Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="alex@company.com" required>
            </div>
            <div class="order-field">
                <label>Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+44 7911 123456">
            </div>
            <div class="order-field">
                <label>Password *</label>
                <input type="password" name="password" placeholder="At least 6 characters" required>
            </div>
            <div class="order-field">
                <label>Confirm Password *</label>
                <input type="password" name="password_confirmation" placeholder="••••••••" required>
            </div>
            <button type="submit" class="order-btn">Create Account</button>
        </form>
    </div>

    <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Login</a></p>
</div>
@endsection
