<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Patient;
use App\Http\Controllers\Public as Pub;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::get('/', [Pub\HomeController::class, 'index'])->name('home');
Route::get('/about', [Pub\PageController::class, 'about'])->name('about');
Route::get('/privacy', [Pub\PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [Pub\PageController::class, 'terms'])->name('terms');
Route::get('/departments', [Pub\PageController::class, 'departments'])->name('departments');
Route::get('/services', [Pub\PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [Pub\ServiceController::class, 'show'])->name('services.show');
Route::post('/services/{slug}/request', [Pub\ServiceController::class, 'storeRequest'])->name('services.request');
Route::post('/services/ambulance/book', [Pub\AmbulanceServiceController::class, 'store'])->name('services.ambulance.book');
Route::get('/services/ambulance/booking/{accessToken}', [Pub\AmbulanceServiceController::class, 'confirmation'])
    ->where('accessToken', '[A-Za-z0-9]{32,128}')
    ->name('services.ambulance.confirmation');

Route::post('/services/blood-bank/request', [Pub\BloodBankController::class, 'storeRequest'])->name('services.blood-bank.request');
Route::get('/services/blood-bank/request/{accessToken}', [Pub\BloodBankController::class, 'requestConfirmation'])
    ->where('accessToken', '[A-Za-z0-9]{32,128}')
    ->name('services.blood-bank.request.confirmation');
Route::post('/services/blood-bank/donate', [Pub\BloodBankController::class, 'storeDonation'])->name('services.blood-bank.donate');
Route::get('/services/blood-bank/donation/{accessToken}', [Pub\BloodBankController::class, 'donationConfirmation'])
    ->where('accessToken', '[A-Za-z0-9]{32,128}')
    ->name('services.blood-bank.donation.confirmation');
Route::get('/contact', [Pub\PageController::class, 'contact'])->name('contact');
Route::post('/contact', [Pub\PageController::class, 'submitContact'])->name('contact.submit');

Route::get('/doctors', [Pub\DoctorController::class, 'index'])->name('doctors.index');
Route::get('/find-a-doctor', [Pub\DoctorController::class, 'index'])->name('doctors.find');
Route::get('/doctors/{slugOrId}', [Pub\DoctorController::class, 'show'])->name('doctors.show');

Route::get('/appointments/book', [Pub\AppointmentController::class, 'create'])->name('appointments.book');
Route::post('/appointments/book', [Pub\AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/appointments/confirmation/{accessToken}', [Pub\AppointmentController::class, 'confirmation'])
    ->where('accessToken', '[A-Za-z0-9]{32,128}')
    ->name('appointments.confirmation');
Route::get('/appointments/confirmation/{accessToken}/download', [Pub\AppointmentController::class, 'downloadConfirmation'])
    ->where('accessToken', '[A-Za-z0-9]{32,128}')
    ->name('appointments.confirmation.download');
Route::get('/appointments/lookup', [Pub\AppointmentController::class, 'guestLookup'])->name('appointments.lookup');
Route::post('/appointments/lookup', [Pub\AppointmentController::class, 'guestLookupSubmit'])
    ->middleware('throttle:5,1')
    ->name('appointments.lookup.submit');

Route::get('/api/public/slots', [Pub\AppointmentController::class, 'slots'])->name('api.public.slots');
Route::get('/api/public/doctors', [Pub\AppointmentController::class, 'doctorsByDepartment'])->name('api.public.doctors');

Route::get('/emergency', [Pub\EmergencyController::class, 'index'])->name('emergency.index');
Route::get('/emergency/availability', [Pub\EmergencyController::class, 'availability'])->name('emergency.availability');
Route::get('/emergency/request', [Pub\EmergencyController::class, 'createRequest'])->name('emergency.request');
Route::post('/emergency/request', [Pub\EmergencyController::class, 'storeRequest'])->name('emergency.request.store');

/*
|--------------------------------------------------------------------------
| Auth (patient + staff login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [Pub\Auth\PatientAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Pub\Auth\PatientAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [Pub\Auth\PatientAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [Pub\Auth\PatientAuthController::class, 'register'])->name('register.submit');

    Route::get('/password/forgot', [Pub\Auth\PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/password/forgot', [Pub\Auth\PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/password/reset/{token}', [Pub\Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [Pub\Auth\PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [Pub\Auth\PatientAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Patient portal
|--------------------------------------------------------------------------
*/
Route::prefix('patient')->name('patient.')->middleware(['auth', 'patient'])->group(function () {
    Route::get('/dashboard', [Patient\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [Patient\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Patient\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/appointments', [Patient\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [Patient\AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/records', [Patient\MedicalRecordController::class, 'index'])->name('records.index');
});

/*
|--------------------------------------------------------------------------
| Admin / staff
|--------------------------------------------------------------------------
*/
$staffRoles = 'role:super_admin,hospital_admin,receptionist,doctor,emergency_staff,ward_manager,ambulance_operator,security_staff';

Route::prefix('admin')->name('admin.')->middleware(['auth', $staffRoles])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])
        ->middleware('permission:dashboard,view')
        ->name('dashboard');

    // Patients
    Route::get('patients', [Admin\PatientController::class, 'index'])
        ->middleware('permission:patients,view')->name('patients.index');
    Route::get('patients/create', [Admin\PatientController::class, 'create'])
        ->middleware('permission:patients,create')->name('patients.create');
    Route::post('patients', [Admin\PatientController::class, 'store'])
        ->middleware('permission:patients,create')->name('patients.store');
    Route::get('patients/{patient}/convert', [Admin\PatientController::class, 'convertForm'])
        ->middleware('permission:patients,update')->name('patients.convert');
    Route::post('patients/{patient}/convert', [Admin\PatientController::class, 'convert'])
        ->middleware('permission:patients,update')->name('patients.convert.submit');
    Route::post('patients/duplicates/{duplicate}/resolve', [Admin\PatientController::class, 'resolveDuplicate'])
        ->middleware('permission:patients,update')->name('patients.duplicates.resolve');
    Route::get('patients/{patient}', [Admin\PatientController::class, 'show'])
        ->middleware('permission:patients,view')->name('patients.show');
    Route::get('patients/{patient}/edit', [Admin\PatientController::class, 'edit'])
        ->middleware('permission:patients,update')->name('patients.edit');
    Route::put('patients/{patient}', [Admin\PatientController::class, 'update'])
        ->middleware('permission:patients,update')->name('patients.update');
    Route::patch('patients/{patient}', [Admin\PatientController::class, 'update'])
        ->middleware('permission:patients,update');

    // Appointments
    Route::middleware('permission:appointments,view')->group(function () {
        Route::get('appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/{appointment}', [Admin\AppointmentController::class, 'show'])->name('appointments.show');
    });
    Route::patch('appointments/{appointment}/status', [Admin\AppointmentController::class, 'updateStatus'])
        ->middleware('permission:appointments,update')->name('appointments.status');
    Route::patch('appointments/{appointment}/cancel', [Admin\AppointmentController::class, 'cancel'])
        ->middleware('permission:appointments,update')->name('appointments.cancel');

    // QR
    Route::get('qr', [Admin\QrScanController::class, 'index'])
        ->middleware('permission:qr,view')->name('qr.index');
    Route::post('qr/scan', [Admin\QrScanController::class, 'processScan'])
        ->middleware('permission:qr,update')->name('qr.process');

    // OPD
    Route::get('opd', [Admin\OpdController::class, 'index'])
        ->middleware('permission:opd,view')->name('opd.index');
    Route::get('opd/{opdVisit}', [Admin\OpdController::class, 'show'])
        ->middleware('permission:opd,view')->name('opd.show');
    Route::post('opd/{opdVisit}/start', [Admin\OpdController::class, 'start'])
        ->middleware('permission:opd,update')->name('opd.start');
    Route::get('opd/{opdVisit}/consult', [Admin\OpdController::class, 'consultForm'])
        ->middleware('permission:opd,update')->name('opd.consult');
    Route::post('opd/{opdVisit}/consult', [Admin\OpdController::class, 'saveConsult'])
        ->middleware('permission:opd,update')->name('opd.consult.save');

    // Admissions
    Route::get('admissions', [Admin\AdmissionController::class, 'index'])
        ->middleware('permission:admissions,view')->name('admissions.index');
    Route::get('admissions/create', [Admin\AdmissionController::class, 'create'])
        ->middleware('permission:admissions,create')->name('admissions.create');
    Route::post('admissions', [Admin\AdmissionController::class, 'store'])
        ->middleware('permission:admissions,create')->name('admissions.store');
    Route::get('admissions/{admission}', [Admin\AdmissionController::class, 'show'])
        ->middleware('permission:admissions,view')->name('admissions.show');
    Route::post('admissions/{admission}/attendants', [Admin\AdmissionController::class, 'storeAttendant'])
        ->middleware('permission:admissions,update')->name('admissions.attendants.store');
    Route::post('admissions/{admission}/discharge', [Admin\AdmissionController::class, 'discharge'])
        ->middleware('permission:admissions,update')->name('admissions.discharge');
    Route::post('admissions/{admission}/transfer', [Admin\AdmissionController::class, 'transfer'])
        ->middleware('permission:admissions,update')->name('admissions.transfer');

    // Visitors / security
    Route::get('visitors', [Admin\VisitorController::class, 'dashboard'])
        ->middleware('permission:visitors,view')->name('visitors.dashboard');
    Route::get('visitors/create', [Admin\VisitorController::class, 'create'])
        ->middleware('permission:visitors,create')->name('visitors.create');
    Route::post('visitors', [Admin\VisitorController::class, 'store'])
        ->middleware('permission:visitors,create')->name('visitors.store');
    Route::get('visitors/scanner', [Admin\VisitorController::class, 'scanner'])
        ->middleware('permission:visitors,update')->name('visitors.scanner');
    Route::post('visitors/scan', [Admin\VisitorController::class, 'processScan'])
        ->middleware('permission:visitors,update')->name('visitors.scan');
    Route::get('visitors/passes/{visitorPass}', [Admin\VisitorController::class, 'showPass'])
        ->middleware('permission:visitors,view')->name('visitors.pass');

    Route::get('visitor-policies', [Admin\VisitorPolicyController::class, 'index'])
        ->middleware('permission:visitor_policies,view')->name('visitor-policies.index');
    Route::post('visitor-policies', [Admin\VisitorPolicyController::class, 'store'])
        ->middleware('permission:visitor_policies,create')->name('visitor-policies.store');
    Route::put('visitor-policies/{visitorPolicy}', [Admin\VisitorPolicyController::class, 'update'])
        ->middleware('permission:visitor_policies,update')->name('visitor-policies.update');
    Route::delete('visitor-policies/{visitorPolicy}', [Admin\VisitorPolicyController::class, 'destroy'])
        ->middleware('permission:visitor_policies,delete')->name('visitor-policies.destroy');
    Route::put('visitor-policies-settings', [Admin\VisitorPolicyController::class, 'updateSettings'])
        ->middleware('permission:visitor_policies,update')->name('visitor-policies.settings');
    Route::post('visitor-policy-exceptions', [Admin\VisitorPolicyController::class, 'storeException'])
        ->middleware('permission:visitor_policies,create')->name('visitor-policies.exceptions.store');

    // Doctors
    Route::get('doctors', [Admin\DoctorController::class, 'index'])
        ->middleware('permission:doctors,view')->name('doctors.index');
    Route::get('doctors/create', [Admin\DoctorController::class, 'create'])
        ->middleware('permission:doctors,create')->name('doctors.create');
    Route::post('doctors', [Admin\DoctorController::class, 'store'])
        ->middleware('permission:doctors,create')->name('doctors.store');
    Route::get('doctors/{doctor}/edit', [Admin\DoctorController::class, 'edit'])
        ->middleware('permission:doctors,update')->name('doctors.edit');
    Route::put('doctors/{doctor}', [Admin\DoctorController::class, 'update'])
        ->middleware('permission:doctors,update')->name('doctors.update');
    Route::patch('doctors/{doctor}', [Admin\DoctorController::class, 'update'])
        ->middleware('permission:doctors,update');
    Route::patch('doctors/{doctor}/toggle', [Admin\DoctorController::class, 'toggleAvailability'])
        ->middleware('permission:doctors,update')->name('doctors.toggle');

    // Departments
    Route::get('departments', [Admin\DepartmentController::class, 'index'])
        ->middleware('permission:departments,view')->name('departments.index');
    Route::get('departments/create', [Admin\DepartmentController::class, 'create'])
        ->middleware('permission:departments,create')->name('departments.create');
    Route::post('departments', [Admin\DepartmentController::class, 'store'])
        ->middleware('permission:departments,create')->name('departments.store');
    Route::get('departments/{department}/edit', [Admin\DepartmentController::class, 'edit'])
        ->middleware('permission:departments,update')->name('departments.edit');
    Route::put('departments/{department}', [Admin\DepartmentController::class, 'update'])
        ->middleware('permission:departments,update')->name('departments.update');
    Route::patch('departments/{department}', [Admin\DepartmentController::class, 'update'])
        ->middleware('permission:departments,update');
    Route::delete('departments/{department}', [Admin\DepartmentController::class, 'destroy'])
        ->middleware('permission:departments,delete')->name('departments.destroy');

    // Duty roster
    Route::get('rosters', [Admin\DoctorRosterController::class, 'index'])
        ->middleware('permission:rosters,view')->name('rosters.index');
    Route::post('rosters/schedules', [Admin\DoctorRosterController::class, 'storeSchedule'])
        ->middleware('permission:rosters,create')->name('rosters.schedules.store');
    Route::put('rosters/schedules/{schedule}', [Admin\DoctorRosterController::class, 'updateSchedule'])
        ->middleware('permission:rosters,update')->name('rosters.schedules.update');
    Route::delete('rosters/schedules/{schedule}', [Admin\DoctorRosterController::class, 'destroySchedule'])
        ->middleware('permission:rosters,delete')->name('rosters.schedules.destroy');
    Route::post('rosters/leaves', [Admin\DoctorRosterController::class, 'storeLeave'])
        ->middleware('permission:rosters,create')->name('rosters.leaves.store');
    Route::put('rosters/leaves/{leave}', [Admin\DoctorRosterController::class, 'updateLeave'])
        ->middleware('permission:rosters,update')->name('rosters.leaves.update');
    Route::delete('rosters/leaves/{leave}', [Admin\DoctorRosterController::class, 'destroyLeave'])
        ->middleware('permission:rosters,delete')->name('rosters.leaves.destroy');

    // Wards & beds
    Route::get('wards', [Admin\WardController::class, 'index'])
        ->middleware('permission:wards,view')->name('wards.index');
    Route::get('wards/create', [Admin\WardController::class, 'create'])
        ->middleware('permission:wards,create')->name('wards.create');
    Route::post('wards', [Admin\WardController::class, 'store'])
        ->middleware('permission:wards,create')->name('wards.store');
    Route::get('wards/{ward}/edit', [Admin\WardController::class, 'edit'])
        ->middleware('permission:wards,update')->name('wards.edit');
    Route::put('wards/{ward}', [Admin\WardController::class, 'update'])
        ->middleware('permission:wards,update')->name('wards.update');
    Route::patch('wards/{ward}', [Admin\WardController::class, 'update'])
        ->middleware('permission:wards,update');
    Route::delete('wards/{ward}', [Admin\WardController::class, 'destroy'])
        ->middleware('permission:wards,delete')->name('wards.destroy');

    Route::get('beds', [Admin\BedController::class, 'index'])
        ->middleware('permission:beds,view')->name('beds.index');
    Route::get('beds/create', [Admin\BedController::class, 'create'])
        ->middleware('permission:beds,create')->name('beds.create');
    Route::post('beds', [Admin\BedController::class, 'store'])
        ->middleware('permission:beds,create')->name('beds.store');
    Route::get('beds/{bed}/edit', [Admin\BedController::class, 'edit'])
        ->middleware('permission:beds,update')->name('beds.edit');
    Route::put('beds/{bed}', [Admin\BedController::class, 'update'])
        ->middleware('permission:beds,update')->name('beds.update');
    Route::patch('beds/{bed}', [Admin\BedController::class, 'update'])
        ->middleware('permission:beds,update');
    Route::delete('beds/{bed}', [Admin\BedController::class, 'destroy'])
        ->middleware('permission:beds,delete')->name('beds.destroy');
    Route::patch('beds/{bed}/status', [Admin\BedController::class, 'updateStatus'])
        ->middleware('permission:beds,update')->name('beds.status');

    // Emergency & ambulance
    Route::middleware('permission:emergency,view')->group(function () {
        Route::get('emergency-requests', [Admin\EmergencyRequestController::class, 'index'])->name('emergency-requests.index');
        Route::get('emergency-requests/{emergencyRequest}', [Admin\EmergencyRequestController::class, 'show'])->name('emergency-requests.show');
    });
    Route::patch('emergency-requests/{emergencyRequest}/status', [Admin\EmergencyRequestController::class, 'updateStatus'])
        ->middleware('permission:emergency,update')->name('emergency-requests.status');

    Route::get('ambulances', [Admin\AmbulanceController::class, 'index'])
        ->middleware('permission:ambulances,view')->name('ambulances.index');
    Route::get('ambulances/create', [Admin\AmbulanceController::class, 'create'])
        ->middleware('permission:ambulances,create')->name('ambulances.create');
    Route::post('ambulances', [Admin\AmbulanceController::class, 'store'])
        ->middleware('permission:ambulances,create')->name('ambulances.store');
    Route::patch('ambulances/{prearrival}/status', [Admin\AmbulanceController::class, 'updateStatus'])
        ->middleware('permission:ambulances,update')->name('ambulances.status');
    Route::patch('ambulances/{prearrival}/ready', [Admin\AmbulanceController::class, 'confirmReadiness'])
        ->middleware('permission:ambulances,update')->name('ambulances.ready');

    Route::get('ambulance-fleet', [Admin\AmbulanceFleetController::class, 'index'])
        ->middleware('permission:ambulances,view')->name('ambulance-fleet.index');
    Route::get('ambulance-fleet/create', [Admin\AmbulanceFleetController::class, 'create'])
        ->middleware('permission:ambulances,create')->name('ambulance-fleet.create');
    Route::post('ambulance-fleet', [Admin\AmbulanceFleetController::class, 'store'])
        ->middleware('permission:ambulances,create')->name('ambulance-fleet.store');
    Route::get('ambulance-fleet/{ambulance}/edit', [Admin\AmbulanceFleetController::class, 'edit'])
        ->middleware('permission:ambulances,update')->name('ambulance-fleet.edit');
    Route::put('ambulance-fleet/{ambulance}', [Admin\AmbulanceFleetController::class, 'update'])
        ->middleware('permission:ambulances,update')->name('ambulance-fleet.update');
    Route::patch('ambulance-fleet/{ambulance}/status', [Admin\AmbulanceFleetController::class, 'updateStatus'])
        ->middleware('permission:ambulances,update')->name('ambulance-fleet.status');

    Route::get('ambulance-bookings', [Admin\AmbulanceBookingController::class, 'index'])
        ->middleware('permission:ambulances,view')->name('ambulance-bookings.index');
    Route::get('ambulance-bookings/{booking}', [Admin\AmbulanceBookingController::class, 'show'])
        ->middleware('permission:ambulances,view')->name('ambulance-bookings.show');
    Route::patch('ambulance-bookings/{booking}/status', [Admin\AmbulanceBookingController::class, 'updateStatus'])
        ->middleware('permission:ambulances,update')->name('ambulance-bookings.status');

    // Blood bank
    Route::get('blood-stock', [Admin\BloodStockController::class, 'index'])
        ->middleware('permission:blood_bank,view')->name('blood-stock.index');
    Route::get('blood-stock/create', [Admin\BloodStockController::class, 'create'])
        ->middleware('permission:blood_bank,create')->name('blood-stock.create');
    Route::post('blood-stock', [Admin\BloodStockController::class, 'store'])
        ->middleware('permission:blood_bank,create')->name('blood-stock.store');
    Route::get('blood-stock/{bloodStock}/edit', [Admin\BloodStockController::class, 'edit'])
        ->middleware('permission:blood_bank,update')->name('blood-stock.edit');
    Route::put('blood-stock/{bloodStock}', [Admin\BloodStockController::class, 'update'])
        ->middleware('permission:blood_bank,update')->name('blood-stock.update');
    Route::delete('blood-stock/{bloodStock}', [Admin\BloodStockController::class, 'destroy'])
        ->middleware('permission:blood_bank,delete')->name('blood-stock.destroy');

    Route::get('blood-requests', [Admin\BloodRequestController::class, 'index'])
        ->middleware('permission:blood_bank,view')->name('blood-requests.index');
    Route::get('blood-requests/{bloodRequest}', [Admin\BloodRequestController::class, 'show'])
        ->middleware('permission:blood_bank,view')->name('blood-requests.show');
    Route::patch('blood-requests/{bloodRequest}/status', [Admin\BloodRequestController::class, 'updateStatus'])
        ->middleware('permission:blood_bank,update')->name('blood-requests.status');

    Route::get('blood-donations', [Admin\BloodDonationController::class, 'index'])
        ->middleware('permission:blood_bank,view')->name('blood-donations.index');
    Route::get('blood-donations/{donation}', [Admin\BloodDonationController::class, 'show'])
        ->middleware('permission:blood_bank,view')->name('blood-donations.show');
    Route::patch('blood-donations/{donation}/status', [Admin\BloodDonationController::class, 'updateStatus'])
        ->middleware('permission:blood_bank,update')->name('blood-donations.status');

    // Clinical docs
    Route::get('medical-reports', [Admin\MedicalReportController::class, 'index'])
        ->middleware('permission:medical_reports,view')->name('medical-reports.index');
    Route::get('medical-reports/create', [Admin\MedicalReportController::class, 'create'])
        ->middleware('permission:medical_reports,create')->name('medical-reports.create');
    Route::post('medical-reports', [Admin\MedicalReportController::class, 'store'])
        ->middleware('permission:medical_reports,create')->name('medical-reports.store');
    Route::get('medical-reports/{medical_report}', [Admin\MedicalReportController::class, 'show'])
        ->middleware('permission:medical_reports,view')->name('medical-reports.show');
    Route::get('medical-reports/{medical_report}/edit', [Admin\MedicalReportController::class, 'edit'])
        ->middleware('permission:medical_reports,update')->name('medical-reports.edit');
    Route::put('medical-reports/{medical_report}', [Admin\MedicalReportController::class, 'update'])
        ->middleware('permission:medical_reports,update')->name('medical-reports.update');
    Route::patch('medical-reports/{medical_report}', [Admin\MedicalReportController::class, 'update'])
        ->middleware('permission:medical_reports,update');
    Route::delete('medical-reports/{medical_report}', [Admin\MedicalReportController::class, 'destroy'])
        ->middleware('permission:medical_reports,delete')->name('medical-reports.destroy');

    Route::middleware('permission:prescriptions,view')->group(function () {
        Route::get('prescriptions', [Admin\PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('prescriptions/{prescription}', [Admin\PrescriptionController::class, 'show'])->name('prescriptions.show');
    });

    // Website CMS
    Route::middleware('permission:website,view')->group(function () {
        Route::get('website', fn () => redirect()->route('admin.website.services'))->name('website.index');
        Route::get('website/services', [Admin\WebsiteController::class, 'services'])->name('website.services');
        Route::get('website/testimonials', [Admin\WebsiteController::class, 'testimonials'])->name('website.testimonials');
        Route::get('website/settings', [Admin\WebsiteController::class, 'settings'])->name('website.settings');
        Route::get('website/messages', [Admin\WebsiteController::class, 'contactMessages'])->name('website.messages');
    });
    Route::post('website/services', [Admin\WebsiteController::class, 'storeService'])
        ->middleware('permission:website,create')->name('website.services.store');
    Route::put('website/services/{service}', [Admin\WebsiteController::class, 'updateService'])
        ->middleware('permission:website,update')->name('website.services.update');
    Route::delete('website/services/{service}', [Admin\WebsiteController::class, 'destroyService'])
        ->middleware('permission:website,delete')->name('website.services.destroy');
    Route::post('website/testimonials', [Admin\WebsiteController::class, 'storeTestimonial'])
        ->middleware('permission:website,create')->name('website.testimonials.store');
    Route::delete('website/testimonials/{testimonial}', [Admin\WebsiteController::class, 'destroyTestimonial'])
        ->middleware('permission:website,delete')->name('website.testimonials.destroy');
    Route::put('website/settings', [Admin\WebsiteController::class, 'updateSettings'])
        ->middleware('permission:website,update')->name('website.settings.update');
    Route::patch('website/messages/{message}/read', [Admin\WebsiteController::class, 'markMessageRead'])
        ->middleware('permission:website,update')->name('website.messages.read');

    // Notifications & reports
    Route::get('notifications', [Admin\NotificationController::class, 'index'])
        ->middleware('permission:notifications,view')->name('notifications.index');
    Route::patch('notifications/read-all', [Admin\NotificationController::class, 'markAllRead'])
        ->middleware('permission:notifications,update')->name('notifications.read-all');
    Route::patch('notifications/{notification}/read', [Admin\NotificationController::class, 'markRead'])
        ->middleware('permission:notifications,update')->name('notifications.read');
    Route::get('reports', [Admin\ReportController::class, 'index'])
        ->middleware('permission:reports,view')->name('reports.index');

    // Users & settings
    Route::middleware('permission:users,view')->group(function () {
        Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    });
    Route::get('users/create', [Admin\UserController::class, 'create'])
        ->middleware('permission:users,create')->name('users.create');
    Route::post('users', [Admin\UserController::class, 'store'])
        ->middleware('permission:users,create')->name('users.store');
    Route::get('users/{user}/edit', [Admin\UserController::class, 'edit'])
        ->middleware('permission:users,update')->name('users.edit');
    Route::put('users/{user}', [Admin\UserController::class, 'update'])
        ->middleware('permission:users,update')->name('users.update');
    Route::patch('users/{user}', [Admin\UserController::class, 'update'])
        ->middleware('permission:users,update');
    Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])
        ->middleware('permission:users,delete')->name('users.destroy');

    Route::get('settings', [Admin\SettingController::class, 'index'])
        ->middleware('permission:settings,view')->name('settings.index');
    Route::put('settings', [Admin\SettingController::class, 'update'])
        ->middleware('permission:settings,update')->name('settings.update');

    // Availability
    Route::get('availability', [Admin\AvailabilityController::class, 'index'])
        ->middleware('permission:availability,view')->name('availability.index');
    Route::put('availability/{availability}', [Admin\AvailabilityController::class, 'update'])
        ->middleware('permission:availability,update')->name('availability.update');
    Route::post('availability/sync', [Admin\AvailabilityController::class, 'sync'])
        ->middleware('permission:availability,update')->name('availability.sync');
});
