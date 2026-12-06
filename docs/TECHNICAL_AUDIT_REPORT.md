# ShifaCore HMS — Technical Audit Report

**Date:** 25 Nov 2026  
**Scope:** Full codebase inspection (Laravel 12 + Blade + MySQL). Status classifications are based on controller/service logic, middleware enforcement, and automated tests — not route or view existence alone.

---

## 1. Module Status Summary

| Module | Status | Notes |
|--------|--------|-------|
| Public website | Fully Functional | Home, About, Doctors, Departments, Services, Contact, Privacy, Terms |
| Appointment booking (guest + registered) | Fully Functional | SlotService + AppointmentService; double-book locked |
| Guest booking lookup | Fully Functional | Number+mobile / guest token |
| Patient registration & login | Fully Functional | Creates User + Patient; role redirect |
| Patient portal | Fully Functional | Dashboard, profile, appointments, QR pass, records |
| Staff login / logout / session | Fully Functional | Shared login; session regenerate/invalidate |
| Forgot / Reset password | Fully Functional | Implemented in this completion pass |
| Admin dashboard stats | Fully Functional | All 9 required KPI cards + activity + today’s list |
| Patient management | Fully Functional | Index/show/create/edit with validation |
| Appointment management (admin) | Fully Functional | Status/cancel + listing |
| QR check-in / check-out | Fully Functional | Token validation, date gate, duplicate prevention |
| Doctor management | Fully Functional | CRUD (no destroy), availability toggle |
| Department management | Fully Functional | CRUD |
| Doctor duty roster + leaves | Fully Functional | Drives slot availability |
| Ward management | Fully Functional | CRUD |
| Bed management | Fully Functional | CRUD + status update + availability sync service |
| Emergency requests | Fully Functional | Public submit + staff triage |
| Ambulance pre-arrival | Fully Functional | Create/status/ready confirmation |
| Medical reports | Fully Functional | Admin CRUD; patient read |
| Prescriptions | Partially Functional | Admin index/show only (no create UI in V1) |
| Website CMS | Fully Functional | Services, testimonials, settings, contact messages |
| Notifications | Partially Functional | Global log list; not per-user scoped |
| Reports | Fully Functional | Appointment volume + bed occupancy |
| Users & roles | Fully Functional | Admin CRUD; role enum |
| System settings | Fully Functional | Key/value settings |
| Module RBAC (middleware) | Fully Functional | `permission:` middleware + role matrix (this pass) |
| Laravel Policies | Not Implemented | Enforced via middleware/config instead |
| Pharmacy / Lab / Billing / Payroll | Not Implemented | Explicitly out of V1 scope |
| Nurse portal | Not Implemented | Seeded nurse user only; not a staff portal role |

---

## 2. Partially Implemented

1. **Prescriptions** — view/list only; doctors cannot author new prescriptions in UI.
2. **Notifications** — stored in `notifications_log`; mark-read affects global rows (not user-targeted).
3. **Inpatient clinical models** (nursing notes, MAR, admissions, vitals, OPD visits) — tables/models exist from core migration; **no admin UI** in V1.
4. **Forgot password email delivery** — works with Laravel Password broker; local `MAIL_MAILER=log` writes to log (not SMTP).

---

## 3. Missing / Out of Scope

- Pharmacy, Laboratory, Billing, Payroll
- Full EMR / nurse workflows
- Multi-hospital tenancy
- Dedicated staff-only login URL (shared `/login` by design)
- Fine-grained Laravel Policy classes (replaced by `config/hms_permissions.php` + middleware)

---

## 4. Database

### Migrations

| File | Purpose |
|------|---------|
| `0001_01_01_000000_create_users_table.php` | Users, password_reset_tokens, sessions |
| `0001_01_01_000001_create_cache_table.php` | Cache |
| `0001_01_01_000002_create_jobs_table.php` | Jobs/queues |
| `2026_11_21_131606_create_hms_core_tables.php` | Core HMS clinical/ops schema |
| `2026_11_24_120000_extend_hms_v1_tables.php` | V1 extensions (QR, emergency, CMS, logs, etc.) |

