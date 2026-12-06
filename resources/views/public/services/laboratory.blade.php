@extends('layouts.public')

@section('title', 'Diagnostic Laboratory')
@section('meta_description', 'ShifaCore Diagnostic Laboratory — blood tests, prices, timings, and online booking.')

@php
    $details = $service->details ?? [];
    $overview = $details['overview'] ?? $service->description;
    $timings = $details['timings'] ?? 'Lab hours available on request';
    $facilities = array_slice($details['facilities'] ?? [], 0, 5);
    $staff = array_slice($details['staff'] ?? [], 0, 4);
    $contact = $details['contact'] ?? [];
    $tests = $tests ?? ($details['tests'] ?? []);
@endphp

@section('content')
@include('partials.public.page-header', [
    'title' => $service->name,
    'subtitle' => 'Same-day reporting for key outpatient and inpatient pathways.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => 'Laboratory'],
    ],
])

<section class="section section-compact service-detail-page">
    <div class="container">
        <div class="svc-panel mb-3">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <p class="small mb-2">{{ \Illuminate\Support\Str::limit($overview, 220) }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#lab-tests" class="btn btn-medical btn-sm">Tests & Prices</a>
                        <a href="#lab-booking" class="btn btn-outline-medical btn-sm">Book a Test</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="small">
                        <div class="mb-1"><strong>Timings:</strong> {{ \Illuminate\Support\Str::limit($timings, 90) }}</div>
                        <div><strong>Desk:</strong> {{ $contact['desk'] ?? 'Diagnostics Wing' }} · {{ $contact['phone'] ?? '+92 42 111 744 322' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <div class="svc-panel h-100" id="lab-tests">
                    <h2 class="svc-panel-title">Available Tests</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle lab-tests-table mb-0">
                            <thead>
                                <tr>
                                    <th>Test</th>
                                    <th>Category</th>
                                    <th class="text-end">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tests as $test)
                                    <tr>
                                        <td>
                                            <strong class="small">{{ $test['name'] ?? 'Test' }}</strong>
                                            <div class="text-muted" style="font-size:0.75rem;">{{ \Illuminate\Support\Str::limit($test['description'] ?? '', 70) }}</div>
                                        </td>
                                        <td class="small">{{ $test['category'] ?? '—' }}</td>
                                        <td class="text-end small fw-semibold">PKR {{ number_format((float) ($test['price'] ?? 0), 0) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-muted">No tests published yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="svc-panel mb-3">
                    <h3 class="svc-panel-title">Facilities</h3>
                    <ul class="svc-list mb-0">
                        @foreach ($facilities as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                @if (count($staff))
                    <div class="svc-panel">
                        <h3 class="svc-panel-title">Lab Team</h3>
                        <ul class="svc-list mb-0">
                            @foreach ($staff as $member)
                                <li><strong>{{ $member['name'] ?? 'Staff' }}</strong> — {{ $member['role'] ?? '' }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <div class="svc-panel" id="lab-booking">
            <h3 class="svc-panel-title">Book a Laboratory Test</h3>
            <form method="POST" action="{{ url('/services/'.$service->slug.'/request') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="patient_name" class="form-control form-control-sm" placeholder="Patient name *" required value="{{ old('patient_name') }}">
                    </div>
                    <div class="col-md-4">
                        <input type="tel" name="phone" class="form-control form-control-sm" placeholder="Phone *" required value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-4">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Email" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-6">
                        <select name="test_name" class="form-select form-select-sm" required>
                            <option value="">Select test *</option>
                            @foreach ($tests as $test)
                                <option value="{{ $test['name'] ?? '' }}" @selected(old('test_name') === ($test['name'] ?? ''))>
                                    {{ $test['name'] ?? 'Test' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="preferred_date" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="preferred_time" class="form-control form-control-sm" placeholder="Preferred time" value="{{ old('preferred_time') }}">
                    </div>
                    <div class="col-12">
                        <textarea name="message" class="form-control form-control-sm" rows="2" placeholder="Notes (optional)">{{ old('message') }}</textarea>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-medical btn-sm">Submit Booking</button>
                        <a href="{{ url('/services') }}" class="btn btn-outline-medical btn-sm">Back to Services</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
