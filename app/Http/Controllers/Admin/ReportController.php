<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Bed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from')?->toDateString() ?? now()->subDays(7)->toDateString();
        $to = $request->date('to')?->toDateString() ?? now()->toDateString();

        $appointmentsByDay = Appointment::query()
            ->select(DB::raw('DATE(appointment_date) as day'), DB::raw('COUNT(*) as total'))
            ->whereDate('appointment_date', '>=', $from)
            ->whereDate('appointment_date', '<=', $to)
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $bedOccupancy = [
            'total' => Bed::count(),
            'available' => Bed::query()->where('status', Bed::STATUS_AVAILABLE)->count(),
            'occupied' => Bed::query()->where('status', Bed::STATUS_OCCUPIED)->count(),
            'reserved' => Bed::query()->where('status', Bed::STATUS_RESERVED)->count(),
            'maintenance' => Bed::query()->where('status', Bed::STATUS_MAINTENANCE)->count(),
        ];
        $bedOccupancy['rate'] = $bedOccupancy['total'] > 0
            ? round(($bedOccupancy['occupied'] / $bedOccupancy['total']) * 100, 1)
            : 0;

        return view('admin.reports.index', compact('appointmentsByDay', 'bedOccupancy', 'from', 'to'));
    }
}
