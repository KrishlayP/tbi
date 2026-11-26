@extends('layouts.app')
@section('title', 'SIIC Incubation Portal - Login')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/siic-portal-theme.css') }}?v={{ filemtime(public_path('assets/css/siic-portal-theme.css')) }}">
@endsection

@section('content')

<main class="siic-login-page">
    <section class="siic-brand-panel" aria-label    ="SIIC Incubation Portal">
        <div class="brand-content">
            <a class="brand-logo" href="{{ url('/') }}" aria-label="SIIC IIT Kanpur home">
                <div class="brand-logo-wrap">
                    <img src="{{ URL::to('assets/img/siic-iitk-logo.png') }}" alt="SIIC IIT Kanpur Logo">
                    
                </div>
            </a>
            <span class="brand-eyebrow">SIIC IIT KANPUR</span>
            <h1>Turning bold ideas into real-world impact.</h1>
            <p>Access the SIIC Incubation Portal to manage applications, startup progress and evaluation workflows.</p>
        </div>
    </section>

    <section class="siic-login-panel">
        <div class="mobile-login-hero">
            <span>SIIC IIT KANPUR</span>
            <strong>Incubation Portal</strong>
            <a class="mobile-login-logo" href="{{ url('/') }}" aria-label="SIIC IIT Kanpur home">
                <img class="logo-white" src="{{ URL::to('assets/img/siic_logo_white.png') }}" alt="Startup Incubation and Innovation Centre, IIT Kanpur">
                <img class="logo-black" src="{{ URL::to('assets/img/siic-logo-black.webp') }}" alt="Startup Incubation and Innovation Centre, IIT Kanpur">
            </a>
        </div>
        <div class="login-card">
            {!! Toastr::message() !!}
            <h2>Welcome back</h2>
            <p class="login-subtitle">Sign in to continue to your dashboard.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <i class="fa fa-envelope-o" aria-hidden="true"></i>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" autofocus>
                    </div>  
                    @error('email')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter your password" autocomplete="current-password">
                        <button class="password-toggle" type="button" id="passwordToggle" aria-label="Show password"><i class="fa fa-eye" aria-hidden="true"></i></button>
                    </div>
                    @error('password')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                </div>
                <div class="forgot-row"><a href="{{ route('forget-password') }}">Forgot password?</a></div>
                <button class="login-submit" type="submit">Sign in</button>
            </form>
        </div>
        <div class="powered-ribbon">Developed and Maintained by IT Team, SIIC IIT Kanpur</div>
    </section>
</main>
@endsection

@section('script')
<script src="{{ asset('assets/js/siic-portal.js') }}?v={{ filemtime(public_path('assets/js/siic-portal.js')) }}"></script>
@endsection
