# P3_a2233336133 - Sistema de Citas Médicas

## 🏥 Descripción del Proyecto
Asignación 3 de la materia **Desarrollo de Aplicaciones Web I**

Sistema de gestión de citas médicas desarrollado en Laravel con migraciones completas, modelos con relaciones y base de datos estructurada.

## 📋 Características Implementadas

### ✅ Base de Datos Completa
- **4 Tablas principales:** Especialidades, Doctores, Pacientes, Citas
- **Migraciones funcionando:** Todas las tablas creadas correctamente
- **Relaciones:** belongsTo, hasMany implementadas
- **Soft Deletes:** Habilitado donde corresponde
- **Campos únicos:** Email de pacientes, nombres de especialidades

### 🔗 Relaciones del Sistema
1. **Especialidades → Doctores** (1:N)
2. **Doctores → Citas** (1:N)
3. **Pacientes → Citas** (1:N)

### 📊 Estructura de Tablas

#### Specialties
- `id` (PK)
- `name` (unique)
- `description` (nullable)
- `timestamps`

#### Doctors  
- `id` (PK)
- `name`, `lastname`, `phone`
- `specialty_id` (FK)
- `timestamps`, `softDeletes`

#### Patients
- `id` (PK) 
- `name`, `lastname`, `phone`
- `email` (unique)
- `date_of_birth`
- `timestamps`, `softDeletes`

#### Appointments
- `id` (PK)
- `patient_id` (FK), `doctor_id` (FK)
- `scheduled_at` (datetime)
- `status` (enum: pending, confirmed, cancelled, completed)
- `notes` (nullable)
- `timestamps`, `softDeletes`

## 🚀 Instalación y Configuración

```bash
# Clonar repositorio
git clone https://github.com/JorgeLuisGamezRamirez/P3_a2233336133.git

# Instalar dependencias
composer install
npm install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Configurar base de datos en .env
# DB_DATABASE=tu_base_datos
# DB_USERNAME=tu_usuario  
# DB_PASSWORD=tu_password

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (opcional)
php artisan db:seed --class=MedicalSystemSeeder
```

## 📁 Archivos Importantes

### Migraciones
- `database/migrations/2025_11_26_025245_create_specialties_table.php`
- `database/migrations/2025_11_26_025251_create_doctors_table.php`
- `database/migrations/2025_11_26_025258_create_patients_table.php`
- `database/migrations/2025_11_26_025304_create_appointments_table.php`

### Modelos
- `app/Models/Specialty.php`
- `app/Models/Doctor.php`
- `app/Models/Patient.php`
- `app/Models/Appointment.php`

### Documentación
- `database_diagram.md` - Diagrama completo de la base de datos

## 👨‍💻 Autor
**Jorge Luis Gamez Ramirez**  
Matrícula: A2233336133

## 📚 Tecnologías Utilizadas
- **Laravel 11**
- **PHP 8.2+**
- **MySQL/MariaDB**
- **Eloquent ORM**
- **Migrations & Seeders**
