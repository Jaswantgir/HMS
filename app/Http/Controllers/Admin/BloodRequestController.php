<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use App\Services\BloodBankService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BloodRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = BloodRequest::query()
            ->with('handledBy')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('request_number', 'like', $term)
                        ->orWhere('patient_name', 'like', $term)
                        ->orWhere('patient_contact', 'like', $term)
                        ->orWhere('blood_group', 'like', $term);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.blood-bank.requests', compact('requests'));
    }

    public function show(BloodRequest $bloodRequest)
    {
        $bloodRequest->load('handledBy');

        return view('admin.blood-bank.request-show', ['request' => $bloodRequest]);
    }

    public function updateStatus(Request $request, BloodRequest $bloodRequest, BloodBankService $service)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(BloodRequest::statuses())],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $service->updateRequestStatus(
            $bloodRequest,
            $data['status'],
            Auth::id(),
            $data['admin_notes'] ?? null
        );

        return back()->with('success', 'Blood request updated.');
    }
}
