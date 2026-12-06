# ShifaCore HMS — Smart Hospital Management System (Version 1)

Professional single-hospital management platform with a public healthcare website, online appointment booking, QR-based check-in/check-out, ward/bed management, emergency requests, ambulance pre-arrival alerts, and a staff admin portal.

## Stack

- **PHP:** 8.2+
- **Backend:** Laravel 12
- **Frontend:** Blade + Bootstrap 5.3 + Font Awesome + JavaScript/AJAX
- **Database:** MySQL / MariaDB (`shifacore_hms`)
- **QR:** `simplesoftwareio/simple-qrcode` (Bacon QR Code)

## Quick Start

1. Start MySQL (e.g. XAMPP) and create database `shifacore_hms`.
2. Copy env and configure DB (if needed):

```bash
copy .env.example .env
```

Set in `.env`:

```
APP_NAME="ShifaCore HMS"
APP_URL=http://127.0.0.1:8001
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shifacore_hms
DB_USERNAME=root
DB_PASSWORD=
```

3. Install, migrate, and serve:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8001
```

Open: [http://127.0.0.1:8001](http://127.0.0.1:8001)

> Port **8000** may already be used by another local project — use **8001** for HMS.

## Authentication

- Shared login for patients and staff: `/login`
- Patient registration: `/register`
- Forgot / reset password: `/password/forgot`
- Role-based redirects after login (patients → `/patient/dashboard`, staff → `/admin`)
- Guest appointment booking remains available without login

## Demo Logins (password: `password`)

| Role | Email |
|------|-------|
| Super Admin | `admin@shifacore.pk` |
| Hospital Admin | `hadmin@shifacore.pk` |
| Receptionist | `reception@shifacore.pk` |
| Doctor | `sadia@shifacore.pk` / `kamran@shifacore.pk` |
| Emergency Staff | `ed@shifacore.pk` |
| Ward Manager | `ward@shifacore.pk` |
| Ambulance Operator | `ambulance@shifacore.pk` |
| Patient | `patient@shifacore.pk` |

> A `nurse@shifacore.pk` user is seeded for inpatient sample data, but V1 has no nurse staff portal (nurse is not an admin role).

## Version 1 Scope

### Completed

- Public website (Home, About, Doctors, Doctor Profile, Departments, Services, Appointment Booking, Emergency Availability, Emergency Request, Login/Register, Contact, Privacy, Terms)
- Guest + registered patient appointment booking with unique appointment numbers and secure QR tokens
- Guest booking lookup (appointment number + mobile, or guest access token)
- Public AJAX APIs for available slots and doctors by department
- Patient portal (dashboard, profile, appointments, QR pass, medical reports/prescriptions/history)
- QR check-in / check-out with visit logs and duplicate-scan prevention
- Doctor duty roster + leave management driving available slots
- Ward & bed management with statuses (Available / Occupied / Reserved / Maintenance)
- Public emergency availability board (staff-maintained / bed-synced)
- Emergency request workflow (public submit + staff triage)
- Ambulance pre-arrival alerts and readiness confirmation
- Medical reports CRUD and prescriptions listing (admin)
- Website CMS (services, testimonials, site settings, contact messages)
- Admin dashboard with statistics, CRUD modules, notifications, reports, users & roles, system settings
- Role-based access control for staff roles listed above
- Activity logs, notification log, system settings

### Out of scope (future)

- Pharmacy, Laboratory, Billing, Payroll
- Nurse / full inpatient clinical EMR expansion
- Multi-hospital tenancy (architecture kept extensible)

## Key Paths

| Area | Path |
|------|------|
| Public site | `/` |
| Book appointment | `/appointments/book` |
| Find guest booking | `/appointments/lookup` |
| Emergency availability | `/emergency/availability` |
| Emergency request | `/emergency/request` |
| Login / Register | `/login` · `/register` |
| Patient portal | `/patient/dashboard` |
| Admin dashboard | `/admin` |
| QR scanner | `/admin/qr` |
| Website CMS | `/admin/website/services` |
| Availability board (admin) | `/admin/availability` |

## Database

- Core schema: `database/migrations/2026_11_21_131606_create_hms_core_tables.php`
- V1 extensions: `database/migrations/2026_11_24_120000_extend_hms_v1_tables.php`
- Seed data: `database/seeders/ShifaCoreSeeder.php` (via `DatabaseSeeder`)

## Core Services

| Service | Responsibility |
|---------|----------------|
| `SlotService` | Duty/leave-aware appointment slots |
| `AppointmentService` | Booking + double-book prevention |
| `QrCheckInService` | QR check-in / check-out |
| `BedAvailabilityService` | Bed status ↔ public availability sync |
| `ActivityLogger` | Audit trail for key actions |
| `NumberGenerator` | Appointment / case number generation |

## Documentation

- Technical audit: `docs/TECHNICAL_AUDIT_REPORT.md`
- Auth/admin completion: `docs/DEVELOPMENT_COMPLETION_REPORT.md`
- Role permissions matrix: `config/hms_permissions.php`

## Testing Notes

```bash
php tests/manual_workflow_test.php
php tests/auth_admin_audit_test.php
php tests/http_auth_role_test.php http://127.0.0.1:8001
```

Verified:

- Slot calculation from duty schedules
- Appointment booking + double-book prevention
- QR check-in / check-out + duplicate check-in prevention
- Public pages HTTP 200
- Admin and patient portal HTTP 200 after login
- Public slots AJAX API
