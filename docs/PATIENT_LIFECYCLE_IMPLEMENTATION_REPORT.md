# ShifaCore HMS — Patient Lifecycle, OPD & Visitor Management

**Date:** 26 Nov 2026  
**Status:** Implemented and smoke-tested

---

## Summary

Extended ShifaCore without rebuilding existing modules. Reused `patients`, `appointments`, `opd_visits`, `consultations`, `vital_signs`, `admissions`, `prescriptions`, appointment QR, `visit_logs`, RBAC, and `NumberGenerator`.

---

## Database changes

Migration: `database/migrations/2026_11_26_140000_patient_lifecycle_opd_visitors.php`

| Change | Details |
|--------|---------|
| `patients` | `qr_token`, `father_husband_name`, `guest_reference`, `converted_at`, `converted_by` |
| `consultations` | `chief_complaint`, `clinical_notes`, `status`, `completed_at` |
| `vital_signs` | `consultation_id`, `opd_visit_id` |
| `visit_logs` | `scan_type`, `location` |
| New tables | `patient_qr_scan_logs`, `patient_duplicate_candidates`, `patient_attendants`, `visitor_policies`, `visitor_passes`, `visitor_visit_sessions`, `visitor_scan_logs`, `visitor_policy_exceptions` |

---

## Services / models / controllers

**Services:** `PatientIdentityService`, `PatientConversionService`, `OpdWorkflowService`, `AdmissionService`, `VisitorPassService`, `UnifiedQrScanService`  
**Extended:** `AppointmentService` (GST guests), `QrCheckInService` (auto OPD enqueue), `NumberGenerator`, `PermissionService`

**Admin controllers:** enhanced `PatientController`; new `OpdController`, `AdmissionController`, `VisitorController`, `VisitorPolicyController`; unified `QrScanController`

**Role:** `security_staff` (+ demo `security@shifacore.pk`)

**Modules:** `opd`, `admissions`, `visitors`, `visitor_policies`

---

## Key workflows

1. Guest booking → `GST-` temp ref + appointment QR + patient QR  
2. Reception QR check-in → `opd_visits` queue  
3. Doctor consultation → vitals + prescription + history  
4. Guest conversion → permanent `SHC-` MR (or link to existing)  
5. Admission allowed for guests (no registration blocker)  
6. Primary attendant + temporary visitor QR passes  
7. Security entry/exit sessions, limits, hours, overstay alerts  

---

## Tests

| Suite | Result |
|-------|--------|
| `php tests/patient_lifecycle_test.php` | **ALL PATIENT LIFECYCLE CHECKS PASSED** |
| `php tests/manual_workflow_test.php` | **ALL WORKFLOW TESTS PASSED** |

Covered acceptance items: guest booking/QR, conversion, returning ID, permanent MR, patient QR, OPD consult history, emergency guest admit, attendant, multi visitors, re-entry, duplicate entry block, ward policies/hours, overstay, invalid QR, RBAC.

---

## Implemented vs pending

| Area | Status |
|------|--------|
| Guest / registered identity + Patient QR | Implemented |
| Duplicate detection + staff resolve | Implemented |
| Guest→registered conversion | Implemented |
| OPD queue + consultation UI | Implemented |
| Admissions + primary attendant | Implemented |
| Temporary visitors + security dashboard/scanner | Implemented |
| Visitor policies + settings | Implemented |
| `security_staff` RBAC + nav | Implemented |
| Patient portal history + Patient QR | Implemented |
| Lab report integration | Pending (future) |
| Nursing MAR UI | Pending (out of scope) |
| Camera-based QR webcam capture | Pending (token paste/AJAX works) |
| Full HTTP role matrix for new modules | Partial (service-level + prior HTTP suite) |

---

## How to use

```bash
php artisan migrate
php tests/seed_lifecycle_extras.php   # if DB already seeded before this phase
php artisan serve
```

Demo security login: `security@shifacore.pk` / `password`
