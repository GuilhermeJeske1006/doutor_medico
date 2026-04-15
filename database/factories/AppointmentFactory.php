<?php

namespace Database\Factories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'            => 1,
            'patient_id'         => \App\Models\Patient::factory(),
            'date_time'          => $this->faker->dateTimeBetween('-30 days', '+30 days'),
            'status'             => $this->faker->randomElement(['requested', 'scheduled', 'confirmed', 'attended', 'missed', 'negotiating']),
            'notes'              => $this->faker->optional(0.3)->sentence(),
            'confirmation_token' => \Illuminate\Support\Str::random(32),
            'price'              => $this->faker->randomElement([150, 200, 250, 300, 350, 400, 500]),
            'payment_status'     => $this->faker->randomElement(['pending', 'paid']),
            'reminder_sent'      => false,
            'confirmation_sent'  => false,
            'confirmation_attempts' => 0,
        ];
    }

    public function today(): static
    {
        return $this->state(fn () => [
            'date_time' => now()->setTime(
                $this->faker->numberBetween(8, 18),
                $this->faker->randomElement([0, 30]),
                0
            ),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => ['status' => 'scheduled']);
    }

    public function requested(): static
    {
        return $this->state(fn () => ['status' => 'requested']);
    }

    public function confirmed(): static
    {
        return $this->state(fn () => ['status' => 'confirmed']);
    }

    public function attended(): static
    {
        return $this->state(fn () => ['status' => 'attended']);
    }

    public function missed(): static
    {
        return $this->state(fn () => ['status' => 'missed']);
    }
}
