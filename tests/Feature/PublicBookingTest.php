<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_booking_page_is_available_when_enabled(): void
    {
        $user = User::factory()->create([
            'clinic_name' => 'Clinica Central',
            'public_booking_slug' => 'clinica-central',
            'public_booking_enabled' => true,
        ]);

        $response = $this->get(route('public.booking.show', $user->public_booking_slug));

        $response->assertOk();
        $response->assertSee('Solicitar consulta');
    }

    public function test_public_booking_creates_patient_and_appointment(): void
    {
        $user = User::factory()->create([
            'public_booking_slug' => 'dr-silva',
            'public_booking_enabled' => true,
        ]);

        $response = $this->post(route('public.booking.store', $user->public_booking_slug), [
            'name' => 'Maria Souza',
            'phone' => '(11) 99999-0000',
            'email' => 'maria@example.com',
            'birth_date' => '1990-05-10',
            'date_time' => now()->addDays(2)->setHour(10)->setMinute(0)->format('Y-m-d H:i:s'),
            'notes' => 'Prefere atendimento no período da manhã.',
        ]);

        $response->assertOk();
        $response->assertSee('Pedido enviado com sucesso');

        $this->assertDatabaseHas('patients', [
            'user_id' => $user->id,
            'name' => 'Maria Souza',
            'phone' => '(11) 99999-0000',
        ]);

        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'status' => 'requested',
        ]);

        $this->assertNotNull(Appointment::first()?->confirmation_token);
    }

    public function test_public_booking_is_blocked_when_disabled(): void
    {
        $user = User::factory()->create([
            'public_booking_slug' => 'clinica-bloqueada',
            'public_booking_enabled' => false,
        ]);

        $this->get(route('public.booking.show', $user->public_booking_slug))
            ->assertNotFound();
    }
}
