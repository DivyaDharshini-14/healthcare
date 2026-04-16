# Frontend Integration Contract — Backend API (Base)

- Frontend runs at `http://127.0.0.1:8001` (Blade)
- Backend API base is `http://127.0.0.1:8000/api`
- Frontend reads base URL and token from layout:
  - `window.BACKEND_API_URL` set from `config('services.backend.url')`
  - `window.AUTH_TOKEN` set from `session('api_token')`
- Requests include:
  - Header `Authorization: Bearer <token>` when token present
  - `credentials: 'include'` for cookie-based auth compatibility

JavaScript helper (frontend):

```js
// public/novena/js/api.js
const API_BASE_URL = window.BACKEND_API_URL || "http://127.0.0.1:8000/api";

async function apiRequest(endpoint, options = {}) {
  const token = window.AUTH_TOKEN || null;
  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(options.headers || {}),
    },
    credentials: "include",
    ...options,
  });

  const data = await response.json().catch(() => ({}));
  if (!response.ok) throw data;
  return data;
}
```

---

# Departments API — Contract

Base path: `/api/admin/departments`

- GET `/api/admin/departments`
  - Returns either a paginated object `{ data: [...], meta: {...} }` or a plain array `[...]`
  - Frontend supports both shapes
- POST `/api/admin/departments`
  - Body: `{ name: string, description?: string, status: 'active' | 'inactive' }`
  - Returns: `{ status: true, message: string, data: { ...department } }`
- PUT `/api/admin/departments/{id}`
  - Body: `{ name: string, description?: string, status: 'active' | 'inactive' }`
  - Returns: updated department JSON
- DELETE `/api/admin/departments/{id}`
  - Returns: `{ status: true, message: string }` or similar

Validation errors should return JSON with a `message` and optionally `errors` map. Frontend displays `message`.

---

# Backend Base — Models & Controllers

Add these tables.

---

## 1️⃣ doctors table

```bash
php artisan make:model Doctor -m
```

### migration

```php
public function up()
{
    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone');
        $table->foreignId('department_id')->constrained()->cascadeOnDelete();
        $table->string('specialization')->nullable();
        $table->boolean('is_on_duty')->default(false);
        $table->boolean('status')->default(true);
        $table->timestamps();
    });
}
```

---

## 2️⃣ patients table

```bash
php artisan make:model Patient -m
```

```php
public function up()
{
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('phone');
        $table->integer('age');
        $table->string('gender');
        $table->timestamps();
    });
}
```

---

## 3️⃣ staff table

```bash
php artisan make:model Staff -m
```

```php
public function up()
{
    Schema::create('staff', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('role'); // nurse, lab, receptionist
        $table->boolean('status')->default(true);
        $table->timestamps();
    });
}
```

---

## 4️⃣ appointments table

```bash
php artisan make:model Appointment -m
```

```php
public function up()
{
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->date('appointment_date');
        $table->string('status')->default('pending'); // pending, completed
        $table->timestamps();
    });
}
```

---

## 5️⃣ beds table

```bash
php artisan make:model Bed -m
```

```php
public function up()
{
    Schema::create('beds', function (Blueprint $table) {
        $table->id();
        $table->string('room_number');
        $table->boolean('is_available')->default(true);
        $table->timestamps();
    });
}
```

---

## 6️⃣ bills table

```bash
php artisan make:model Bill -m
```

```php
public function up()
{
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->decimal('amount', 10, 2);
        $table->boolean('is_paid')->default(false);
        $table->timestamps();
    });
}
```

---

# Migrations — Run

```bash
php artisan migrate
```

---

# ✅ STEP 2 — MODEL RELATIONSHIPS

---

## Doctor.php

```php
public function department()
{
    return $this->belongsTo(Department::class);
}

public function appointments()
{
    return $this->hasMany(Appointment::class);
}
```

---

## Patient.php

```php
public function appointments()
{
    return $this->hasMany(Appointment::class);
}

public function bills()
{
    return $this->hasMany(Bill::class);
}
```

---

## Appointment.php

```php
public function doctor()
{
    return $this->belongsTo(Doctor::class);
}

public function patient()
{
    return $this->belongsTo(Patient::class);
}
```

---

# Admin Dashboard Controller

```bash
php artisan make:controller Admin/DashboardController
```

---

## DashboardController.php

```php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Bill;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();

        $todayAppointments = Appointment::whereDate('appointment_date', Carbon::today())->count();

        $doctorsOnDuty = Doctor::where('is_on_duty', true)->count();

        $availableBeds = Bed::where('is_available', true)->count();

        $pendingPayments = Bill::where('is_paid', false)->count();

        $labReportsPending = 0; // Add when lab module ready

        return view('admin.dashboard', compact(
            'totalPatients',
            'todayAppointments',
            'doctorsOnDuty',
            'availableBeds',
            'pendingPayments',
            'labReportsPending'
        ));
    }
}
```

---

# Routes

`routes/web.php`

```php
use App\Http\Controllers\Admin\DashboardController;

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

});
```

---

# Dashboard Blade (Frontend View)

In `resources/views/admin/dashboard.blade.php`

Replace dummy values with:

```blade
<h2>Total Patients: {{ $totalPatients }}</h2>
<h2>Today's Appointments: {{ $todayAppointments }}</h2>
<h2>Doctors On Duty: {{ $doctorsOnDuty }}</h2>
<h2>Available Beds: {{ $availableBeds }}</h2>
<h2>Pending Payments: {{ $pendingPayments }}</h2>
<h2>Lab Reports Pending: {{ $labReportsPending }}</h2>
```

---

# Alert System (Simple Version)

Inside DashboardController:

```php
$alerts = [];

if ($availableBeds == 0) {
    $alerts[] = "⚠ No beds available!";
}

if ($pendingPayments > 10) {
    $alerts[] = "⚠ Too many unpaid bills!";
}

if ($doctorsOnDuty == 0) {
    $alerts[] = "⚠ No doctors on duty!";
}
```

Pass `$alerts` to view.

---

# Doctor CRUD Controller

```bash
php artisan make:controller Admin/DoctorController --resource
```

---

## DoctorController Basic Store

```php
public function store(Request $request)
{
    Doctor::create($request->all());

    return redirect()->route('doctors.index')
        ->with('success', 'Doctor created successfully');
}
```

Add:

```php
protected $fillable = [
    'name',
    'email',
    'phone',
    'department_id',
    'specialization',
    'is_on_duty',
    'status'
];
```

---

# Same Structure For

* StaffController
* PatientController
* AppointmentController

All follow:

```
index
create
store
edit
update
destroy
```

---

# What You Now Have

✔ Real Admin Dashboard (Dynamic KPIs)
✔ Doctors Module
✔ Patients Module
✔ Staff Module
✔ Beds Tracking
✔ Billing Tracking
✔ Alert System
✔ Proper Relationships

---

# Next Step Recommendation

Next build:

**Appointment Full Flow (Doctor → Patient → Billing → Bed Allocation)**

This will make your project production-grade.

---

If you want, next I can:

1️⃣ Improve your dashboard UI (card style like screenshot)
2️⃣ Build Role & Permission (Spatie production setup)
3️⃣ Convert everything into Service Layer architecture
4️⃣ Build full hospital workflow diagram

Tell me which direction you want 👇
