{{--
  Public homepage
  Expected variables:
    $departments  — Collection of Department (name, description, icon, code)
    $doctors      — Collection of Doctor with user & department relations
    $services     — Collection/array of services (name, description, icon)
    $testimonials — Collection/array (name, location, message, rating)
--}}
@extends('layouts.public')

@section('title', 'Home')
@section('meta_description', 'ShifaCore Hospital, Gulberg III Lahore — book OPD appointments online, check emergency bed availability, and meet our specialist doctors.')

@section('content')

{{-- Hero --}}
<section class="hero-section">
    <div class="hero-video-wrap" aria-hidden="true">
        <video
            id="heroBgVideo"
            class="hero-bg-video"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            poster=""
        >
            <source src="{{ asset('videos/bg-video.mp4') }}" type="video/mp4">
        </video>
        <div class="hero-video-overlay"></div>
    </div>
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="hero-badge"><i class="fa-solid fa-shield-heart me-1"></i> Trusted Care in Gulberg III, Lahore</span>
                <h1>Compassionate Healthcare for Every Family</h1>
                <p class="lead">ShifaCore Hospital brings together experienced consultants, modern diagnostics, and 24/7 emergency services — so you can focus on recovery while we handle the rest.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ url('/appointments/book') }}" class="btn btn-hero"><i class="fa-solid fa-calendar-check me-2"></i>Book Appointment</a>
                    <a href="{{ url('/emergency/availability') }}" class="btn btn-hero-outline"><i class="fa-solid fa-truck-medical me-2"></i>Emergency Availability</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <strong>50+</strong>
                        <span>Specialist Doctors</span>
                    </div>
                    <div class="stat-item">
                        <strong>12</strong>
                        <span>Clinical Departments</span>
                    </div>
                    <div class="stat-item">
                        <strong>24/7</strong>
                        <span>Emergency & ICU</span>
                    </div>
                    <div class="stat-item">
                        <strong>15+</strong>
                        <span>Years of Service</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="bg-white bg-opacity-10 border border-light border-opacity-25 rounded-4 p-4 text-white">
                    <h5 class="mb-3"><i class="fa-solid fa-stethoscope me-2"></i>Quick Patient Actions</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check mt-1"></i>
                            <span>Book OPD with real-time slot selection</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check mt-1"></i>
                            <span>Retrieve guest bookings with a private access token</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check mt-1"></i>
                            <span>Check ICU, ED, and ventilator status live</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check mt-1"></i>
                            <span>Submit emergency pre-arrival requests</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Emergency Assistance --}}
<section class="emergency-strip">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <h5 class="mb-1"><i class="fa-solid fa-truck-medical me-2"></i>Need Emergency Assistance?</h5>
                <p class="mb-0 opacity-90">Our Emergency Department operates round the clock. Call our dedicated line or submit a pre-arrival request so our team can prepare.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="tel:+9242111911911" class="btn btn-light btn-sm fw-bold me-2 mb-1"><i class="fa-solid fa-phone me-1"></i> +92 42 111 911 911</a>
                <a href="{{ url('/emergency/request') }}" class="btn btn-outline-light btn-sm fw-bold mb-1">Request Help</a>
            </div>
        </div>
    </div>
</section>

{{-- Services (same cards as Services page) --}}
<section class="section section-alt" id="services">
    <div class="container">
        <span class="section-eyebrow">Hospital Facilities</span>
        <h2 class="section-title">Our Services</h2>
        <p class="section-subtitle">The same service directory available on our Services page — click any card for full details.</p>
        <div class="row g-3 services-grid">
            @forelse (($services ?? []) as $service)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    @include('partials.public.service-card', ['service' => $service])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Services will appear here once published by the hospital.</div>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/services') }}" class="btn btn-outline-medical">View All Services</a>
        </div>
    </div>
</section>

