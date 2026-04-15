<?php

namespace Tests\Feature;

use App\Jobs\SendAppointmentReminder;
use App\Jobs\SendConfirmationNotification;
use App\Mail\AppointmentConfirmationMail;
use App\Mail\AppointmentReminderMail;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmation_job_sends_email_and_whatsapp_and_marks_as_sent(): void
    {
        config()->set('services.whatsapp.driver', 'meta_cloud');
        config()->set('services.whatsapp.token', 'test-token');
        config()->set('services.whatsapp.phone_number_id', '123456');
        config()->set('services.whatsapp.templates.confirmation', 'appointment_confirmation');

        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.123']]], 200),
        ]);
        Mail::fake();

        $user = User::factory()->create([
            'clinic_name' => 'Clinica Central',
            'notify_by_email' => true,
            'notify_by_whatsapp' => true,
        ]);

        $patient = Patient::factory()->create([
            'user_id' => $user->id,
            'email' => 'paciente@example.com',
            'phone' => '(11) 99999-1111',
        ]);

        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'status' => 'scheduled',
            'confirmation_sent' => false,
        ]);

        app(SendConfirmationNotification::class, ['appointment' => $appointment])->handle(app(\App\Services\Notifications\AppointmentNotificationService::class));

        Mail::assertSent(AppointmentConfirmationMail::class, fn ($mail) => $mail->hasTo('paciente@example.com'));
        Http::assertSent(fn ($request) => str_contains($request->url(), '/123456/messages'));
        $this->assertTrue($appointment->fresh()->confirmation_sent);
        $this->assertEquals(1, $appointment->fresh()->confirmation_attempts);
    }

    public function test_reminder_job_skips_marking_when_no_channel_is_available(): void
    {
        Mail::fake();
        Http::fake();

        $user = User::factory()->create([
            'notify_by_email' => false,
            'notify_by_whatsapp' => false,
        ]);

        $patient = Patient::factory()->create([
            'user_id' => $user->id,
            'email' => null,
            'phone' => null,
        ]);

        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'status' => 'scheduled',
            'reminder_sent' => false,
            'date_time' => now()->addDay(),
        ]);

        app(SendAppointmentReminder::class, ['appointment' => $appointment])->handle(app(\App\Services\Notifications\AppointmentNotificationService::class));

        Mail::assertNothingSent();
        Http::assertNothingSent();
        $this->assertFalse($appointment->fresh()->reminder_sent);
    }

    public function test_reminder_job_sends_email_when_configured(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'clinic_name' => 'Clinica Central',
            'notify_by_email' => true,
            'notify_by_whatsapp' => false,
        ]);

        $patient = Patient::factory()->create([
            'user_id' => $user->id,
            'email' => 'paciente@example.com',
        ]);

        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'status' => 'scheduled',
            'reminder_sent' => false,
            'date_time' => now()->addDay(),
        ]);

        app(SendAppointmentReminder::class, ['appointment' => $appointment])->handle(app(\App\Services\Notifications\AppointmentNotificationService::class));

        Mail::assertSent(AppointmentReminderMail::class, fn ($mail) => $mail->hasTo('paciente@example.com'));
        $this->assertTrue($appointment->fresh()->reminder_sent);
    }
}
