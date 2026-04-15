<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'     => 1,
            'name'        => $this->faker->name(),
            'phone'       => $this->faker->numerify('(##) #####-####'),
            'email'       => $this->faker->unique()->safeEmail(),
            'birth_date'  => $this->faker->dateTimeBetween('-70 years', '-18 years'),
            'cpf'         => $this->faker->numerify('###.###.###-##'),
            'lead_source' => $this->faker->randomElement(['indicacao', 'instagram', 'google', 'facebook', 'whatsapp', 'outro']),
            'notes'       => $this->faker->optional(0.4)->sentence(),
            'active'      => true,
        ];
    }
}
