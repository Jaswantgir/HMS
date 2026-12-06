@extends('layouts.public')

@section('title', 'Blood Bank')
@section('meta_description', 'Live blood group availability, request blood units, and register as a donor at ShifaCore Blood Bank.')

@php
    $details = $service->details ?? [];
    $overview = $details['overview'] ?? $service->description;
    $contact = $details['contact'] ?? [];
    $phone = $contact['phone'] ?? '+92 42 111 744 322';
    $groups = \App\Models\BloodStock::GROUPS;
@endphp

@section('content')
@include('partials.public.page-header', [
    'title' => $service->name,
    'subtitle' => 'Live inventory, transfusion requests, and donor registration.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => 'Blood Bank'],
    ],
])

<section class="section section-compact service-detail-page bb-page">
    <div class="container">
        <div class="bb-hero mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-7">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="svc-panel-icon bb-hero__icon" aria-hidden="true">
                            <i class="fa-solid fa-droplet"></i>
                        </div>
                        <div>
                            <p class="bb-hero__text mb-2">{{ $overview }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="#request-blood" class="btn btn-medical btn-sm">
                                    <i class="fa-solid fa-hand-holding-droplet me-1"></i>Request Blood
                                </a>
                                <a href="#donate-blood" class="btn btn-outline-medical btn-sm">
                                    <i class="fa-solid fa-heart me-1"></i>Donate Blood
                                </a>
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-phone me-1"></i>{{ $phone }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bb-hero__media">
                        <img src="{{ asset('images/blood-bank/hero.jpg') }}" alt="ShifaCore Blood Bank inventory" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="bb-kpi">
                    <span class="bb-kpi__label">Total Blood Groups</span>
                    <strong class="bb-kpi__value">{{ $summary['total_groups'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="bb-kpi bb-kpi--ok">
                    <span class="bb-kpi__label">Available Blood Units</span>
                    <strong class="bb-kpi__value">{{ $summary['available_units'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="bb-kpi bb-kpi--warn">
                    <span class="bb-kpi__label">Out of Stock Groups</span>
                    <strong class="bb-kpi__value">{{ $summary['unavailable_groups'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="bb-kpi bb-kpi--donor">
                    <span class="bb-kpi__label">Total Donations</span>
                    <strong class="bb-kpi__value">{{ $summary['total_donations'] }}</strong>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <h2 class="svc-panel-title mb-1">Blood Group Availability</h2>
                <p class="small text-muted mb-0">Live units from hospital blood bank inventory</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="#request-blood" class="btn btn-medical btn-sm">Request Blood</a>
                <a href="#donate-blood" class="btn btn-outline-medical btn-sm">Donate Blood</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @forelse (($stocks ?? []) as $stock)
                @php $status = $stock->availabilityStatus(); @endphp
                <div class="col-sm-6 col-lg-3">
                    <article class="bb-group-card status-{{ $status }} h-100">
                        <div class="bb-group-card__top">
                            <div class="bb-group-card__badge" aria-hidden="true">
                                <i class="fa-solid fa-droplet"></i>
                                <span>{{ $stock->blood_group }}</span>
                            </div>
                            <span class="badge badge-bb-{{ $status }}">{{ $stock->availabilityLabel() }}</span>
                        </div>
                        <div class="bb-group-card__units">
                            <strong>{{ $stock->units_available }}</strong>
                            <span>units available</span>
                        </div>
                        <div class="bb-group-card__meta">
                            Updated {{ $stock->last_updated_at?->diffForHumans() ?? 'recently' }}
                        </div>
                        <a href="#request-blood"
                           class="btn btn-sm {{ $status === 'out_of_stock' ? 'btn-outline-secondary' : 'btn-medical' }} w-100 bb-request-group"
                           data-blood-group="{{ $stock->blood_group }}"
                           @if($status === 'out_of_stock') title="Still request — supply may be arranged" @endif>
                            <i class="fa-solid fa-hand-holding-droplet me-1"></i>Request Blood
                        </a>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Blood inventory will appear once the blood bank publishes stock records.</div>
                </div>
            @endforelse
        </div>

        {{-- Request form --}}
        <div class="svc-panel bb-form-panel mb-4" id="request-blood">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h3 class="svc-panel-title">Request Blood</h3>
                    <p class="small text-muted mb-3">Submit a transfusion request. Stock is only deducted after blood bank staff fulfill an approved request.</p>
                    <ul class="bb-notes list-unstyled small mb-0">
                        <li><i class="fa-solid fa-circle-check"></i> Unique Blood Request ID generated instantly</li>
                        <li><i class="fa-solid fa-circle-check"></i> Status tracked: Pending → Approved / Rejected → Fulfilled</li>
                        <li><i class="fa-solid fa-circle-check"></i> For critical bleed call {{ $phone }}</li>
                    </ul>
                </div>
                <div class="col-lg-8">
                    @if ($errors->any() && old('_form') === 'request')
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('services.blood-bank.request') }}" class="bb-form">
                        @csrf
                        <input type="hidden" name="_form" value="request">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="req_patient_name">Patient full name *</label>
                                <input id="req_patient_name" name="patient_name" class="form-control" required value="{{ old('_form')==='request' ? old('patient_name') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="req_patient_age">Age *</label>
                                <input id="req_patient_age" type="number" name="patient_age" class="form-control" min="0" max="120" required value="{{ old('_form')==='request' ? old('patient_age') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="req_gender">Gender *</label>
                                <select id="req_gender" name="gender" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach (['Male','Female','Other'] as $g)
                                        <option value="{{ $g }}" @selected(old('_form')==='request' && old('gender')===$g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="req_blood_group">Required blood group *</label>
                                <select id="req_blood_group" name="blood_group" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach ($groups as $group)
                                        <option value="{{ $group }}" @selected(old('_form')==='request' && old('blood_group')===$group)>{{ $group }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="req_units">Units required *</label>
                                <input id="req_units" type="number" name="units_required" class="form-control" min="1" max="20" required value="{{ old('_form')==='request' ? old('units_required', 1) : 1 }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="req_urgency">Request type *</label>
                                <select id="req_urgency" name="urgency" class="form-select" required>
                                    <option value="normal" @selected((old('_form')!=='request' ? 'normal' : old('urgency','normal'))==='normal')>Normal</option>
                                    <option value="emergency" @selected(old('_form')==='request' && old('urgency')==='emergency')>Emergency</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="req_ward">Hospital / ward name *</label>
                                <input id="req_ward" name="hospital_ward" class="form-control" required value="{{ old('_form')==='request' ? old('hospital_ward') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="req_doctor">Doctor name *</label>
                                <input id="req_doctor" name="doctor_name" class="form-control" required value="{{ old('_form')==='request' ? old('doctor_name') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="req_patient_contact">Patient contact number *</label>
                                <input id="req_patient_contact" name="patient_contact" class="form-control" required value="{{ old('_form')==='request' ? old('patient_contact') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="req_date">Required date *</label>
                                <input id="req_date" type="date" name="required_date" class="form-control" required value="{{ old('_form')==='request' ? old('required_date') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="req_attendant">Attendant name *</label>
                                <input id="req_attendant" name="attendant_name" class="form-control" required value="{{ old('_form')==='request' ? old('attendant_name') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="req_attendant_contact">Attendant contact number *</label>
                                <input id="req_attendant_contact" name="attendant_contact" class="form-control" required value="{{ old('_form')==='request' ? old('attendant_contact') : '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="req_info">Additional information</label>
                                <textarea id="req_info" name="additional_information" class="form-control" rows="3">{{ old('_form')==='request' ? old('additional_information') : '' }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-medical"><i class="fa-solid fa-paper-plane me-1"></i>Submit Blood Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Donate form --}}
        <div class="svc-panel bb-form-panel" id="donate-blood">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="bb-donate-visual mb-3">
                        <img src="{{ asset('images/blood-bank/donation.jpg') }}" alt="Blood donation at ShifaCore" loading="lazy">
                    </div>
                    <h3 class="svc-panel-title">Donate Blood</h3>
                    <p class="small text-muted mb-3">Register as a donor. Units are added to stock only after blood bank staff verify and complete the donation.</p>
                    <ul class="bb-notes list-unstyled small mb-0">
                        <li><i class="fa-solid fa-circle-check"></i> Unique Donation Registration ID</li>
                        <li><i class="fa-solid fa-circle-check"></i> Age eligibility typically 18–65</li>
                        <li><i class="fa-solid fa-circle-check"></i> Desk: {{ $contact['desk'] ?? 'First Floor — Blood Bank' }}</li>
                    </ul>
                </div>
                <div class="col-lg-8">
                    @if ($errors->any() && old('_form') === 'donate')
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('services.blood-bank.donate') }}" class="bb-form">
                        @csrf
                        <input type="hidden" name="_form" value="donate">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="don_name">Donor full name *</label>
                                <input id="don_name" name="donor_name" class="form-control" required value="{{ old('_form')==='donate' ? old('donor_name') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="don_age">Age *</label>
                                <input id="don_age" type="number" name="age" class="form-control" min="18" max="65" required value="{{ old('_form')==='donate' ? old('age') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="don_gender">Gender *</label>
                                <select id="don_gender" name="gender" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach (['Male','Female','Other'] as $g)
                                        <option value="{{ $g }}" @selected(old('_form')==='donate' && old('gender')===$g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="don_group">Blood group *</label>
                                <select id="don_group" name="blood_group" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach ($groups as $group)
                                        <option value="{{ $group }}" @selected(old('_form')==='donate' && old('blood_group')===$group)>{{ $group }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="don_contact">Contact number *</label>
                                <input id="don_contact" name="contact_number" class="form-control" required value="{{ old('_form')==='donate' ? old('contact_number') : '' }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="don_prev">Previous donation *</label>
                                <select id="don_prev" name="previous_donation" class="form-select" required>
                                    <option value="0" @selected((old('_form')!=='donate' ? '0' : old('previous_donation','0'))==='0')>No</option>
                                    <option value="1" @selected(old('_form')==='donate' && old('previous_donation')==='1')>Yes</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="don_address">Address *</label>
                                <input id="don_address" name="address" class="form-control" required value="{{ old('_form')==='donate' ? old('address') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="don_last">Last donation date</label>
                                <input id="don_last" type="date" name="last_donation_date" class="form-control" value="{{ old('_form')==='donate' ? old('last_donation_date') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="don_pref">Preferred donation date *</label>
                                <input id="don_pref" type="date" name="preferred_donation_date" class="form-control" required value="{{ old('_form')==='donate' ? old('preferred_donation_date') : '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="don_info">Additional information</label>
                                <textarea id="don_info" name="additional_information" class="form-control" rows="3">{{ old('_form')==='donate' ? old('additional_information') : '' }}</textarea>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-medical"><i class="fa-solid fa-heart me-1"></i>Register to Donate</button>
                                <a href="{{ url('/services') }}" class="btn btn-outline-medical">Back to Services</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var groupSelect = document.getElementById('req_blood_group');
    document.querySelectorAll('.bb-request-group').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (groupSelect) {
                groupSelect.value = btn.getAttribute('data-blood-group') || '';
            }
        });
    });
});
</script>
@endpush
