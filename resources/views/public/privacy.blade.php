{{--
  Privacy Policy — static legal content
  Expected variables: none
--}}
@extends('layouts.public')

@section('title', 'Privacy Policy')
@section('meta_description', 'Privacy Policy for ShifaCore Hospital Management System and patient-facing digital services.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Privacy Policy',
    'subtitle' => 'How ShifaCore Hospital collects, uses, and protects your personal and health information.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Privacy Policy'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 legal-content">
                <p class="text-muted">Last updated: 1 November 2026</p>
                <p>ShifaCore Hospital (“ShifaCore”, “we”, “us”) operates a hospital management system and public website that allow patients and guests to book appointments, submit emergency requests, and retrieve booking information. This Privacy Policy explains what information we collect and how we handle it in accordance with applicable Pakistani laws and healthcare confidentiality standards.</p>

                <h2>1. Information We Collect</h2>
                <h3>1.1 Identity & contact data</h3>
                <p>When you register, book an appointment, or contact us, we may collect your name, mobile number, email address, date of birth, gender, CNIC (where provided), postal address, and emergency contact details.</p>
                <h3>1.2 Health-related data</h3>
                <p>Reason for visit, clinical notes recorded by our staff, allergies, medical history you choose to share, emergency condition descriptions, and appointment or admission records are treated as confidential health information.</p>
                <h3>1.3 Technical data</h3>
                <p>We may log IP address, browser type, device information, and pages visited on our website to maintain security, diagnose faults, and improve usability. Session cookies are used for authentication and form protection (CSRF).</p>

                <h2>2. How We Use Your Information</h2>
                <ul>
                    <li>To schedule, confirm, and manage OPD appointments and inpatient care</li>
                    <li>To communicate appointment reminders, check-in instructions, and service updates</li>
                    <li>To coordinate emergency pre-arrival and bed allocation</li>
                    <li>To maintain medical records required for clinical continuity and regulatory compliance</li>
                    <li>To respond to enquiries and improve hospital services</li>
                    <li>To detect fraud, abuse, or unauthorised access to patient accounts</li>
                </ul>

                <h2>3. Legal Basis & Consent</h2>
                <p>By creating an account, booking as a guest, or submitting an emergency/contact form, you consent to processing of the information you provide for the purposes stated above. Where treatment is provided, processing of health data is also necessary for the provision of healthcare services.</p>

                <h2>4. Sharing of Information</h2>
                <p>We do not sell personal data. We may share information only with:</p>
                <ul>
                    <li>Authorised ShifaCore clinical and administrative staff involved in your care</li>
                    <li>Diagnostic partners or referring physicians when clinically required and with appropriate safeguards</li>
                    <li>Law enforcement or regulators when legally obliged to disclose</li>
                    <li>IT service providers hosting our systems under confidentiality agreements</li>
                </ul>

                <h2>5. Guest Bookings & Access Tokens</h2>
                <p>Guest appointments may include a unique guest access token. Anyone who possesses your appointment number plus mobile number, or your guest token, may retrieve booking details. Keep these credentials confidential. You may register for a patient account to manage bookings more securely.</p>

                <h2>6. Data Retention</h2>
                <p>Medical records are retained for periods required under Pakistani healthcare regulations and hospital policy. Account and booking logs may be retained for audit and dispute resolution. You may request correction of inaccurate demographic data by contacting reception or emailing info@shifacore.pk.</p>

                <h2>7. Security</h2>
                <p>We apply role-based access control, encrypted transport (HTTPS where configured), audit trails for clinical records, and staff confidentiality obligations. No method of transmission over the Internet is completely secure; please use strong passwords and do not share login credentials.</p>

                <h2>8. Children’s Privacy</h2>
                <p>Appointments for minors should be booked by a parent or legal guardian. We collect only the information necessary to provide paediatric care.</p>

                <h2>9. Your Rights</h2>
                <p>Subject to clinical and legal limitations, you may request access to your personal data, correction of inaccuracies, or information about how your data is used. For medical record copies, follow the hospital’s medical records request process at reception.</p>

                <h2>10. Contact</h2>
                <p>Privacy questions: <a href="mailto:info@shifacore.pk">info@shifacore.pk</a><br>
                Address: 45 Shifa Avenue, Gulberg III, Lahore<br>
                Phone: <a href="tel:+9242111744322">+92 42 111 744 322</a></p>

                <h2>11. Changes</h2>
                <p>We may update this policy from time to time. The “Last updated” date at the top will reflect the latest revision. Continued use of our digital services after changes constitutes acceptance of the updated policy.</p>
            </div>
        </div>
    </div>
</section>
@endsection
