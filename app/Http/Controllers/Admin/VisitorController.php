<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\VisitorPass;
use App\Models\VisitorScanLog;
use App\Models\VisitorVisitSession;
use App\Models\Ward;
use App\Services\UnifiedQrScanService;
use App\Services\VisitorPassService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitorController extends Controller
{
    use GeneratesQrCode;

    public function dashboard(Request $request, VisitorPassService $visitors)
    {
        $visitors->detectOverstays();

        $inside = VisitorVisitSession::query()
            ->with(['visitorPass.patient', 'visitorPass.admission.ward'])
            ->where('status', VisitorVisitSession::STATUS_INSIDE)
            ->latest('entered_at')
            ->get();

        $overstays = $inside->where('is_overstay', true);

        $primaryInside = $inside->filter(fn ($s) => $s->visitorPass?->pass_type === VisitorPass::TYPE_PRIMARY_ATTENDANT);
        $tempInside = $inside->filter(fn ($s) => $s->visitorPass?->pass_type === VisitorPass::TYPE_TEMPORARY);

        $todayCount = VisitorVisitSession::query()
            ->whereDate('entered_at', now()->toDateString())
            ->count();

        $wardCounts = $inside->groupBy(fn ($s) => $s->visitorPass?->admission?->ward?->name ?? 'Unknown')
            ->map->count();

        $expiredPasses = VisitorPass::query()
            ->where(function ($q) {
                $q->where('status', VisitorPass::STATUS_EXPIRED)
                    ->orWhere(function ($inner) {
                        $inner->where('status', VisitorPass::STATUS_ACTIVE)
                            ->whereNotNull('valid_until')
                            ->where('valid_until', '<', now());
                    });
            })
            ->latest()
            ->limit(20)
            ->get();

        $recentLogs = VisitorScanLog::query()
            ->with(['visitorPass', 'staffUser', 'patient'])
            ->latest('scanned_at')
            ->limit(30)
            ->get();

        $filtered = VisitorVisitSession::query()
            ->with(['visitorPass.patient', 'visitorPass.admission.ward'])
            ->when($request->filled('mr_number'), function ($q) use ($request) {
                $q->whereHas('visitorPass.patient', fn ($p) => $p->where('mr_number', 'like', '%'.$request->string('mr_number').'%'));
            })
            ->when($request->filled('patient_name'), function ($q) use ($request) {
                $term = '%'.$request->string('patient_name').'%';
                $q->whereHas('visitorPass.patient', function ($p) use ($term) {
                    $p->where('first_name', 'like', $term)->orWhere('last_name', 'like', $term);
                });
            })
            ->when($request->filled('visitor_name'), function ($q) use ($request) {
                $q->whereHas('visitorPass', fn ($p) => $p->where('visitor_name', 'like', '%'.$request->string('visitor_name').'%'));
            })
            ->when($request->filled('ward_id'), function ($q) use ($request) {
                $q->whereHas('visitorPass.admission', fn ($a) => $a->where('ward_id', $request->integer('ward_id')));
            })
            ->when($request->filled('admission_number'), function ($q) use ($request) {
                $q->whereHas('visitorPass.admission', fn ($a) => $a->where('admission_number', 'like', '%'.$request->string('admission_number').'%'));
            })
            ->when($request->filled('date'), fn ($q) => $q->whereDate('entered_at', $request->date('date')))
            ->when($request->filled('entry_status'), fn ($q) => $q->where('status', $request->string('entry_status')))
            ->latest('entered_at')
            ->paginate(20)
            ->withQueryString();

        $wards = Ward::query()->orderBy('name')->get();

        return view('admin.visitors.dashboard', compact(
            'inside', 'overstays', 'primaryInside', 'tempInside', 'todayCount',
            'wardCounts', 'expiredPasses', 'recentLogs', 'filtered', 'wards'
        ));
    }

    public function create(Request $request)
    {
        $admission = $request->filled('admission_id')
            ? Admission::query()->with('patient')->findOrFail($request->integer('admission_id'))
            : null;

        $admissions = Admission::query()
            ->with(['patient', 'ward'])
            ->whereIn('admission_status', [Admission::STATUS_ADMITTED, Admission::STATUS_TRANSFERRED])
            ->latest('admission_date')
            ->limit(100)
            ->get();

        return view('admin.visitors.create', compact('admission', 'admissions'));
    }

    public function store(Request $request, VisitorPassService $visitors)
    {
        $data = $request->validate([
            'admission_id' => ['required', 'exists:admissions,id'],
            'visitor_name' => ['required', 'string', 'max:150'],
            'visitor_phone' => ['nullable', 'string', 'max:30'],
            'relationship' => ['nullable', 'string', 'max:100'],
        ]);

        $admission = Admission::query()->findOrFail($data['admission_id']);
        $pass = $visitors->issueTemporaryPass($admission, $data, Auth::id());

        return redirect()->route('admin.visitors.pass', $pass)->with('success', 'Visitor pass issued.');
    }

    public function showPass(VisitorPass $visitorPass)
    {
        $pass = $visitorPass;
        $pass->load(['patient', 'admission.ward', 'sessions']);
        $qrDataUrl = $this->qrImageDataUrl($pass->qr_token, 200);

        return view('admin.visitors.pass', compact('pass', 'qrDataUrl'));
    }

    public function scanner()
    {
        return view('admin.visitors.scanner');
    }

    public function processScan(Request $request, UnifiedQrScanService $qr)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'action' => ['required', 'in:entry,exit,identify,check_in,check_out'],
            'location' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $result = $qr->process($data['token'], $data['action'], Auth::id(), $data['location'] ?? 'security_gate');

            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
