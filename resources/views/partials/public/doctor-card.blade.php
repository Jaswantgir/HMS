{{-- Premium Find-a-Doctor card --}}
@php
    $name = $doctor->user->name ?? 'Consultant';
    $profileUrl = url('/doctors/' . ($doctor->slug ?? $doctor->id));
    $bookUrl = url('/appointments/book') . '?doctor_id=' . $doctor->id . '&department_id=' . $doctor->department_id;
    $isAvailable = $doctor->is_available ?? true;
@endphp
<article class="find-doctor-card h-100">
    <a href="{{ $profileUrl }}" class="find-doctor-card__media" aria-label="View profile of {{ $name }}">
        @if (!empty($doctor->photo))
            <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $name }}" loading="lazy">
        @else
            <div class="find-doctor-card__placeholder"><i class="fa-solid fa-user-doctor"></i></div>
        @endif
        <span class="find-doctor-card__status {{ $isAvailable ? 'is-available' : 'is-unavailable' }}">
            {{ $isAvailable ? 'Available' : 'Unavailable' }}
        </span>
    </a>
    <div class="find-doctor-card__body">
        <div class="find-doctor-card__specialty">{{ $doctor->specialization }}</div>
        <h3 class="find-doctor-card__name">
            <a href="{{ $profileUrl }}">{{ $name }}</a>
        </h3>
        <p class="find-doctor-card__meta">
            <span>{{ $doctor->department->name ?? 'General' }}</span>
            @if (!empty($doctor->experience_years))
                <span class="dot">·</span>
                <span>{{ $doctor->experience_years }}+ years</span>
            @endif
        </p>
        <div class="find-doctor-card__actions">
            <a href="{{ $profileUrl }}" class="btn btn-find-profile">View Profile</a>
            <a href="{{ $bookUrl }}" class="btn btn-find-book">Book Appointment</a>
        </div>
    </div>
</article>
