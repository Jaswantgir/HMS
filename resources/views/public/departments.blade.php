{{--
  Departments listing
  Expected variables:
    $departments — Collection of Department (name, code, description, icon, image, is_active)
--}}
@extends('layouts.public')

@section('title', 'Departments')
@section('meta_description', 'Explore clinical departments at ShifaCore Hospital, Lahore — Cardiology, Orthopedics, Medicine, Gynecology, and more.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Medical Departments',
    'subtitle' => 'Integrated specialty units delivering outpatient, inpatient, and emergency pathways.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Departments'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse (($departments ?? []) as $department)
                <div class="col-md-6" id="dept-{{ $department->id }}">
                    <div class="sc-card dept-card">
                        <div class="card-body d-flex gap-3">
                            <div class="card-icon flex-shrink-0 mb-0">
                                <i class="fa-solid {{ $department->icon ?? 'fa-hospital' }}"></i>
                            </div>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h3 class="h5 mb-0">{{ $department->name }}</h3>
                                    @if (!empty($department->code))
                                        <span class="badge bg-sc-light text-medical">{{ $department->code }}</span>
                                    @endif
                                </div>
                                <p class="text-muted mb-3">{{ $department->description ?? 'Specialist clinical services with consultant-led clinics and coordinated inpatient care.' }}</p>
                                <a href="{{ url('/doctors') }}?department={{ $department->id }}" class="btn btn-sm btn-outline-medical me-2">View Doctors</a>
                                <a href="{{ url('/appointments/book') }}?department_id={{ $department->id }}" class="btn btn-sm btn-medical">Book OPD</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                @foreach ([
                    ['Cardiology', 'CARD', 'fa-heart-pulse', 'Comprehensive cardiac evaluation, ECG, echocardiography, and management of hypertension, heart failure, and ischemic disease.'],
                    ['Orthopedics', 'ORTH', 'fa-bone', 'Fracture care, joint replacement pathways, sports injuries, and physiotherapy-linked rehabilitation.'],
                    ['General Medicine', 'GENM', 'fa-user-doctor', 'Internal medicine for diabetes, infections, respiratory illness, and multi-system chronic disease.'],
                    ['Gynecology & Obs', 'GYNE', 'fa-person-pregnant', 'Antenatal clinics, high-risk pregnancy monitoring, gynaecological surgery, and postnatal support.'],
                    ['Pediatrics', 'PEDS', 'fa-child', 'Child health clinics, vaccination guidance, and management of common paediatric illnesses.'],
                    ['Emergency Medicine', 'EMER', 'fa-truck-medical', '24/7 triage, trauma response, and acute medical stabilisation before specialty admission.'],
                ] as $d)
                    <div class="col-md-6">
                        <div class="sc-card dept-card">
                            <div class="card-body d-flex gap-3">
                                <div class="card-icon flex-shrink-0 mb-0"><i class="fa-solid {{ $d[2] }}"></i></div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h3 class="h5 mb-0">{{ $d[0] }}</h3>
                                        <span class="badge bg-sc-light text-medical">{{ $d[1] }}</span>
                                    </div>
                                    <p class="text-muted mb-0">{{ $d[3] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>
@endsection
