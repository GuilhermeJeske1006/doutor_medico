<?php

use App\Jobs\SendAppointmentReminder;
use App\Jobs\SendConfirmationNotification;
use App\Jobs\SendPreConsultationLink;
use App\Models\Appointment;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every hour, dispatch reminders for appointments in 24h
Schedule::call(function () {
    Appointment::query()
        ->where('status', 'scheduled')
        ->whereNull('confirmed_at')
        ->where('date_time', '>', now()->addHours(2))
        ->where(function ($query) {
            $query->whereNull('confirmation_last_sent_at')
                ->orWhere('confirmation_last_sent_at', '<=', now()->subHours(2));
        })
        ->where('confirmation_attempts', '<', 5)
        ->with('user')
        ->get()
        ->each(function (Appointment $appointment) {
            if ($appointment->user->auto_confirm) {
                SendConfirmationNotification::dispatch($appointment);
            }
        });
})->everyTwoHours()->name('resend-pending-confirmations');

Schedule::call(function () {
    $tomorrow = now()->addDay();
    $start = $tomorrow->copy()->subMinutes(30);
    $end   = $tomorrow->copy()->addMinutes(30);

    Appointment::whereBetween('date_time', [$start, $end])
        ->where('reminder_sent', false)
        ->whereNotIn('status', ['requested', 'missed', 'attended', 'negotiating'])
        ->with('user')
        ->get()
        ->each(function (Appointment $appointment) {
            if ($appointment->user->auto_reminder) {
                SendAppointmentReminder::dispatch($appointment);
            }
        });
})->hourly()->name('send-24h-reminders');

Schedule::call(function () {
    $windowStart = now()->addHours(3);
    $windowEnd = now()->addHours(6);

    Appointment::whereBetween('date_time', [$windowStart, $windowEnd])
        ->whereIn('status', ['scheduled', 'confirmed'])
        ->whereNull('pre_consultation_sent_at')
        ->with(['user', 'preConsultation'])
        ->get()
        ->each(function (Appointment $appointment) {
            if ($appointment->user->auto_reminder && $appointment->preConsultation) {
                SendPreConsultationLink::dispatch($appointment);
            }
        });
})->hourly()->name('send-pre-consultation-links');
