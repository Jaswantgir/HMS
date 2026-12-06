@extends('layouts.public')

@section('title', 'Reset Password')
@section('meta_description', 'Choose a new password for your ShifaCore account.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Set New Password',
    'subtitle' => 'Choose a strong password for your account.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Login', 'url' => route('login')],
        ['label' => 'Reset Password'],
    ],
])

<section class="section section-alt">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="mb-2"><i class="fa-solid fa-lock fa-2x"></i></div>
                <h1 class="h4 mb-1">New Password</h1>
                <p class="mb-0 opacity-75 small">Enter and confirm your new password</p>
            </div>
            <div class="auth-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $email) }}" required autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                               required autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                               required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-medical w-100">
                        <i class="fa-solid fa-check me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
