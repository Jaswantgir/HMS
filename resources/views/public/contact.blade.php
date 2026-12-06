{{--
  Contact page
  Expected variables: none required (form posts to controller; flash via session)
--}}
@extends('layouts.public')

@section('title', 'Contact Us')
@section('meta_description', 'Contact ShifaCore Hospital, Gulberg III Lahore — phone, email, directions, and enquiry form.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Contact Us',
    'subtitle' => 'Reach our reception, emergency desk, or send a general enquiry.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Contact'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <strong>Hospital Address</strong>
                        <p class="mb-0 text-muted">45 Shifa Avenue, Gulberg III,<br>Lahore, Punjab, Pakistan</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <strong>Main Switchboard</strong>
                        <p class="mb-0 text-muted"><a href="tel:+9242111744322">+92 42 111 744 322</a></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-truck-medical"></i></div>
                    <div>
                        <strong>Emergency (24/7)</strong>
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
                <div class="contact-info-item">
                    <div class="icon-wrap"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <strong>Working Hours</strong>
                        <p class="mb-0 text-muted">OPD: Monday – Saturday, 9:00 AM – 9:00 PM<br>Emergency & ICU: Open 24 hours</p>
                    </div>
                </div>

                <iframe
                    class="map-embed mt-3"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13605.184!2d74.3436!3d31.5105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39190483e58107d9%3A0xc182b99b8aaadb3a!2sGulberg%20III%2C%20Lahore!5e0!3m2!1sen!2s!4v1700000000000"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="ShifaCore Hospital — Gulberg III, Lahore"
                    style="height: 260px;"></iframe>
            </div>
            <div class="col-lg-7">
                <div class="sc-card p-4 p-md-5">
                    <h3 class="h5 text-medical mb-3">Send an Enquiry</h3>
                    <p class="text-muted small">For appointment changes call reception. Use this form for general questions, feedback, or media requests.</p>
                    <form method="POST" action="{{ url('/contact') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach (['General Enquiry', 'Appointment Support', 'Feedback', 'Billing Query', 'Corporate / Media', 'Other'] as $subj)
                                        <option value="{{ $subj }}" @selected(old('subject') === $subj)>{{ $subj }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea name="message" id="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-medical mt-4">
                            <i class="fa-solid fa-paper-plane me-1"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
