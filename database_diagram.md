# Diagrama de Base de Datos - Sistema de Citas Médicas

## Estructura de Tablas y Relaciones

```
┌─────────────────────┐
│     SPECIALTIES     │
├─────────────────────┤
│ id (PK)            │
│ name (unique)      │
│ description (null) │
│ created_at         │
│ updated_at         │
└─────────────────────┘
           │
           │ 1:N (hasMany)
           ▼
┌─────────────────────┐
│      DOCTORS        │
├─────────────────────┤
│ id (PK)            │
│ name               │
│ lastname           │
│ phone              │
│ specialty_id (FK)  │◄──── belongsTo
│ created_at         │
│ updated_at         │
│ deleted_at         │
└─────────────────────┘
           │
           │ 1:N (hasMany)
           ▼
┌─────────────────────┐      ┌─────────────────────┐
│    APPOINTMENTS     │      │      PATIENTS       │
├─────────────────────┤      ├─────────────────────┤
│ id (PK)            │      │ id (PK)            │
│ patient_id (FK)    │◄─────┤ name               │
│ doctor_id (FK)     │      │ lastname           │
│ scheduled_at       │      │ phone              │
│ status (enum)      │      │ email (unique)     │
│ notes (nullable)   │      │ date_of_birth      │
│ created_at         │      │ created_at         │
│ updated_at         │      │ updated_at         │
│ deleted_at         │      │ deleted_at         │
└─────────────────────┘      └─────────────────────┘
           ▲                            │
           │                            │ 1:N (hasMany)
           └────────────────────────────┘
                 belongsTo
```

## Relaciones

### 1. Specialties → Doctors (1:N)
- Una especialidad puede tener muchos doctores
- Un doctor pertenece a una especialidad
- **FK:** `doctors.specialty_id` → `specialties.id`

### 2. Doctors → Appointments (1:N) 
- Un doctor puede tener muchas citas
- Una cita pertenece a un doctor
- **FK:** `appointments.doctor_id` → `doctors.id`

### 3. Patients → Appointments (1:N)
- Un paciente puede tener muchas citas
- Una cita pertenece a un paciente  
- **FK:** `appointments.patient_id` → `patients.id`

## Características Especiales

### Campos Únicos
- `specialties.name` - Nombre de especialidad único
- `patients.email` - Email de paciente único

### Soft Deletes
- `doctors` - Eliminación suave habilitada
- `patients` - Eliminación suave habilitada  
- `appointments` - Eliminación suave habilitada

### Enums
- `appointments.status`: ['pending', 'confirmed', 'cancelled', 'completed']

### Campos Nullable
- `specialties.description`
- `appointments.notes`

## Comandos para Ejecutar las Migraciones

```bash
# Ejecutar todas las migraciones
php artisan migrate

# Revertir migraciones si es necesario
php artisan migrate:rollback

# Refrescar migraciones (elimina y recrea)
php artisan migrate:fresh
```