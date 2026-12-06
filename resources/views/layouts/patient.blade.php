<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Patient Portal') | ShifaCore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sc-blue: #0b5ed7; --sc-navy: #0a3d91; --sc-bg: #f5f8fc; }
        body { background: var(--sc-bg); min-height: 100vh; }
        .patient-nav { background: #fff; border-bottom: 1px solid #e6edf5; }
        .patient-nav .navbar-brand { color: var(--sc-navy); font-weight: 700; }
        .patient-nav .nav-link.active { color: var(--sc-blue) !important; font-weight: 600; }
        .patient-wrap { max-width: 1100px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }
        .portal-card { background: #fff; border: 1px solid #e6edf5; border-radius: .85rem; padding: 1.25rem; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg patient-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('patient.dashboard') }}"><i class="fa-solid fa-heart-pulse me-1 text-primary"></i> ShifaCore Patient</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#patientNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="patientNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}" href="{{ route('patient.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('patient.appointments.*') ? 'active' : '' }}" href="{{ route('patient.appointments.index') }}">Appointments</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('patient.records.*') ? 'active' : '' }}" href="{{ route('patient.records.index') }}">Records</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('patient.profile.*') ? 'active' : '' }}" href="{{ route('patient.profile.edit') }}">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/appointments/book') }}">Book</a></li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-outline-primary ms-lg-2">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main class="patient-wrap">
    @include('partials.patient.flash')
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