{{-- Medical Departments --}}
<section class="section section-alt">
    <div class="container">
        <span class="section-eyebrow">Clinical Excellence</span>
        <h2 class="section-title">Medical Departments</h2>
        <p class="section-subtitle">Integrated specialty units staffed by consultant physicians and supported by dedicated nursing teams.</p>
        <div class="row g-4">
            @forelse (($departments ?? []) as $department)
                <div class="col-md-6 col-lg-3">
                    <div class="sc-card dept-card">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fa-solid {{ $department->icon ?? 'fa-hospital' }}"></i>
                            </div>
                            <h5 class="mb-2">{{ $department->name }}</h5>
                            <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($department->description ?? 'Specialist outpatient and inpatient care.', 100) }}</p>
                            <a href="{{ url('/departments') }}#dept-{{ $department->id }}" class="fw-semibold">Learn more <i class="fa-solid fa-arrow-right ms-1 small"></i></a>
                        </div>
                    </div>
                </div>
            @empty
                @foreach ([
                    ['Cardiology', 'fa-heart-pulse', 'Heart and vascular diagnostics, angioplasty support, and cardiac rehabilitation.'],
                    ['Orthopedics', 'fa-bone', 'Joint replacement, fracture management, and sports injury clinics.'],
                    ['General Medicine', 'fa-user-doctor', 'Primary internal medicine, chronic disease management, and preventive care.'],
                    ['Gynecology & Obs', 'fa-person-pregnant', 'Antenatal care, maternity services, and women’s health consultations.'],
                ] as $fallback)
                    <div class="col-md-6 col-lg-3">
                        <div class="sc-card dept-card">
                            <div class="card-body">
                                <div class="card-icon"><i class="fa-solid {{ $fallback[1] }}"></i></div>
                                <h5 class="mb-2">{{ $fallback[0] }}</h5>
                                <p class="text-muted small mb-0">{{ $fallback[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/departments') }}" class="btn btn-medical">All Departments</a>
        </div>
    </div>
</section>

{{-- Find a Doctor --}}
<section class="section find-doctor-home" id="find-a-doctor">
    <div class="container">
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-8">
                <span class="section-eyebrow">Consultant Directory</span>
                <h2 class="section-title mb-2">Find a Doctor</h2>
                <p class="section-subtitle mb-0">Browse specialist consultants by department, review professional profiles, and book an appointment online in a few steps.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ url('/find-a-doctor') }}" class="btn btn-medical btn-lg">
                    <i class="fa-solid fa-magnifying-glass-plus me-2"></i>Find a Doctor
                </a>
            </div>
        </div>

        <div class="row g-4 find-doctor-grid">
            @forelse (($doctors ?? []) as $doctor)
                <div class="col-sm-6 col-lg-3">
                    @include('partials.public.doctor-card', ['doctor' => $doctor])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border mb-0">Doctor profiles will appear once published by the hospital directory.</div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/find-a-doctor') }}" class="btn btn-outline-medical">View Complete Doctor Directory</a>
        </div>
    </div>
</section>

{{-- How Booking Works --}}
<section class="section section-alt">
    <div class="container">
        <span class="section-eyebrow">Simple Process</span>
        <h2 class="section-title">How Booking Works</h2>
        <p class="section-subtitle">Complete one simple form — select your doctor, choose a slot, and confirm your appointment online.</p>
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <h6>Choose Department</h6>
                    <p class="small text-muted mb-0">Select the specialty that matches your clinical need.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="step-item">
                    <div class="step-number">2</div>
                    <h6>Pick Your Doctor</h6>
                    <p class="small text-muted mb-0">View consultants, specialties, and consultation days.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="step-item">
                    <div class="step-number">3</div>
                    <h6>Select Date & Slot</h6>
                    <p class="small text-muted mb-0">Live slots load for the chosen doctor and day.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="step-item">
                    <div class="step-number">4</div>
                    <h6>Confirm Details</h6>
                    <p class="small text-muted mb-0">Receive an appointment number and QR check-in code.</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/appointments/book') }}" class="btn btn-medical btn-lg"><i class="fa-solid fa-calendar-plus me-2"></i>Start Booking</a>
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="section">
    <div class="container">
        <span class="section-eyebrow">Patient Stories</span>
        <h2 class="section-title">What Families Say</h2>
        <p class="section-subtitle">Feedback from patients who used our OPD, maternity, and emergency services.</p>
        <div class="row g-4">
            @php
                $defaultTestimonials = [
                    ['name' => 'Ayesha Siddiqui', 'location' => 'Gulberg, Lahore', 'message' => 'Booking online saved us a long wait at reception. Dr. Sadia explained every step of my father’s cardiac workup clearly.', 'rating' => 5],
                    ['name' => 'Muhammad Usman', 'location' => 'DHA Phase 5', 'message' => 'The orthopedic team managed my knee injury with care. Physiotherapy guidance after the visit made recovery smoother.', 'rating' => 5],
                    ['name' => 'Fatima Rizwan', 'location' => 'Model Town', 'message' => 'Labour room staff were attentive throughout the night. We felt supported from admission to discharge.', 'rating' => 5],
                ];
                $testimonialList = !empty($testimonials) && count($testimonials) ? $testimonials : $defaultTestimonials;
            @endphp
            @foreach ($testimonialList as $t)
                @php
                    $tName = is_array($t) ? ($t['name'] ?? '') : ($t->name ?? '');
                    $tLoc = is_array($t) ? ($t['location'] ?? '') : ($t->location ?? '');
                    $tMsg = is_array($t) ? ($t['message'] ?? '') : ($t->message ?? '');
                    $tRating = (int) (is_array($t) ? ($t['rating'] ?? 5) : ($t->rating ?? 5));
                @endphp
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                        <p class="mb-3">{{ $tMsg }}</p>
                        <div class="mb-2 text-warning small">
                            @for ($i = 0; $i < $tRating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                        <div class="author-name">{{ $tName }}</div>
                        <div class="author-meta">{{ $tLoc }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Contact + Maps --}}
<section class="section section-alt" id="contact-home">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <span class="section-eyebrow">Visit Us</span>
                <h2 class="section-title">Contact ShifaCore</h2>
                <p class="section-subtitle mb-4">We are located in the heart of Gulberg III with easy access from Main Boulevard and MM Alam Road.</p>

                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <strong>Address</strong>
                        <p class="mb-0 text-muted">45 Shifa Avenue, Gulberg III, Lahore, Pakistan</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <strong>Phone</strong>
                        <p class="mb-0 text-muted"><a href="tel:+9242111744322">+92 42 111 744 322</a></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-truck-medical"></i></div>
                    <div>
                        <strong>Emergency</strong>
                        <p class="mb-0 text-muted"><a href="tel:+9242111911911">+92 42 111 911 911</a></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <strong>Email</strong>
                        <p class="mb-0 text-muted"><a href="mailto:info@shifacore.pk">info@shifacore.pk</a></p>
                    </div>
                </div>
                <a href="{{ url('/contact') }}" class="btn btn-medical mt-2">Full Contact Page</a>
            </div>
            <div class="col-lg-7">
                {{-- Google Maps embed placeholder: Gulberg III, Lahore --}}
                <iframe
                    class="map-embed"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13605.184!2d74.3436!3d31.5105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39190483e58107d9%3A0xc182b99b8aaadb3a!2sGulberg%20III%2C%20Lahore!5e0!3m2!1sen!2s!4v1700000000000"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="ShifaCore Hospital location — Gulberg III, Lahore"></iframe>
                <p class="small text-muted mt-2 mb-0"><i class="fa-solid fa-map me-1"></i> Map shows Gulberg III, Lahore — replace with exact hospital pin when coordinates are finalized.</p>
            </div>
        </div>
    </div>
</section>

@endsection
