<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Appointment Confirmation — {{ $appointment->appointment_number }}</title>
    <style>
        @page { margin: 28px 32px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 12px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 3px solid #0b5ed7;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #0a3d91;
            margin: 0;
        }
        .subtitle {
            color: #64748b;
            margin: 4px 0 0;
            font-size: 11px;
        }
        .badge {
            display: inline-block;
            background: #e8f1ff;
            color: #0b5ed7;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
            margin-top: 8px;
        }
        h2 {
            font-size: 15px;
            color: #0a3d91;
            margin: 0 0 10px;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.info th, table.info td {
            text-align: left;
            padding: 8px 10px;
            border: 1px solid #dbe3ef;
            vertical-align: top;
        }
        table.info th {
            width: 32%;
            background: #f4f7fb;
            color: #475569;
            font-weight: bold;
        }
        .qr-wrap {
            text-align: center;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 16px;
            margin: 10px 0 16px;
        }
        .qr-wrap img {
            width: 180px;
            height: 180px;
        }
        .qr-caption {
            margin-top: 8px;
            color: #64748b;
            font-size: 11px;
        }
        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #dbe3ef;
            color: #64748b;
            font-size: 10px;
        }
        .note {
            background: #fff8e6;
            border: 1px solid #f5d78e;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">{{ $hospitalName }}</p>
        <p class="subtitle">Appointment Confirmation · Keep this document for reception check-in</p>
        <div class="badge">{{ $appointment->status ?? 'Confirmed' }}</div>
    </div>

    <h2>Booking Details</h2>
    <table class="info">
        <tr>
            <th>Appointment Number</th>
            <td><strong>{{ $appointment->appointment_number }}</strong></td>
        </tr>
        <tr>
            <th>Patient</th>
            <td>
                {{ trim(($appointment->patient->first_name ?? '').' '.($appointment->patient->last_name ?? '')) ?: '—' }}
                @if (!empty($appointment->patient?->phone))
                    · {{ $appointment->patient->phone }}
                @endif
            </td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ \Illuminate\Support\Carbon::parse($appointment->appointment_date)->format('l, d F Y') }}</td>
        </tr>
        <tr>
            <th>Time</th>
            <td>{{ \Illuminate\Support\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td>
        </tr>
        <tr>
            <th>Doctor</th>
            <td>{{ $appointment->doctor->user->name ?? 'Consultant' }}</td>
        </tr>
        <tr>
            <th>Department</th>
            <td>{{ $appointment->department->name ?? '—' }}</td>
        </tr>
        <tr>
            <th>Type</th>
            <td>{{ $appointment->appointment_type ?? 'OPD Consultation' }}</td>
        </tr>
        @if (!empty($appointment->reason))
        <tr>
            <th>Reason</th>
            <td>{{ $appointment->reason }}</td>
        </tr>
        @endif
    </table>

    <h2>Check-in QR Code</h2>
    <div class="qr-wrap">
        <img src="{{ $qrImageUri }}" alt="Appointment QR Code">
        <div class="qr-caption">Present this QR code at reception for check-in</div>
    </div>

    <div class="note">
        Arrive a few minutes early. Bring a valid ID. Guests can retrieve this booking later using the appointment number and registered mobile number
        @if (!empty($appointment->is_guest_booking) && !empty($appointment->guest_access_token))
            or the guest access token issued at booking
        @endif
        .
    </div>

    <div class="footer">
        Generated {{ now()->format('d M Y h:i A') }} · {{ $hospitalName }} · This document is system-generated.
    </div>
</body>
</html>