### Notable tables with UI

patients, doctors, departments, appointments, doctor_schedules, doctor_leaves, wards, beds, emergency_requests, ambulance_prearrivals, medical_reports, prescriptions (+ items), hospital_services, testimonials, contact_messages, hospital_availability, system_settings, notifications_log, activity_logs, visit_logs

### Tables without V1 admin UI

admissions, opd_visits, emergency_cases, vital_signs, nursing_notes, medication_administration_records (and related inpatient artifacts)

### Seeder

`Database\Seeders\ShifaCoreSeeder` via `DatabaseSeeder` — demo users, departments, doctors, schedules, wards/beds, sample patients, services, settings.

---

## 5. Architecture Snapshot

- **Models:** `app/Models/*` (domain entities)
- **Controllers:** Public / Patient / Admin namespaces
- **Services:** `SlotService`, `AppointmentService`, `QrCheckInService`, `BedAvailabilityService`, `ActivityLogger`, `NumberGenerator`, `PermissionService`
- **Middleware:** `auth`, `guest`, `role`, `patient`, `permission`
- **Routes:** `routes/web.php` only (no API routes file for V1 staff)

---

## 6–14. Feature Deep Dive (classified)

### Public website — Fully Functional
Real DB-backed doctors/departments/services; contact persists messages; emergency board + request form work.

### Patient auth & portal — Fully Functional
Register/login/logout; IDOR guard on appointment show (`patient_id` check); staff redirected away from `/patient/*`.

### Admin auth & dashboard — Fully Functional
Staff gated by role + permission; dashboard KPIs: patients, today’s appts, pending, checked-in, available doctors, available/occupied beds, emergency requests, incoming ambulances; recent activity list.

### QR — Fully Functional
Secure token at booking; image via `GeneratesQrCode`; scanner posts token to `QrCheckInService`.

### Appointments & availability — Fully Functional
Duty/leave-aware slots; AJAX `/api/public/slots` & doctors-by-department; transactional double-book prevention.

### Duty roster — Fully Functional
Schedule/leave CRUD; used by SlotService.

### Wards/beds — Fully Functional
Status updates; availability sync service.

### Emergency & ambulance — Fully Functional
Public request → staff workflow; pre-arrival create/status/ready.

### RBAC & security — Fully Functional (after completion)
- Before: most `/admin/*` open to any staff role; menu not filtered.
- After: module actions in `config/hms_permissions.php`; `permission` middleware on routes; sidebar filtered; Blade `@canAccess`.
- Guest `/admin` → login; patient `/admin` → 403; staff `/patient` → redirect admin.

### UI issues found (pre-fix)
| Issue | Severity | Status |
|-------|----------|--------|
| Forgot password link 404 | High | Fixed |
| Admin nav showed all modules to all roles | High | Fixed |
| No breadcrumbs / profile dropdown / notification bell | Medium | Fixed |
| Login labeled “Patient Login” while used by staff | Low | Fixed |
| Prescription create missing | Medium | Remaining (V1 partial) |
| Notifications not user-scoped | Medium | Remaining |

---

## 15. Bugs & Security Findings

| Finding | Severity | Notes |
|---------|----------|-------|
| Coarse pre-fix admin ACL | High | Mitigated with permission middleware |
| Broken forgot-password URL | High | Fixed |
| Global notification mark-all-read | Medium | Still global log semantics |
| MySQL/XAMPP InnoDB corruption on host | Ops | Local MariaDB fails to start (`log sequence in the future`); not an app bug |
| Nurse role seeded but not staff | Info | Intentional for V1 |

No CSRF gaps found on forms inspected (Blade `@csrf`). Appointment patient show has ownership check.

---

## Environment Note for Testers

Host MySQL (`shifacore_hms`) could not be started during this audit due to XAMPP InnoDB corruption. Automated verification used a **temporary SQLite database** (`database/database.sqlite`) without modifying or deleting MySQL data. Restore MySQL (InnoDB recovery) before production use; keep `.env` on MySQL when the service is healthy.
