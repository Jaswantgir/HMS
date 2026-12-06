@extends('layouts.public')

@section('title', 'Forgot Password')
@section('meta_description', 'Reset your ShifaCore Hospital account password.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Forgot Password',
    'subtitle' => 'Enter your account email to receive a reset link.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Login', 'url' => route('login')],
        ['label' => 'Forgot Password'],
    ],
])

<section class="section section-alt">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="mb-2"><i class="fa-solid fa-key fa-2x"></i></div>
                <h1 class="h4 mb-1">Reset Password</h1>
                <p class="mb-0 opacity-75 small">We will email you a secure reset link</p>
            </div>
            <div class="auth-body">
                @include('partials.public.flash')
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-medical w-100 mb-3">
                        <i class="fa-solid fa-paper-plane me-1"></i> Send Reset Link
                    </button>
                </form>
                <p class="text-center text-muted small mb-0">
                    <a href="{{ route('login') }}">Back to login</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
