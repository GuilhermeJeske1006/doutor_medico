<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\PreConsultation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo doctor
        $user = User::create([
            'name'                     => 'Dr. Carlos Mendes',
            'email'                    => 'demo@doutormedico.com',
            'password'                 => Hash::make('password'),
            'clinic_name'              => 'Clínica Dr. Carlos Mendes',
            'phone'                    => '(11) 99999-1234',
            'crm'                      => 'CRM/SP 123456',
            'specialty'                => 'Clínica Geral',
            'auto_confirm'             => true,
            'auto_reminder'            => true,
            'confirm_message_template' => 'Olá {nome}! Sua consulta está agendada para {data}. Confirme sua presença: {link}',
        ]);

        $brazilianNames = [
            'Ana Paula Silva', 'João Carlos Oliveira', 'Maria Fernanda Santos',
            'Pedro Henrique Lima', 'Juliana Souza', 'Rafael Alves Costa',
            'Camila Rodrigues', 'Lucas Pereira', 'Fernanda Castro', 'Bruno Martins',
            'Larissa Ferreira', 'Diego Nascimento', 'Isabela Carvalho', 'Thiago Barbosa',
            'Amanda Ribeiro', 'Felipe Gomes', 'Patricia Araujo', 'Gustavo Melo',
            'Carolina Nunes', 'Rodrigo Dias',
        ];

        $patients = [];
        foreach ($brazilianNames as $i => $name) {
            $patients[] = Patient::create([
                'user_id'     => $user->id,
                'name'        => $name,
                'phone'       => '(11) 9' . str_pad(rand(1000, 9999), 4, '0') . '-' . str_pad(rand(1000, 9999), 4, '0'),
                'email'       => Str::slug(explode(' ', $name)[0]) . ($i + 1) . '@email.com',
                'birth_date'  => now()->subYears(rand(20, 65))->subDays(rand(0, 365)),
                'cpf'         => rand(100, 999) . '.' . rand(100, 999) . '.' . rand(100, 999) . '-' . rand(10, 99),
                'lead_source' => collect(['indicacao', 'instagram', 'google', 'facebook', 'whatsapp', 'outro'])->random(),
                'notes'       => collect([null, null, 'Hipertensão controlada', 'Diabético tipo 2', 'Alergia a penicilina', 'Gestante'])->random(),
                'active'      => true,
            ]);
        }

        // Today's appointments (diverse statuses)
        $todayHours = [8, 9, 10, 11, 14, 15, 16, 17];
        $todayStatuses = ['scheduled', 'confirmed', 'attended', 'attended', 'confirmed', 'scheduled', 'missed', 'negotiating'];

        foreach ($todayHours as $idx => $hour) {
            $apt = Appointment::create([
                'user_id'            => $user->id,
                'patient_id'         => $patients[$idx]->id,
                'date_time'          => today()->setHour($hour)->setMinute(0),
                'status'             => $todayStatuses[$idx],
                'confirmation_token' => Str::random(32),
                'price'              => collect([150, 200, 250, 300, 350])->random(),
                'payment_status'     => $todayStatuses[$idx] === 'attended' ? 'paid' : 'pending',
                'reminder_sent'      => true,
                'confirmation_sent'  => true,
                'notes'              => null,
            ]);

            PreConsultation::create([
                'appointment_id' => $apt->id,
                'token'          => Str::random(32),
            ]);
        }

        // Past 30 days appointments (for charts)
        for ($day = 1; $day <= 30; $day++) {
            $count = rand(2, 8);
            for ($a = 0; $a < $count; $a++) {
                $patient = collect($patients)->random();
                $hour = rand(8, 17);
                $status = collect(['attended', 'attended', 'attended', 'missed', 'confirmed'])->random();

                $apt = Appointment::create([
                    'user_id'            => $user->id,
                    'patient_id'         => $patient->id,
                    'date_time'          => today()->subDays($day)->setHour($hour)->setMinute(rand(0, 1) * 30),
                    'status'             => $status,
                    'confirmation_token' => Str::random(32),
                    'price'              => collect([150, 200, 250, 300, 350, 400])->random(),
                    'payment_status'     => $status === 'attended' ? 'paid' : 'pending',
                    'reminder_sent'      => true,
                    'confirmation_sent'  => true,
                ]);

                PreConsultation::create([
                    'appointment_id' => $apt->id,
                    'token'          => Str::random(32),
                    'answers'        => $status === 'attended' ? [
                        'queixa_principal'    => collect(['Dor de cabeça', 'Check-up', 'Pressão alta', 'Diabetes', 'Resfriado'])->random(),
                        'medicamentos'        => collect(['Nenhum', 'Losartana 50mg', 'Metformina 500mg', 'Não sei informar'])->random(),
                        'alergias'            => collect(['Nenhuma', 'Penicilina', 'AAS', 'Dipirona'])->random(),
                    ] : null,
                    'submitted_at'   => $status === 'attended' ? today()->subDays($day)->setHour($hour - 1) : null,
                ]);
            }
        }

        // Future appointments (next 14 days)
        for ($day = 1; $day <= 14; $day++) {
            $count = rand(3, 7);
            for ($a = 0; $a < $count; $a++) {
                $patient = collect($patients)->random();
                $hour = rand(8, 17);
                $status = collect(['scheduled', 'scheduled', 'confirmed', 'confirmed'])->random();

                $apt = Appointment::create([
                    'user_id'            => $user->id,
                    'patient_id'         => $patient->id,
                    'date_time'          => today()->addDays($day)->setHour($hour)->setMinute(rand(0, 1) * 30),
                    'status'             => $status,
                    'confirmation_token' => Str::random(32),
                    'price'              => collect([150, 200, 250, 300, 350, 400])->random(),
                    'payment_status'     => 'pending',
                    'reminder_sent'      => false,
                    'confirmation_sent'  => $status === 'confirmed',
                ]);

                PreConsultation::create([
                    'appointment_id' => $apt->id,
                    'token'          => Str::random(32),
                ]);
            }
        }
    }
}
