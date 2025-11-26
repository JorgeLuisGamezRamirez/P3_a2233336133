<?php

/**
 * Ejemplos de uso de las relaciones en los modelos
 * 
 * Este archivo muestra cómo usar las relaciones que hemos creado
 * en los modelos del sistema de citas médicas.
 */

use App\Models\Specialty;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;

// ========================================
// EJEMPLOS DE CREACIÓN DE REGISTROS
// ========================================

// Crear una especialidad
$specialty = Specialty::create([
    'name' => 'Cardiología',
    'description' => 'Especialidad médica que se dedica al estudio, diagnóstico y tratamiento de las enfermedades del corazón'
]);

// Crear un doctor asociado a la especialidad
$doctor = Doctor::create([
    'name' => 'Juan',
    'lastname' => 'Pérez',
    'phone' => '+52 55 1234 5678',
    'specialty_id' => $specialty->id
]);

// Crear un paciente
$patient = Patient::create([
    'name' => 'María',
    'lastname' => 'García',
    'phone' => '+52 55 8765 4321',
    'email' => 'maria.garcia@email.com',
    'date_of_birth' => '1990-05-15'
]);

// Crear una cita
$appointment = Appointment::create([
    'patient_id' => $patient->id,
    'doctor_id' => $doctor->id,
    'scheduled_at' => '2024-01-15 10:00:00',
    'status' => 'pending',
    'notes' => 'Revisión de rutina'
]);

// ========================================
// EJEMPLOS DE USO DE RELACIONES
// ========================================

// 1. Obtener todos los doctores de una especialidad
$cardiologia = Specialty::where('name', 'Cardiología')->first();
$doctores = $cardiologia->doctors; // Relación hasMany

// 2. Obtener la especialidad de un doctor
$doctor = Doctor::find(1);
$especialidad = $doctor->specialty; // Relación belongsTo

// 3. Obtener todas las citas de un paciente
$patient = Patient::find(1);
$citas = $patient->appointments; // Relación hasMany

// 4. Obtener todas las citas de un doctor
$doctor = Doctor::find(1);
$citas = $doctor->appointments; // Relación hasMany

// 5. Obtener el paciente y doctor de una cita
$appointment = Appointment::find(1);
$paciente = $appointment->patient; // Relación belongsTo
$doctor = $appointment->doctor; // Relación belongsTo

// ========================================
// EJEMPLOS CON EAGER LOADING
// ========================================

// Cargar doctores con sus especialidades
$doctores = Doctor::with('specialty')->get();

// Cargar citas con paciente y doctor (y especialidad del doctor)
$citas = Appointment::with(['patient', 'doctor.specialty'])->get();

// Cargar especialidades con sus doctores y las citas de cada doctor
$especialidades = Specialty::with('doctors.appointments')->get();

// ========================================
// EJEMPLOS DE CONSULTAS AVANZADAS
// ========================================

// Buscar citas pendientes de un doctor específico
$citasPendientes = Appointment::where('doctor_id', 1)
    ->where('status', 'pending')
    ->with(['patient'])
    ->get();

// Buscar pacientes que tienen citas con doctores de cardiología
$pacientesCardiologia = Patient::whereHas('appointments.doctor.specialty', function ($query) {
    $query->where('name', 'Cardiología');
})->get();

// Contar citas por estado para un doctor
$doctor = Doctor::find(1);
$estadisticasCitas = $doctor->appointments()
    ->selectRaw('status, count(*) as total')
    ->groupBy('status')
    ->get();

// ========================================
// EJEMPLOS CON SOFT DELETES
// ========================================

// Eliminar un doctor (soft delete)
$doctor = Doctor::find(1);
$doctor->delete(); // Se marca como eliminado, no se borra físicamente

// Recuperar doctores eliminados
$doctoresEliminados = Doctor::onlyTrashed()->get();

// Restaurar un doctor eliminado
$doctor = Doctor::onlyTrashed()->find(1);
$doctor->restore();

// Buscar incluyendo eliminados
$todosDoctores = Doctor::withTrashed()->get();