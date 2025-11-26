<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialty;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use Carbon\Carbon;

class MedicalSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear especialidades
        $specialties = [
            [
                'name' => 'Cardiología',
                'description' => 'Especialidad médica que se dedica al estudio, diagnóstico y tratamiento de las enfermedades del corazón y del sistema circulatorio.'
            ],
            [
                'name' => 'Dermatología',
                'description' => 'Especialidad médica que se encarga del estudio de la estructura y función de la piel, así como de las enfermedades que la afectan.'
            ],
            [
                'name' => 'Pediatría',
                'description' => 'Especialidad médica que estudia al niño y sus enfermedades desde el momento del nacimiento hasta la adolescencia.'
            ],
            [
                'name' => 'Neurología',
                'description' => 'Especialidad médica que trata los trastornos del sistema nervioso central, periférico y autónomo.'
            ],
            [
                'name' => 'Ginecología',
                'description' => 'Especialidad médica que se ocupa de todo lo relacionado con el aparato reproductor femenino.'
            ]
        ];

        foreach ($specialties as $specialty) {
            Specialty::create($specialty);
        }

        // Crear doctores
        $doctors = [
            ['name' => 'Juan', 'lastname' => 'Pérez González', 'phone' => '+52 55 1234 5678', 'specialty_id' => 1],
            ['name' => 'María', 'lastname' => 'López Martínez', 'phone' => '+52 55 2345 6789', 'specialty_id' => 1],
            ['name' => 'Carlos', 'lastname' => 'Rodríguez Silva', 'phone' => '+52 55 3456 7890', 'specialty_id' => 2],
            ['name' => 'Ana', 'lastname' => 'García Hernández', 'phone' => '+52 55 4567 8901', 'specialty_id' => 3],
            ['name' => 'Luis', 'lastname' => 'Martínez Jiménez', 'phone' => '+52 55 5678 9012', 'specialty_id' => 4],
            ['name' => 'Carmen', 'lastname' => 'Fernández Torres', 'phone' => '+52 55 6789 0123', 'specialty_id' => 5],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }

        // Crear pacientes
        $patients = [
            [
                'name' => 'Pedro',
                'lastname' => 'Sánchez Ruiz',
                'phone' => '+52 55 1111 2222',
                'email' => 'pedro.sanchez@email.com',
                'date_of_birth' => '1985-03-15'
            ],
            [
                'name' => 'Lucía',
                'lastname' => 'Morales Castro',
                'phone' => '+52 55 3333 4444',
                'email' => 'lucia.morales@email.com',
                'date_of_birth' => '1992-07-22'
            ],
            [
                'name' => 'Roberto',
                'lastname' => 'Vega Mendoza',
                'phone' => '+52 55 5555 6666',
                'email' => 'roberto.vega@email.com',
                'date_of_birth' => '1978-11-08'
            ],
            [
                'name' => 'Sofia',
                'lastname' => 'Herrera Ramírez',
                'phone' => '+52 55 7777 8888',
                'email' => 'sofia.herrera@email.com',
                'date_of_birth' => '1988-01-30'
            ],
            [
                'name' => 'Diego',
                'lastname' => 'Castillo Vargas',
                'phone' => '+52 55 9999 0000',
                'email' => 'diego.castillo@email.com',
                'date_of_birth' => '1995-09-12'
            ],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }

        // Crear citas
        $appointments = [
            [
                'patient_id' => 1,
                'doctor_id' => 1,
                'scheduled_at' => Carbon::now()->addDays(1)->setTime(9, 0),
                'status' => 'confirmed',
                'notes' => 'Revisión de rutina - Control de presión arterial'
            ],
            [
                'patient_id' => 2,
                'doctor_id' => 3,
                'scheduled_at' => Carbon::now()->addDays(2)->setTime(10, 30),
                'status' => 'pending',
                'notes' => 'Consulta por irritación en la piel'
            ],
            [
                'patient_id' => 3,
                'doctor_id' => 2,
                'scheduled_at' => Carbon::now()->addDays(3)->setTime(14, 0),
                'status' => 'confirmed',
                'notes' => 'Seguimiento post-operatorio'
            ],
            [
                'patient_id' => 4,
                'doctor_id' => 4,
                'scheduled_at' => Carbon::now()->addDays(4)->setTime(11, 15),
                'status' => 'pending',
                'notes' => 'Dolor de cabeza persistente'
            ],
            [
                'patient_id' => 5,
                'doctor_id' => 6,
                'scheduled_at' => Carbon::now()->addDays(5)->setTime(16, 30),
                'status' => 'confirmed',
                'notes' => 'Consulta ginecológica de rutina'
            ],
            [
                'patient_id' => 1,
                'doctor_id' => 5,
                'scheduled_at' => Carbon::now()->subDays(2)->setTime(9, 30),
                'status' => 'completed',
                'notes' => 'Evaluación neurológica completada exitosamente'
            ],
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }
    }
}
