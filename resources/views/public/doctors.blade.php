{{--
  Find a Doctor directory
  Expected variables:
    $doctors, $departments, $selectedDepartmentId
--}}
@extends('layouts.public')

@section('title', 'Find a Doctor')
@section('meta_description', 'Find a doctor at ShifaCore Hospital, Lahore. Browse specialist consultants by department and book appointments online.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Find a Doctor',
    'subtitle' => 'Search our consultant directory, review professional profiles, and book OPD appointments online.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Find a Doctor'],
    ],
])

<section class="section find-doctor-page">
    <div class="container">
        <div class="find-doctor-toolbar row align-items-end g-3 mb-4">
            <div class="col-md-5">
                <label for="filter-department" class="form-label">Filter by department</label>
                <select id="filter-department" class="form-select">
                    <option value="">All departments</option>
                    @foreach (($departments ?? []) as $department)
                        <option value="{{ $department->id }}" @selected(($selectedDepartmentId ?? null) == $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="doctor-search" class="form-label">Search by name or specialty</label>
                <input type="search" id="doctor-search" class="form-control" placeholder="e.g. Cardiologist, Dr. Sadia">
            </div>
            <div class="col-md-3 text-md-end">
                <a href="{{ url('/appointments/book') }}" class="btn btn-medical w-100 w-md-auto">
                    <i class="fa-solid fa-calendar-check me-1"></i> Book Appointment
                </a>
            </div>
        </div>

        <div class="row g-4" id="doctors-grid">
            @forelse (($doctors ?? []) as $doctor)
                <div class="col-sm-6 col-lg-3 doctor-grid-item"
                     data-department-id="{{ $doctor->department_id }}"
                     data-search="{{ strtolower(($doctor->user->name ?? '').' '.($doctor->specialization ?? '').' '.($doctor->department->name ?? '')) }}">
                    @include('partials.public.doctor-card', ['doctor' => $doctor])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        <i class="fa-solid fa-circle-info me-2"></i>No doctors are listed yet. Please check back shortly or contact reception at +92 42 111 744 322.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
