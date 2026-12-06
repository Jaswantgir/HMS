{{--
  Patient registration
  Expected variables: none required (old input / $errors via session)
--}}
@extends('layouts.public')

@section('title', 'Patient Registration')
@section('meta_description', 'Create a ShifaCore Hospital patient account to book appointments and manage your health profile.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Create Patient Account',
    'subtitle' => 'Register once to prefill bookings and track your appointments.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Register'],
    ],
])

<section class="section section-alt">
    <div class="container">
        <div class="auth-card" style="max-width: 560px;">
            <div class="auth-header">
                <div class="mb-2"><i class="fa-solid fa-user-plus fa-2x"></i></div>
                <h1 class="h4 mb-1">Join ShifaCore</h1>
                <p class="mb-0 opacity-75 small">Patient registration — Lahore</p>
            </div>
            <div class="auth-body">
                <form method="POST" action="{{ url('/register') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name') }}" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name') }}" required>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autocomplete="email">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Mobile <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}" required placeholder="+92 3XX XXXXXXX">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                            <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                <option value="">Select</option>
                                @foreach (['Male', 'Female', 'Other'] as $g)
                                    <option value="{{ $g }}" @selected(old('gender') === $g)>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror"
                                   max="{{ date('Y-m-d') }}" value="{{ old('date_of_birth') }}" required>
                            @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" name="age" id="age" class="form-control" readonly placeholder="Auto">
                        </div>
                        <div class="col-12">
                            <label for="cnic" class="form-label">CNIC (optional)</label>
                            <input type="text" name="cnic" id="cnic" class="form-control @error('cnic') is-invalid @enderror"
                                   placeholder="xxxxx-xxxxxxx-x" value="{{ old('cnic') }}">
                            @error('cnic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="new-password" minlength="8">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                                   required autocomplete="new-password" minlength="8">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="terms" id="terms" value="1" required @checked(old('terms'))>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="{{ url('/terms') }}" target="_blank">Terms of Use</a> and <a href="{{ url('/privacy') }}" target="_blank">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-medical w-100 mt-4">
                        <i class="fa-solid fa-user-plus me-1"></i> Create Account
                    </button>
                </form>
                <p class="text-center text-muted small mt-3 mb-0">
                    Already registered? <a href="{{ url('/login') }}">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
