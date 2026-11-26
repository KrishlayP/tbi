@extends('layouts.app')
@section('title', 'SIIC Incubation Portal - Forgot Password')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/siic-portal-theme.css') }}?v={{ filemtime(public_path('assets/css/siic-portal-theme.css')) }}">
@endsection

@section('content')
<main class="siic-login-page">
    <section class="siic-brand-panel" aria-label="SIIC Incubation Portal">
        <div class="brand-content">
            <a class="brand-logo" href="{{ url('/') }}" aria-label="SIIC IIT Kanpur home">
                <div class="brand-logo-wrap">
                    <img src="{{ URL::to('assets/img/siic-iitk-logo.png') }}" alt="SIIC IIT Kanpur Logo">
                    
                </div>
            </a>
            <span class="brand-eyebrow">SIIC IIT KANPUR</span>
            <h1>Secure access to your incubation journey.</h1>
            <p>Forgot your account password? No problem. Provide your registered email address and we will send a secure password reset link to get you back on track.</p>

            <!-- <ul class="brand-checklist">
                <li>
                    <i class="fa fa-shield" aria-hidden="true"></i>
                    <span>Official IIT Kanpur Incubation & Innovation Portal</span>
                </li>
                <li>
                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                    <span>Instant reset link sent to your verified registered email</span>
                </li>
                <li>
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <span>End-to-end encrypted password recovery</span>
                </li>
            </ul> -->
        </div>
    </section>

    <section class="siic-login-panel">
        <div class="mobile-login-hero">
            <span>SIIC IIT KANPUR</span>
            <strong>Password Recovery</strong>
            <a class="mobile-login-logo" href="{{ url('/') }}" aria-label="SIIC IIT Kanpur home">
                <img class="logo-white" src="{{ URL::to('assets/img/siic-logo-header.png') }}" alt="Startup Incubation and Innovation Centre, IIT Kanpur">
                <img class="logo-black" src="{{ URL::to('assets/img/siic-logo-black.webp') }}" alt="Startup Incubation and Innovation Centre, IIT Kanpur">
            </a>
        </div>
        <div class="login-card auth-card-compact">
            <a href="{{ route('login') }}" class="auth-back-link" title="Return to Login">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Back to sign in</span>
            </a>

            {!! Toastr::message() !!}

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                    <i class="fa fa-check-circle" style="margin-right: 6px;"></i> {{ session('status') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="outline: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="auth-badge-icon">
                <i class="fa fa-key" aria-hidden="true"></i>
            </div>

            <h2>Forgot Password?</h2>
            <p class="login-subtitle">Enter your registered email address to receive password reset instructions.</p>

            <form method="POST" action="{{ route('forget-password') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <i class="fa fa-envelope-o" aria-hidden="true"></i>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Enter your registered email" autocomplete="email" autofocus>
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="auth-info-box">
                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                    <div>A one-time reset link will be sent to this email. Please check your inbox and spam folder.</div>
                </div>

                <button class="login-submit" type="submit">
                    Send Reset Link
                    <i class="fa fa-paper-plane" aria-hidden="true" style="margin-left: 8px;"></i>
                </button>

                <p class="auth-footer-prompt">
                    Remember your password? <a href="{{ route('login') }}">Sign In</a>
                </p>
            </form>
        </div>
        <div class="powered-ribbon">Developed and Maintained by IT Team, SIIC IIT Kanpur</div>
    </section>
</main>
@endsection

@section('script')
<script src="{{ asset('assets/js/siic-portal.js') }}?v={{ filemtime(public_path('assets/js/siic-portal.js')) }}"></script>
@endsection
