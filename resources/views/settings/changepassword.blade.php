@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/change-password.css') }}?v={{ file_exists(public_path('assets/css/change-password.css')) ? filemtime(public_path('assets/css/change-password.css')) : '1' }}">
@endsection

@section('content')
<div class="page-wrapper">
    <div class="content container-fluid change-password-page">
        <header class="change-password-hero">
            <p class="change-password-eyebrow">Account security</p>
            <h1>Change Password</h1>
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Change Password</li>
                </ol>
            </nav>
        </header>

        {!! Toastr::message() !!}

        <div class="change-password-card">
            <div class="change-password-card-header">
                <span class="change-password-icon"><i class="la la-lock" aria-hidden="true"></i></span>
                <div>
                    <h2>Update your password</h2>
                    <p>Use a strong password that you do not use on other websites.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('change/password/db') }}" class="change-password-form">
                @csrf
                <div class="form-group">
                    <label for="current_password">Current password</label>
                    <input id="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" autocomplete="current-password" placeholder="Enter current password">
                    @error('current_password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="new_password">New password</label>
                    <input id="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror" name="new_password" autocomplete="new-password" placeholder="Enter new password">
                    @error('new_password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="new_confirm_password">Confirm new password</label>
                    <input id="new_confirm_password" type="password" class="form-control @error('new_confirm_password') is-invalid @enderror" name="new_confirm_password" autocomplete="new-password" placeholder="Re-enter new password">
                    @error('new_confirm_password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="change-password-actions">
                    <a href="{{ route('home') }}" class="btn change-password-cancel">Cancel</a>
                    <button type="submit" class="btn change-password-submit"><i class="la la-check" aria-hidden="true"></i> Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
