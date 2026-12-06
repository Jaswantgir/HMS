{{--
  Patient login
  Expected variables: none required (old input / $errors via session)
--}}
@extends('layouts.public')

@section('title', 'Login')
@section('meta_description', 'Sign in to ShifaCore Hospital as a patient or staff member.')

@section('content')
<section class="auth-page">
    <div class="container">
        <nav class="auth-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>Login</span>
        </nav>

        <div class="auth-shell">
            <div class="auth-card auth-card--premium">
                <div class="auth-header">
                    <div class="auth-header__badge" aria-hidden="true">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h1 class="auth-header__title">Welcome Back</h1>
                    <p class="auth-header__subtitle">Patient portal &amp; staff admin login</p>
                </div>

                <div class="auth-body">
                    @include('partials.public.flash')

                    <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email or Mobile</label>
                            <div class="auth-input">
                                <i class="fa-solid fa-envelope auth-input__icon" aria-hidden="true"></i>
                                <input
                                    type="text"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                    autofocus
                                    placeholder="email@example.com or +92 3XX…"
                                >
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="auth-input">
                                <i class="fa-solid fa-lock auth-input__icon" aria-hidden="true"></i>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                >
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="auth-form__meta mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="auth-link">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-medical auth-submit w-100">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="auth-divider"><span>or</span></div>

                    <div class="auth-footer-links">
                        <p class="mb-2">
                            New patient?
                            <a href="{{ route('register') }}" class="auth-link">Create an account</a>
                        </p>
                        <p class="mb-0">
                            Prefer not to register?
                            <a href="{{ route('appointments.book') }}" class="auth-link">Book as guest</a>
                        </p>
                    </div>

                    <div class="auth-trust">
                        <span><i class="fa-solid fa-shield-halved"></i> Secure login</span>
                        <span><i class="fa-solid fa-user-doctor"></i> Staff &amp; patients</span>
                        <span><i class="fa-solid fa-hospital"></i> ShifaCore HMS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
