{{--
  Terms of Use — static legal content
  Expected variables: none
--}}
@extends('layouts.public')

@section('title', 'Terms of Use')
@section('meta_description', 'Terms of Use for ShifaCore Hospital website, online appointment booking, and related digital services.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Terms of Use',
    'subtitle' => 'Please read these terms before using ShifaCore Hospital digital services.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Terms of Use'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 legal-content">
                <p class="text-muted">Last updated: 1 November 2026</p>
                <p>These Terms of Use (“Terms”) govern your access to the ShifaCore Hospital website and online services, including appointment booking, guest lookup, emergency requests, and patient account features. By using these services you agree to these Terms.</p>

                <h2>1. About ShifaCore</h2>
                <p>ShifaCore Hospital is located at 45 Shifa Avenue, Gulberg III, Lahore, Pakistan. Online services are provided to support hospital operations and patient convenience. They do not replace in-person clinical assessment or emergency medical care.</p>

                <h2>2. Eligibility</h2>
                <p>You must provide accurate information when registering or booking. Parents or legal guardians must book on behalf of minors. You are responsible for safeguarding your account password and guest access tokens.</p>

                <h2>3. Medical Disclaimer</h2>
                <p>Content on this website is for general information only and is not a substitute for professional medical advice, diagnosis, or treatment. In a medical emergency, call <strong>+92 42 111 911 911</strong> or proceed to the nearest emergency department immediately. Online emergency request forms are supplementary notifications and do not guarantee bed availability or treatment outcome.</p>

                <h2>4. Appointments</h2>
                <ul>
                    <li>Appointment slots are subject to doctor availability, hospital schedule, and operational priorities.</li>
                    <li>Confirmation of an online booking reserves a consultation slot; it does not create a treatment contract beyond the stated visit.</li>
                    <li>Please arrive at least 15 minutes early. Late arrivals may be rescheduled at reception’s discretion.</li>
                    <li>Consultation fees displayed are indicative and may change; final charges are confirmed at the hospital.</li>
                    <li>ShifaCore may cancel or reschedule appointments due to clinician leave, emergencies, or force majeure, and will attempt to notify you using the contact details provided.</li>
                </ul>

                <h2>5. Guest Users</h2>
                <p>Guest bookings are offered for convenience. You must retain your appointment number and guest access token. ShifaCore is not responsible for unauthorised retrieval of booking details if these credentials are shared or lost.</p>

                <h2>6. Emergency Requests & Availability Board</h2>
                <p>Published availability figures are indicative and updated by hospital staff. Capacity can change rapidly. Submitting an emergency request does not constitute acceptance of transfer until confirmed by ShifaCore staff. Always telephone the emergency desk for critical cases.</p>

                <h2>7. Acceptable Use</h2>
                <p>You agree not to:</p>
                <ul>
                    <li>Provide false or misleading patient or clinical information</li>
                    <li>Attempt to access other patients’ records or disrupt hospital systems</li>
                    <li>Use automated tools to scrape or overload booking endpoints</li>
                    <li>Post abusive, defamatory, or unlawful content via contact forms</li>
                </ul>

                <h2>8. Intellectual Property</h2>
                <p>Website design, logos, text, and software interfaces are owned by ShifaCore Hospital or its licensors. You may not copy or redistribute them without written permission, except for personal, non-commercial use of publicly available pages.</p>

                <h2>9. Limitation of Liability</h2>
                <p>To the fullest extent permitted by law, ShifaCore is not liable for indirect, incidental, or consequential damages arising from use of the website, booking unavailability, delayed notifications, or reliance on online availability data. Clinical liability for care delivered on-site is governed by applicable medical practice standards and separate hospital policies.</p>

                <h2>10. Privacy</h2>
                <p>Personal data is handled as described in our <a href="{{ url('/privacy') }}">Privacy Policy</a>.</p>

                <h2>11. Changes to Services & Terms</h2>
                <p>We may modify features or these Terms at any time. Continued use after updates constitutes acceptance. Material changes may be highlighted on the website.</p>

                <h2>12. Governing Law</h2>
                <p>These Terms are governed by the laws of Pakistan. Courts at Lahore shall have exclusive jurisdiction over disputes arising from these Terms, without prejudice to mandatory consumer or patient rights.</p>

                <h2>13. Contact</h2>
                <p>Questions about these Terms: <a href="mailto:info@shifacore.pk">info@shifacore.pk</a> · <a href="tel:+9242111744322">+92 42 111 744 322</a><br>
                45 Shifa Avenue, Gulberg III, Lahore, Pakistan</p>
            </div>
        </div>
    </div>
</section>
@endsection
