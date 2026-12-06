<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\HospitalService;
use App\Models\SystemSetting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
    public function services()
    {
        $services = HospitalService::query()->orderBy('sort_order')->get();

        return view('admin.website.services', compact('services'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        HospitalService::query()->create([
            ...$data,
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(3)),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Service added.');
    }

    public function updateService(Request $request, HospitalService $service)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service->update([
            ...$data,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Service updated.');
    }

    public function destroyService(HospitalService $service)
    {
        $service->delete();

        return back()->with('success', 'Service deleted.');
    }

    public function testimonials()
    {
        $testimonials = Testimonial::query()->latest()->get();

        return view('admin.website.testimonials', compact('testimonials'));
    }

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['required', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Testimonial::query()->create([
            ...$data,
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Testimonial added.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }

    public function settings()
    {
        $settings = SystemSetting::query()->orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('admin.website.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $pairs = $request->input('settings', []);

        foreach ($pairs as $key => $value) {
            SystemSetting::setValue($key, $value, 'website');
        }

        return back()->with('success', 'Website settings saved.');
    }

    public function contactMessages()
    {
        $messages = ContactMessage::query()->latest()->paginate(20);

        return view('admin.website.contact-messages', compact('messages'));
    }

    public function markMessageRead(ContactMessage $message)
    {
        $message->update(['status' => ContactMessage::STATUS_READ]);

        return back()->with('success', 'Message marked as read.');
    }
}
