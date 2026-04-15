<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    public function getMonthlyStats(User $user, ?Carbon $month = null): array
    {
        $month = $month ?? now();
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $appointments = Appointment::where('user_id', $user->id)
            ->whereBetween('date_time', [$start, $end])
            ->get();

        $total       = $appointments->count();
        $requested   = $appointments->where('status', 'requested')->count();
        $attended    = $appointments->where('status', 'attended')->count();
        $missed      = $appointments->where('status', 'missed')->count();
        $scheduled   = $appointments->where('status', 'scheduled')->count();
        $confirmed   = $appointments->where('status', 'confirmed')->count();
        $negotiating = $appointments->where('status', 'negotiating')->count();

        $attendanceRate = $total > 0 ? round(($attended / $total) * 100, 1) : 0;

        return [
            'total'           => $total,
            'requested'       => $requested,
            'attended'        => $attended,
            'missed'          => $missed,
            'scheduled'       => $scheduled,
            'confirmed'       => $confirmed,
            'negotiating'     => $negotiating,
            'attendance_rate' => $attendanceRate,
        ];
    }

    public function getLast30DaysChart(User $user): array
    {
        $data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $count = Appointment::where('user_id', $user->id)
                ->whereDate('date_time', $date)
                ->count();

            $data[] = [
                'date'  => now()->subDays($i)->format('d/m'),
                'count' => $count,
            ];
        }

        return $data;
    }

    public function getTodayAppointments(User $user): Collection
    {
        return Appointment::where('user_id', $user->id)
            ->whereDate('date_time', today())
            ->with('patient')
            ->orderBy('date_time')
            ->get();
    }

    public function getPendingAlerts(User $user): array
    {
        $pendingRequests = Appointment::where('user_id', $user->id)
            ->where('status', 'requested')
            ->with('patient')
            ->latest('date_time')
            ->get();

        $unconfirmed = Appointment::where('user_id', $user->id)
            ->whereDate('date_time', today())
            ->where('status', 'scheduled')
            ->with('patient')
            ->get();

        $recentConfirmed = Appointment::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->whereNotNull('confirmed_at')
            ->where('confirmed_at', '>=', now()->subDay())
            ->with('patient')
            ->latest('confirmed_at')
            ->get();

        $todayMissed = Appointment::where('user_id', $user->id)
            ->whereDate('date_time', today())
            ->where('status', 'missed')
            ->with('patient')
            ->get();

        return [
            'pending_requests' => $pendingRequests,
            'unconfirmed' => $unconfirmed,
            'recent_confirmed' => $recentConfirmed,
            'today_missed' => $todayMissed,
        ];
    }

    public function getTotalPatients(User $user): int
    {
        return Patient::where('user_id', $user->id)->count();
    }
}
