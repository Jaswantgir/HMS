{{--
  Individual doctor profile (medical directory layout)
--}}
@extends('layouts.public')

@section('title', ($doctor->user->name ?? 'Doctor') . ' — Profile')
@section('meta_description', ($doctor->user->name ?? 'Consultant') . ' — ' . ($doctor->specialization ?? 'Specialist') . ' at ShifaCore Hospital, Lahore.')

@section('content')
@include('partials.public.page-header', [
    'title' => $doctor->user->name ?? 'Doctor Profile',
    'subtitle' => $doctor->specialization ?? '',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Find a Doctor', 'url' => url('/find-a-doctor')],
        ['label' => $doctor->user->name ?? 'Profile'],
    ],
])

@php
    $name = $doctor->user->name ?? 'Consultant';
    $days = $doctor->availability_days ?? [];
    $educations = $doctor->educations ?? [];
    $certifications = $doctor->certifications ?? [];
    $experiences = $doctor->work_experiences ?? [];
    $languages = $doctor->languages ?? ['Urdu', 'English'];
    $scheduleGroups = ($doctor->schedules ?? collect())
        ->groupBy('day_of_week')
        ->map(function ($rows) {
            return $rows->sortBy('start_time')->map(function ($row) {
                return substr((string) $row->start_time, 0, 5).' – '.substr((string) $row->end_time, 0, 5);
            })->implode(', ');
        });
    $bookUrl = url('/appointments/book').'?doctor_id='.$doctor->id.'&department_id='.$doctor->department_id;
@endphp

<section class="section doctor-profile-page">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="doctor-profile-sidebar">
                    <div class="doctor-profile-photo-wrap">
                        @if (!empty($doctor->photo))
                            <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $name }}" class="doctor-profile-photo">
                        @else
                            <div class="doctor-profile-photo placeholder"><i class="fa-solid fa-user-doctor"></i></div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="find-doctor-card__specialty mb-1">{{ $doctor->specialization }}</div>
                        <h1 class="h3 doctor-profile-name mb-2">{{ $name }}</h1>
                        @if ($doctor->is_available ?? true)
                            <span class="badge bg-success mb-3">Available for appointments</span>
                        @else
                            <span class="badge bg-secondary mb-3">Currently unavailable</span>
                        @endif

                        <ul class="doctor-profile-quicklist list-unstyled mb-4">
                            <li><i class="fa-solid fa-hospital"></i><span>{{ $doctor->department->name ?? '—' }}</span></li>
                            <li><i class="fa-solid fa-briefcase"></i><span>{{ !empty($doctor->experience_years) ? $doctor->experience_years.'+ years experience' : 'Experience on request' }}</span></li>
                            <li><i class="fa-solid fa-clock"></i><span>{{ $doctor->consultation_time_slot ?? '15 mins' }} slots · {{ $doctor->shiftSummary() }}</span></li>
                            <li><i class="fa-solid fa-language"></i><span>{{ implode(', ', $languages) }}</span></li>
                        </ul>

                        <a href="{{ $bookUrl }}" class="btn btn-find-book w-100 mb-2">
                            <i class="fa-solid fa-calendar-check me-1"></i> Book Appointment
                        </a>
                        <a href="{{ url('/find-a-doctor') }}" class="btn btn-find-profile w-100">Back to Find a Doctor</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="doctor-profile-panel mb-4">
                    <h2 class="doctor-profile-heading">Personal Information</h2>
                    <p class="mb-0">{{ $doctor->biography ?? 'This consultant provides specialist clinical care at ShifaCore Hospital. Please book an appointment for a detailed consultation.' }}</p>
                </div>

                <div class="doctor-profile-panel mb-4">
                    <h2 class="doctor-profile-heading">Education & Qualifications</h2>
                    @if (count($educations))
                        <div class="table-responsive">
                            <table class="table doctor-profile-table mb-3">
                                <thead>
                                    <tr>
                                        <th>Degree</th>
                                        <th>Institution</th>
                                        <th>Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($educations as $edu)
                                        <tr>
                                            <td>{{ $edu['degree'] ?? '—' }}</td>
                                            <td>{{ $edu['institution'] ?? '—' }}</td>
                                            <td>{{ $edu['year'] ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="mb-3"><strong>{{ $doctor->qualification }}</strong></p>
                    @endif

                    @if (count($certifications))
                        <h3 class="h6 text-medical mb-2">Additional Certifications</h3>
                        <ul class="mb-0">
                            @foreach ($certifications as $cert)
                                <li>{{ $cert }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="doctor-profile-panel mb-4">
                    <h2 class="doctor-profile-heading">Professional Experience</h2>
                    @if (count($experiences))
                        <div class="experience-timeline">
                            @foreach ($experiences as $exp)
                                <div class="experience-item">
                                    <div class="experience-item__role">{{ $exp['position'] ?? 'Consultant' }}</div>
                                    <div class="experience-item__hospital">{{ $exp['hospital'] ?? 'Hospital' }}</div>
                                    <div class="experience-item__period">{{ ($exp['from'] ?? '') . ' – ' . ($exp['to'] ?? '') }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mb-0">Professional experience details are available on request at reception.</p>
                    @endif
                </div>

                <div class="doctor-profile-panel mb-4">
                    <h2 class="doctor-profile-heading">Doctor Availability</h2>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="doctor-profile-stat">
                                <div class="small text-muted">Available Days</div>
                                <strong>{{ is_array($days) && count($days) ? implode(', ', $days) : 'As per schedule' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="doctor-profile-stat">
                                <div class="small text-muted">Shift Pattern</div>
                                <strong>{{ $doctor->shiftSummary() }}</strong>
                            </div>
                        </div>
                    </div>

                    @if ($scheduleGroups->isNotEmpty())
                        <h3 class="h6 text-medical mb-2">Weekly Schedule</h3>
                        <div class="row g-2">
                            @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $dayName)
                                @if ($scheduleGroups->has($dayName))
                                    <div class="col-md-6">
                                        <div class="schedule-chip">
                                            <strong>{{ $dayName }}</strong>
                                            <span>{{ $scheduleGroups[$dayName] }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <p class="small text-muted mt-3 mb-0">Appointment slots are generated from this weekly schedule. Already booked times are automatically hidden.</p>
                    @endif
                </div>

                <div class="doctor-profile-panel">
                    <h2 class="doctor-profile-heading">Additional Information</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="doctor-profile-stat">
                                <div class="small text-muted">Languages</div>
                                <strong>{{ implode(', ', $languages) }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="doctor-profile-stat">
                                <div class="small text-muted">Slot Duration</div>
                                <strong>{{ $doctor->consultation_time_slot ?? '15 mins' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-light border mt-3 mb-0">
                        <i class="fa-solid fa-circle-info me-2 text-medical"></i>
                        Please arrive 15 minutes before your slot for registration. Bring a valid CNIC and any previous reports relevant to your visit.
                    </div>
                    <div class="mt-3">
                        <a href="{{ $bookUrl }}" class="btn btn-find-book">Book Appointment with {{ $name }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
