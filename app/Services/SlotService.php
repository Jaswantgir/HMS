<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use Carbon\Carbon;

class SlotService
{
    /**
     * Return available time slots (H:i) for a doctor on a given date.
     *
     * @return list<string>
     */
    public function getAvailableSlots(int $doctorId, string $date): array
    {
        $day = Carbon::parse($date);
        $dayName = $day->format('l'); // Monday, Tuesday, ...

        if ($this->doctorIsOnLeave($doctorId, $date)) {
            return [];
        }

        $schedules = DoctorSchedule::query()
            ->where('doctor_id', $doctorId)
            ->where('day_of_week', $dayName)
            ->orderBy('start_time')
            ->get();

        if ($schedules->isEmpty()) {
            return [];
        }

        $bookedTimes = Appointment::query()
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->notCancelled()
            ->pluck('appointment_time')
            ->map(fn ($time) => Carbon::parse($time)->format('H:i'))
            ->all();

        $slots = [];

        foreach ($schedules as $schedule) {
            $duration = max(1, (int) $schedule->slot_duration_mins);
            $start = Carbon::parse($date.' '.$schedule->start_time);
            $end = Carbon::parse($date.' '.$schedule->end_time);

            while ($start->copy()->addMinutes($duration)->lte($end)) {
                $slot = $start->format('H:i');

                if (! in_array($slot, $bookedTimes, true)) {
                    // Skip past slots for today
                    if (! $day->isToday() || $start->gte(now())) {
                        $slots[] = $slot;
                    }
                }

                $start->addMinutes($duration);
            }
        }

        return array_values(array_unique($slots));
    }

    public function doctorHasScheduleOnDate(int $doctorId, string $date): bool
    {
        $dayName = Carbon::parse($date)->format('l');

        return DoctorSchedule::query()
            ->where('doctor_id', $doctorId)
            ->where('day_of_week', $dayName)
            ->exists();
    }

    public function doctorIsOnLeave(int $doctorId, string $date): bool
    {
        return DoctorLeave::query()
            ->where('doctor_id', $doctorId)
            ->approved()
            ->coveringDate($date)
            ->exists();
    }
}
