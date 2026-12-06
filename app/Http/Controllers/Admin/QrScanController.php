<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UnifiedQrScanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QrScanController extends Controller
{
    public function index()
    {
        return view('admin.qr.scanner');
    }

    public function processScan(Request $request, UnifiedQrScanService $qr)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'action' => ['required', 'in:check_in,check_out,identify,entry,exit'],
            'location' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $result = $qr->process(
                $data['token'],
                $data['action'],
                Auth::id(),
                $data['location'] ?? 'reception'
            );

            // Backward-compatible appointment shape for existing scanner JS
            if (($result['type'] ?? null) === 'appointment') {
                $result['appointment'] = [
                    'number' => $result['data']['appointment_number'] ?? null,
                    'status' => $result['data']['status'] ?? null,
                    'patient' => $result['data']['patient'] ?? null,
                    'doctor' => $result['data']['doctor'] ?? null,
                    'time' => $result['data']['time'] ?? null,
                ];
            }

            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
