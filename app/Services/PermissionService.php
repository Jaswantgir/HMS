<?php

namespace App\Services;

use App\Models\User;

class PermissionService
{
    /**
     * @return list<string>
     */
    public function actionsFor(User $user, string $module): array
    {
        $map = config('hms_permissions.roles.'.$user->role, []);

        return array_values($map[$module] ?? []);
    }

    public function allows(User $user, string $module, string $action = 'view'): bool
    {
        if (! $user->isStaff()) {
            return false;
        }

        return in_array($action, $this->actionsFor($user, $module), true);
    }

    public function allowsAny(User $user, string $module, array $actions): bool
    {
        foreach ($actions as $action) {
            if ($this->allows($user, $module, $action)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Sidebar / nav items the user may see.
     *
     * @return list<array{label:string,route:string,icon:string,match:string,module:string}>
     */
    public function navigationFor(User $user): array
    {
        $items = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-gauge-high', 'match' => 'admin', 'module' => 'dashboard'],
            ['label' => 'Patients', 'route' => 'admin.patients.index', 'icon' => 'fa-hospital-user', 'match' => 'admin/patients*', 'module' => 'patients'],
            ['label' => 'Appointments', 'route' => 'admin.appointments.index', 'icon' => 'fa-calendar-check', 'match' => 'admin/appointments*', 'module' => 'appointments'],
            ['label' => 'QR Check-In', 'route' => 'admin.qr.index', 'icon' => 'fa-qrcode', 'match' => 'admin/qr*', 'module' => 'qr'],
            ['label' => 'OPD Queue', 'route' => 'admin.opd.index', 'icon' => 'fa-stethoscope', 'match' => 'admin/opd*', 'module' => 'opd'],
            ['label' => 'Admissions', 'route' => 'admin.admissions.index', 'icon' => 'fa-bed-pulse', 'match' => 'admin/admissions*', 'module' => 'admissions'],
            ['label' => 'Visitors', 'route' => 'admin.visitors.dashboard', 'icon' => 'fa-id-badge', 'match' => 'admin/visitors*', 'module' => 'visitors'],
            ['label' => 'Visitor Policies', 'route' => 'admin.visitor-policies.index', 'icon' => 'fa-sliders', 'match' => 'admin/visitor-policies*', 'module' => 'visitor_policies'],
            ['label' => 'Doctors', 'route' => 'admin.doctors.index', 'icon' => 'fa-user-doctor', 'match' => 'admin/doctors*', 'module' => 'doctors'],
            ['label' => 'Departments', 'route' => 'admin.departments.index', 'icon' => 'fa-building', 'match' => 'admin/departments*', 'module' => 'departments'],
            ['label' => 'Duty Roster', 'route' => 'admin.rosters.index', 'icon' => 'fa-clock', 'match' => 'admin/rosters*', 'module' => 'rosters'],
            ['label' => 'Wards', 'route' => 'admin.wards.index', 'icon' => 'fa-hospital', 'match' => 'admin/wards*', 'module' => 'wards'],
            ['label' => 'Beds', 'route' => 'admin.beds.index', 'icon' => 'fa-bed', 'match' => 'admin/beds*', 'module' => 'beds'],
            ['label' => 'Emergency Requests', 'route' => 'admin.emergency-requests.index', 'icon' => 'fa-truck-medical', 'match' => 'admin/emergency-requests*', 'module' => 'emergency'],
            ['label' => 'Ambulance Fleet', 'route' => 'admin.ambulance-fleet.index', 'icon' => 'fa-ambulance', 'match' => 'admin/ambulance-fleet*', 'module' => 'ambulances'],
            ['label' => 'Ambulance Bookings', 'route' => 'admin.ambulance-bookings.index', 'icon' => 'fa-truck-medical', 'match' => 'admin/ambulance-bookings*', 'module' => 'ambulances'],
            ['label' => 'Ambulance Pre-arrivals', 'route' => 'admin.ambulances.index', 'icon' => 'fa-bell', 'match' => 'admin/ambulances*', 'module' => 'ambulances'],
            ['label' => 'Blood Stock', 'route' => 'admin.blood-stock.index', 'icon' => 'fa-droplet', 'match' => 'admin/blood-stock*', 'module' => 'blood_bank'],
            ['label' => 'Blood Requests', 'route' => 'admin.blood-requests.index', 'icon' => 'fa-hand-holding-droplet', 'match' => 'admin/blood-requests*', 'module' => 'blood_bank'],
            ['label' => 'Blood Donations', 'route' => 'admin.blood-donations.index', 'icon' => 'fa-heart', 'match' => 'admin/blood-donations*', 'module' => 'blood_bank'],
            ['label' => 'Medical Reports', 'route' => 'admin.medical-reports.index', 'icon' => 'fa-file-medical', 'match' => 'admin/medical-reports*', 'module' => 'medical_reports'],
            ['label' => 'Prescriptions', 'route' => 'admin.prescriptions.index', 'icon' => 'fa-prescription', 'match' => 'admin/prescriptions*', 'module' => 'prescriptions'],
            ['label' => 'Website', 'route' => 'admin.website.services', 'icon' => 'fa-globe', 'match' => 'admin/website*', 'module' => 'website'],
            ['label' => 'Availability', 'route' => 'admin.availability.index', 'icon' => 'fa-hospital', 'match' => 'admin/availability*', 'module' => 'availability'],
            ['label' => 'Notifications', 'route' => 'admin.notifications.index', 'icon' => 'fa-bell', 'match' => 'admin/notifications*', 'module' => 'notifications'],
            ['label' => 'Reports', 'route' => 'admin.reports.index', 'icon' => 'fa-chart-column', 'match' => 'admin/reports*', 'module' => 'reports'],
            ['label' => 'Users & Roles', 'route' => 'admin.users.index', 'icon' => 'fa-users', 'match' => 'admin/users*', 'module' => 'users'],
            ['label' => 'System Settings', 'route' => 'admin.settings.index', 'icon' => 'fa-gear', 'match' => 'admin/settings*', 'module' => 'settings'],
        ];

        return array_values(array_filter(
            $items,
            fn (array $item) => $this->allows($user, $item['module'], 'view')
        ));
    }
}
