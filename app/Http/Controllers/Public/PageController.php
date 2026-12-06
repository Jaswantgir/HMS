<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Department;
use App\Models\HospitalService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('public.about');
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function terms()
    {
        return view('public.terms');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create([
            ...$data,
            'status' => ContactMessage::STATUS_NEW,
        ]);

        return back()->with('success', 'Thank you. Your message has been received. Our team will respond shortly.');
    }

    public function departments()
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->withCount('doctors')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.departments', compact('departments'));
    }

    public function services()
    {
        $services = HospitalService::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.services', compact('services'));
    }
}
