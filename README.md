# Clinic Appointment Management System

Laravel 12 clinic dashboard for a private clinic in Nyarugenge District. The app manages patient appointments, doctor schedules, daily reports, and basic patient/doctor records using MySQL, Blade, custom CSS, and JavaScript.

## Technology

- Laravel 12
- PHP 8.2+
- Composer
- MySQL
- Blade templates
- HTML5, custom CSS3, and plain JavaScript

No Bootstrap, Tailwind CSS, or frontend CSS framework is used. Styles live in `public/css/app.css`.

## Installation

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

Default admin login:

- Username: `admin`
- Password: `admin123`

## Database Setup

The configured database name is `clinic_db`.

The app uses Laravel logic in `app/Providers/AppServiceProvider.php` to run this equivalent SQL before migrations need the database:

```sql
CREATE DATABASE IF NOT EXISTS `clinic_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Make sure MySQL is running and `.env` has credentials that can create databases:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_db
DB_USERNAME=root
DB_PASSWORD=
```

## Main Structure

```text
app/Models/User.php
app/Models/Patient.php
app/Models/Doctor.php
app/Models/Appointment.php
app/Http/Controllers/Auth/LoginController.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/PatientController.php
app/Http/Controllers/DoctorController.php
app/Http/Controllers/AppointmentController.php
app/Http/Controllers/ReportController.php
database/migrations/*create_users_table.php
database/migrations/*create_patients_table.php
database/migrations/*create_doctors_table.php
database/migrations/*create_appointments_table.php
database/seeders/DatabaseSeeder.php
resources/views/layouts/app.blade.php
resources/views/auth/login.blade.php
resources/views/dashboard/index.blade.php
resources/views/patients/*.blade.php
resources/views/doctors/*.blade.php
resources/views/appointments/*.blade.php
resources/views/reports/appointments.blade.php
public/css/app.css
public/js/app.js
routes/web.php
```

## Tables And Relationships

`users`

- `user_id` primary key
- `username` unique
- `password` hashed
- timestamps

`patients`

- `patient_id` primary key
- `name`
- `phone`
- timestamps

`doctors`

- `doctor_id` primary key
- `name`
- `specialization`
- timestamps

`appointments`

- `appointment_id` primary key
- `patient_id` foreign key to `patients.patient_id`
- `doctor_id` foreign key to `doctors.doctor_id`
- `appointment_date`
- `appointment_time`
- `status`: Pending, Completed, Cancelled
- timestamps
- unique key on `doctor_id`, `appointment_date`, `appointment_time`

ERD summary:

```text
patients 1 ---- many appointments many ---- 1 doctors
users authenticate administrators
```

Deleting a patient or doctor cascades to their appointments.

## Seed Data

`php artisan migrate --seed` creates:

- Admin user: `admin` / `admin123`
- Four sample patients
- Three sample doctors
- Three sample appointments

## Features

- Admin login/logout with Laravel session authentication
- Password hashing through Laravel Hash
- Auth-protected dashboard and resource routes
- Dashboard counters for patients, doctors, appointments, and today's appointments
- Patient CRUD with search and pagination
- Doctor CRUD with search and pagination
- Appointment CRUD with duplicate doctor schedule prevention
- Appointment reports for daily, weekly, monthly, yearly, and custom start/end date ranges
- Printable report output using the report page's `Print Report` button
- Responsive sidebar dashboard using CSS Grid and Flexbox

## How To Print Reports

1. Log in as admin.
2. Open `Reports` from the sidebar.
3. Click one report link: `See Daily Report`, `See Weekly Report`, `See Monthly Report`, `See Yearly Report`, or `See Date Range Report`.
4. Enter the matching date, month, year, or starting/ending date.
5. Click `Show Report`.
6. Click `Print Report`.

The print view hides the sidebar, navbar, filter controls, and buttons, leaving only the report title, date period, summary totals, and appointment table.
