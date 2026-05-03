<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Hospital',
            'email'    => 'admin@hospital.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '012 000 000',
        ]);

        $doctors = [
            ['name'=>'Dr. Sarah Johnson',  'email'=>'sarah@hospital.com', 'specialty'=>'Cardiology'],
            ['name'=>'Dr. Michael Chen',   'email'=>'michael@hospital.com','specialty'=>'Neurology'],
            ['name'=>'Dr. Amara Osei',     'email'=>'amara@hospital.com',  'specialty'=>'Pediatrics'],
            ['name'=>'Dr. James Wilson',   'email'=>'james@hospital.com',  'specialty'=>'Surgery'],
        ];

        $doctorUsers = [];
        foreach ($doctors as $d) {
            $doctorUsers[] = User::create([
                'name'      => $d['name'],
                'email'     => $d['email'],
                'password'  => Hash::make('password'),
                'role'      => 'doctor',
                'specialty' => $d['specialty'],
                'phone'     => '0' . rand(10,99) . ' ' . rand(100,999) . ' ' . rand(100,999),
            ]);
        }

        $patientUsers = [];
        for ($i = 1; $i <= 12; $i++) {
            $patientUsers[] = User::create([
                'name'     => fake()->name(),
                'email'    => "patient{$i}@hospital.com",
                'password' => Hash::make('password'),
                'role'     => 'patient',
                'phone'    => '0' . rand(10,99) . ' ' . rand(100,999) . ' ' . rand(100,999),
                'dob'      => fake()->date('Y-m-d','2000-01-01'),
            ]);
        }

        $statuses = ['pending','confirmed','completed','cancelled'];
        foreach ($patientUsers as $p) {
            $doctor = $doctorUsers[array_rand($doctorUsers)];
            for ($j = 0; $j < rand(1,3); $j++) {
                Appointment::create([
                    'patient_id'       => $p->id,
                    'doctor_id'        => $doctor->id,
                    'appointment_date' => fake()->dateTimeBetween('-30 days','+30 days'),
                    'appointment_time' => fake()->time('H:i'),
                    'reason'           => fake()->sentence(5),
                    'status'           => $statuses[array_rand($statuses)],
                ]);
            }
        }

        $diagnoses = [
            'Common Cold','Hypertension','Diabetes Type 2',
            'Migraine','Back Pain','Allergic Rhinitis','Asthma',
        ];
        foreach ($patientUsers as $p) {
            $doctor = $doctorUsers[array_rand($doctorUsers)];
            MedicalRecord::create([
                'patient_id'   => $p->id,
                'doctor_id'    => $doctor->id,
                'diagnosis'    => $diagnoses[array_rand($diagnoses)],
                'prescription' => fake()->sentence(8),
                'notes'        => fake()->sentence(10),
                'record_date'  => fake()->date('Y-m-d','-5 days'),
            ]);
        }
    }
}