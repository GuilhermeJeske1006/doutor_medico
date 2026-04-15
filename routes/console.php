<?php

use App\Jobs\SendAppointmentReminder;
use App\Models\Appointment;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every hour, dispatch reminders for appointments in 24h
Schedule::call(function () {
    $tomorrow = now()->addDay();
    $start = $tomorrow->copy()->subMinutes(30);
    $end   = $tomorrow->copy()->addMinutes(30);

    Appointment::whereBetween('date_time', [$start, $end])
        ->where('reminder_sent', false)
        ->whereNotIn('status', ['missed', 'attended', 'negotiating'])
        ->with('user')
        ->get()
        ->each(function (Appointment $appointment) {
            if ($appointment->user->auto_reminder) {
                SendAppointmentReminder::dispatch($appointment);
            }
        });
})->hourly()->name('send-24h-reminders');
