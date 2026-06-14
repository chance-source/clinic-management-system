<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123')]
        );

        $patients = [
            ['name' => 'Aline Uwase', 'phone' => '0788123456'],
            ['name' => 'Jean Mugisha', 'phone' => '0788234567'],
            ['name' => 'Grace Mukamana', 'phone' => '0788345678'],
            ['name' => 'Patrick Niyonzima', 'phone' => '0788456789'],
        ];

        foreach ($patients as $patient) {
            Patient::updateOrCreate(['phone' => $patient['phone']], $patient);
        }

        $doctors = [
            ['name' => 'Dr. Claire Ineza', 'specialization' => 'General Medicine'],
            ['name' => 'Dr. Eric Habimana', 'specialization' => 'Pediatrics'],
            ['name' => 'Dr. Nadia Umutoni', 'specialization' => 'Dermatology'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::updateOrCreate(['name' => $doctor['name']], $doctor);
        }

        $aline = Patient::where('phone', '0788123456')->first();
        $jean = Patient::where('phone', '0788234567')->first();
        $grace = Patient::where('phone', '0788345678')->first();
        $claire = Doctor::where('name', 'Dr. Claire Ineza')->first();
        $eric = Doctor::where('name', 'Dr. Eric Habimana')->first();

        $appointments = [
            [$aline, $claire, today()->toDateString(), '09:00:00', 'Pending'],
            [$jean, $eric, today()->toDateString(), '10:30:00', 'Completed'],
            [$grace, $claire, today()->addDay()->toDateString(), '14:00:00', 'Pending'],
        ];

        foreach ($appointments as [$patient, $doctor, $date, $time, $status]) {
            Appointment::updateOrCreate(
                [
                    'doctor_id' => $doctor->doctor_id,
                    'appointment_date' => $date,
                    'appointment_time' => $time,
                ],
                [
                    'patient_id' => $patient->patient_id,
                    'status' => $status,
                ]
            );
        }
    }
}
