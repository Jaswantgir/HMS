<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'ShifaCore Hospital — trusted multi-specialty healthcare in Gulberg III, Lahore. Book appointments, view emergency availability, and connect with our specialists.')">
    <title>@yield('title', 'ShifaCore Hospital') | ShifaCore Hospital, Lahore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/public.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="public-body d-flex flex-column min-vh-100">

    {{-- Top contact bar --}}
    <div class="top-bar">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-3">
                    <a href="tel:+9242111744322"><i class="fa-solid fa-phone me-1"></i> +92 42 111 744 322</a>
                    <a href="tel:+9242111911911" class="emergency-link"><i class="fa-solid fa-truck-medical me-1"></i> Emergency: +92 42 111 911 911</a>
                    <a href="mailto:info@shifacore.pk" class="d-none d-md-inline"><i class="fa-solid fa-envelope me-1"></i> info@shifacore.pk</a>
                </div>
                <div class="d-none d-md-block">
                    <i class="fa-solid fa-location-dot me-1"></i> 45 Shifa Avenue, Gulberg III, Lahore
                </div>
            </div>
        </div>
    </div>

    {{-- Main navigation --}}
    <nav class="navbar navbar-expand-lg sc-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <span class="brand-mark"><i class="fa-solid fa-heart-pulse"></i></span>
                ShifaCore
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('departments*') ? 'active' : '' }}" href="{{ url('/departments') }}">Departments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('doctors*') || request()->is('find-a-doctor') ? 'active' : '' }}" href="{{ url('/find-a-doctor') }}">Find a Doctor</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('services*') ? 'active' : '' }}" href="{{ url('/services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('emergency*') ? 'active' : '' }}" href="{{ url('/emergency') }}">Emergency</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('appointments/lookup*') || request()->is('guest*') ? 'active' : '' }}" href="{{ url('/appointments/lookup') }}">Find Booking</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/patient/dashboard') }}"><i class="fa-solid fa-user me-1"></i> My Account</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('login') || request()->is('register') ? 'active' : '' }}" href="{{ url('/login') }}">Login</a>
                        </li>
                    @endauth
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-book" href="{{ url('/appointments/book') }}"><i class="fa-solid fa-calendar-check me-1"></i> Book Appointment</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @include('partials.public.flash')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="sc-footer mt-auto">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand"><i class="fa-solid fa-heart-pulse me-2"></i>ShifaCore Hospital</div>
                    <p class="mb-3">A multi-specialty hospital in Gulberg III, Lahore, delivering compassionate clinical care, modern diagnostics, and 24/7 emergency services for families across Punjab.</p>
                    <div class="footer-visual mb-3">
                        <img
                            src="{{ asset('images/footer/hospital.jpg') }}"
                            alt="ShifaCore Hospital campus"
                            class="footer-visual__img"
                            loading="lazy"
                            width="640"
                            height="360"
                        >
                    </div>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6>Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/departments') }}">Departments</a></li>
                        <li><a href="{{ url('/doctors') }}">Our Doctors</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/appointments/book') }}">Book Appointment</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6>Patient Support</h6>
                    <ul class="footer-links">
                        <li><a href="{{ url('/emergency') }}">Emergency Portal</a></li>
                        <li><a href="{{ url('/emergency/availability') }}">Emergency Availability</a></li>
                        <li><a href="{{ url('/emergency/request') }}">Emergency Request</a></li>
                        <li><a href="{{ url('/appointments/lookup') }}">Find My Booking</a></li>
                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                        <li><a href="{{ url('/privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('/terms') }}">Terms of Use</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6>Contact</h6>
                    <ul class="footer-links">
                        <li><i class="fa-solid fa-location-dot me-2"></i>45 Shifa Avenue, Gulberg III, Lahore, Pakistan</li>
                        <li><a href="tel:+9242111744322"><i class="fa-solid fa-phone me-2"></i>+92 42 111 744 322</a></li>
                        <li><a href="tel:+9242111911911"><i class="fa-solid fa-truck-medical me-2"></i>Emergency: +92 42 111 911 911</a></li>
                        <li><a href="mailto:info@shifacore.pk"><i class="fa-solid fa-envelope me-2"></i>info@shifacore.pk</a></li>
                        <li><i class="fa-solid fa-clock me-2"></i>OPD: Mon–Sat, 9:00 AM – 9:00 PM</li>
                        <li><i class="fa-solid fa-hospital me-2"></i>Emergency: Open 24 hours</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} ShifaCore Hospital. All rights reserved.</span>
                <span>Hospital Management System — Lahore, Pakistan</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/public.js') }}"></script>
    @stack('scripts')
</body>
</html>
