<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\HospitalService;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(10)
            ->get();

        $doctors = Doctor::query()
            ->with(['user', 'department'])
            ->where('is_available', true)
            ->inRandomOrder()
            ->take(8)
            ->get();

        $services = HospitalService::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $testimonials = Testimonial::query()
            ->active()
            ->featured()
            ->latest()
            ->take(3)
            ->get()
            ->map(fn (Testimonial $t) => [
                'name' => $t->patient_name,
                'location' => $t->location,
                'message' => $t->content,
                'rating' => $t->rating,
            ]);

        return view('public.home', compact(
            'departments',
            'doctors',
            'services',
            'testimonials'
        ));
    }
}
