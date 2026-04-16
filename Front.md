Good question 👌 You created Blade files.
Now you’re asking:

> After creating blade files, what should I do?
> How do I see those pages in browser?

Let’s go step-by-step clearly.

---

# ✅ STEP 1 — Make Sure Routes Are Created

Blade file alone will NOT open.

Laravel needs:

```
Route → Controller → View
```

---

## 🔹 Example: Dashboard

### In `routes/web.php`

```php
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\AdminController;

Route::middleware(['auth.api', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

});
```

---

## 🔹 Controller

`app/Http/Controllers/Admin/AdminController.php`

```php
public function dashboard()
{
    $totalPatients = Patient::count();
    $todayAppointments = Appointment::count();
    $doctorsOnDuty = Doctor::count();
    $availableBeds = Bed::count();
    $pendingPayments = Bill::count();
    $labReportsPending = 0;

    $alerts = [];

    return view('admin.dashboard', compact(
        'totalPatients',
        'todayAppointments',
        'doctorsOnDuty',
        'availableBeds',
        'pendingPayments',
        'labReportsPending',
        'alerts'
    ));
}
```

---

# ✅ STEP 2 — Run Laravel Server

You said you're using separate port.

Run:

```bash
php artisan serve --port=8001
```

You will see:

```
http://127.0.0.1:8001
```

---

# ✅ STEP 3 — Visit URL in Browser

Open:

```
http://127.0.0.1:8001/admin/dashboard
```

If using auth middleware → login first.

---

# ✅ STEP 4 — Doctors Page Route

Add in `web.php`:

```php
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\StaffController;
```

Now you can visit:

```
http://127.0.0.1:8001/doctors
```

Under admin prefix:

```php
Route::middleware(['auth.api', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('doctors', DoctorController::class);
        Route::resource('patients', PatientController::class);
        Route::resource('staff', StaffController::class);
    });
```

URLs:

```
http://127.0.0.1:8001/admin/doctors
http://127.0.0.1:8001/admin/patients
http://127.0.0.1:8001/admin/staff
```

---

# ✅ STEP 5 — Check If Routes Exist

Run:

```bash
php artisan route:list
```

You should see:

```
GET  admin/dashboard
GET  admin/doctors
POST admin/doctors
GET  admin/patients
POST admin/patients
GET  admin/staff
POST admin/staff
...
```

If route is not there → page won’t open.

---

# 🚨 If Page Shows 404

Check:

1. Route exists?
2. Controller exists?
3. Blade file name correct?
4. Folder path correct?

Blade path must match:

```
resources/views/admin/dashboard.blade.php
```

And in controller:

```php
return view('admin.dashboard');
```

---

# 🎯 FULL FLOW TO SEE PAGE

```
Browser
   ↓
Route (web.php)
   ↓
Controller
   ↓
return view()
   ↓
Blade file
   ↓
HTML rendered
```

---

# ✅ AFTER YOU SEE PAGES — NEXT STEP

Once pages are visible, you can:

1️⃣ Add pagination
2️⃣ Add search filters
3️⃣ Add AJAX delete
4️⃣ Add charts
5️⃣ Add role-based access
6️⃣ Add real hospital workflow

---

Now tell me:

Are you getting:

* 404 error?
* Blank page?
* Middleware login issue?
* Or page showing correctly?

Tell me what you're seeing on browser 👇
