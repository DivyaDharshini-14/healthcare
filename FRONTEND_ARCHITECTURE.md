Perfect 👌 Divi — since in your Healthcare Laravel project:

* ✅ Admin Dashboard → already completed
* ❌ Exclude → **Admin & Doctor**
* ✅ You want → **Role-based dashboards (Blade files)**
* ✅ Frontend only (Blade + Tailwind ready)
* ✅ API-ready (separate backend port compatible)

I’ll give you:

✔ Nurse
✔ Lab
✔ Pharmacy
✔ Receptionist
✔ Accountant
✔ Role-based Blade layout structure
✔ Clean reusable architecture (interview-ready)

---

# 🏗️ Recommended Blade Structure

```
resources/views/
│
├── layouts/
│     └── role-dashboard.blade.php
│
├── nurse/dashboard.blade.php
├── lab/dashboard.blade.php
├── pharmacy/dashboard.blade.php
├── receptionist/dashboard.blade.php
├── accountant/dashboard.blade.php
```

---

# 1️⃣ Common Role Layout (Reusable)

## 📄 `layouts/role-dashboard.blade.php`

```blade
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 @yield('sidebar-color') text-white p-5">
        <h2 class="text-xl font-bold mb-6">@yield('role-name')</h2>
        <ul class="space-y-4">
            @yield('sidebar-menu')
        </ul>
    </div>

    <!-- Content -->
    <div class="flex-1 p-6">
        <h1 class="text-2xl font-bold mb-6">@yield('page-heading')</h1>

        @yield('content')

    </div>

</div>

<script>
    const API = "http://localhost:8000/api";
</script>

@yield('scripts')

</body>
</html>
```

---

# 2️⃣ 👩‍⚕️ Nurse Dashboard

## 📄 `nurse/dashboard.blade.php`

```blade
@extends('layouts.role-dashboard')

@section('title', 'Nurse Dashboard')
@section('role-name', 'Nurse Panel')
@section('sidebar-color', 'bg-green-800')
@section('page-heading', 'Nurse Dashboard')

@section('sidebar-menu')
<li>Dashboard</li>
<li>Assigned Patients</li>
<li>Bed Management</li>
<li>Emergency Alerts</li>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <h3>Assigned Patients</h3>
        <p id="assignedPatients" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Occupied Beds</h3>
        <p id="occupiedBeds" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Emergency Alerts</h3>
        <p id="emergencyAlerts" class="text-2xl font-bold">0</p>
    </div>

</div>
@endsection
```

---

# 3️⃣ 🧪 Lab Dashboard

## 📄 `lab/dashboard.blade.php`

```blade
@extends('layouts.role-dashboard')

@section('title', 'Lab Dashboard')
@section('role-name', 'Lab Panel')
@section('sidebar-color', 'bg-purple-800')
@section('page-heading', 'Lab Dashboard')

@section('sidebar-menu')
<li>Dashboard</li>
<li>Pending Tests</li>
<li>Completed Reports</li>
<li>Test Requests</li>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <h3>Pending Tests</h3>
        <p id="pendingTests" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Completed Today</h3>
        <p id="completedTests" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Delayed Reports</h3>
        <p id="delayedReports" class="text-2xl font-bold">0</p>
    </div>

</div>
@endsection
```

---

# 4️⃣ 💊 Pharmacy Dashboard

## 📄 `pharmacy/dashboard.blade.php`

```blade
@extends('layouts.role-dashboard')

@section('title', 'Pharmacy Dashboard')
@section('role-name', 'Pharmacy Panel')
@section('sidebar-color', 'bg-yellow-700')
@section('page-heading', 'Pharmacy Dashboard')

@section('sidebar-menu')
<li>Dashboard</li>
<li>Prescriptions</li>
<li>Inventory</li>
<li>Suppliers</li>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <h3>Prescriptions Today</h3>
        <p id="prescriptionsToday" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Low Stock</h3>
        <p id="lowStock" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Out of Stock</h3>
        <p id="outOfStock" class="text-2xl font-bold">0</p>
    </div>

</div>
@endsection
```

---

# 5️⃣ 🧾 Receptionist Dashboard

## 📄 `receptionist/dashboard.blade.php`

```blade
@extends('layouts.role-dashboard')

@section('title', 'Reception Dashboard')
@section('role-name', 'Reception Panel')
@section('sidebar-color', 'bg-indigo-800')
@section('page-heading', 'Reception Dashboard')

@section('sidebar-menu')
<li>Dashboard</li>
<li>Book Appointment</li>
<li>Register Patient</li>
<li>Billing</li>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <h3>Today Appointments</h3>
        <p id="todayAppointments" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Walk-ins</h3>
        <p id="walkIns" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Cancelled</h3>
        <p id="cancelled" class="text-2xl font-bold">0</p>
    </div>

</div>
@endsection
```

---

# 6️⃣ 💳 Accountant Dashboard

## 📄 `accountant/dashboard.blade.php`

```blade
@extends('layouts.role-dashboard')

@section('title', 'Accounts Dashboard')
@section('role-name', 'Accounts Panel')
@section('sidebar-color', 'bg-red-800')
@section('page-heading', 'Accounts Dashboard')

@section('sidebar-menu')
<li>Dashboard</li>
<li>Payments</li>
<li>Insurance Claims</li>
<li>Financial Reports</li>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <h3>Today Revenue</h3>
        <p id="todayRevenue" class="text-2xl font-bold">₹0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Pending Payments</h3>
        <p id="pendingPayments" class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3>Insurance Claims</h3>
        <p id="insuranceClaims" class="text-2xl font-bold">0</p>
    </div>

</div>
@endsection
```

---

# 🎯 Interview-Level Architecture

You now have:

✔ One reusable layout
✔ Role-based separation
✔ Clean folder structure
✔ API-ready compatible
✔ Easy to scale
✔ Production-ready structure

---

If you want next:

* 🔐 Role-based login auto-redirect
* 🧠 Dynamic sidebar permission (DB driven)
* 📊 Add charts (Chart.js)
* ⚡ Convert into Livewire version

Tell me which one next and I’ll build it properly for your Laravel 11 Healthcare project 🚀


Perfect 👌 Now we are moving like real project architecture.

You said:

* ✅ Frontend & Backend running on **different ports**
* ✅ Backend API already built in PHP + MySQL
* ✅ Admin dashboard completed
* ✅ Now need **frontend dashboards for other roles**
* ✅ Frontend design ready → now integrate with backend

So now we build **Role-Based Dashboards (Frontend Only)**
No backend code here.

---

# 🎯 ROLE-BASED DASHBOARD ARCHITECTURE

Your system roles:

1. 🏥 Admin (Already Done)
2. 👨‍⚕️ Doctor
3. 👩‍⚕️ Nurse
4. 🧪 Lab Technician
5. 💊 Pharmacist
6. 🧾 Receptionist
7. 💳 Accountant

Each role sees **different widgets + different menu**

---

# 1️⃣ 👨‍⚕️ DOCTOR DASHBOARD

![Image](https://cdn.dribbble.com/userupload/27645104/file/original-c40c82283e047b09aa3200b3a35eb1eb.png)

![Image](https://mir-s3-cdn-cf.behance.net/project_modules/1400_webp/a5e6bc133609243.61c1b8414b12a.png)

![Image](https://cdn.dribbble.com/userupload/43285939/file/still-8ea829da4d4192cddc229810e1a1830c.png?format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/28140342/file/original-f587b1abe3442685a8fa26a607e98616.jpg?format=webp\&resize=400x300\&vertical=center)

## 🎯 Doctor Sees:

### KPI Widgets

* Today Appointments
* Total Assigned Patients
* Pending Lab Reports
* Completed Consultations (Today)

---

## 📂 Menu Structure

### 🏠 Dashboard

* Today’s schedule
* Quick stats

### 📅 My Appointments

* Today
* Upcoming
* Completed

### 🧑‍🤝‍🧑 My Patients

* Patient list
* View medical history
* Add consultation notes

### 🧪 Lab Reports

* Pending reports
* View results

### 💊 Prescriptions

* Create prescription
* View past prescriptions

---

## 🔌 Frontend API Calls

```
GET /api/doctor/dashboard?doctor_id=1
GET /api/doctor/appointments?doctor_id=1
GET /api/doctor/patients?doctor_id=1
```

---

# 2️⃣ 👩‍⚕️ NURSE DASHBOARD

![Image](https://cdn.dribbble.com/userupload/10948455/file/original-179576b7f6a5987ba1b8f9cba28593d1.jpg?resize=400x0)

![Image](https://www.slideteam.net/media/catalog/product/cache/1280x720/d/e/design_and_implement_hospital_dashboard_for_managing_patient_capacity_and_beds_slide01.jpg)

![Image](https://cdn.dribbble.com/userupload/31334067/file/still-6424ab66e3ab6cf417dd9e5e89850d2b.png)

![Image](https://cdn.dribbble.com/userupload/9512099/file/original-929e5d934c117bf12e3fa654f43f6f5a.jpg?resize=752x\&vertical=center)

## 🎯 Nurse Sees:

### KPI Widgets

* Assigned Patients
* Bed Occupancy
* Pending Vitals
* Emergency Alerts

---

## 📂 Menu Structure

### 🏠 Dashboard

* Patient vitals overview

### 🛏 Bed Management

* Bed occupancy
* Assigned beds

### 🧑 Patients

* Inpatients list
* Update vitals

### 🚨 Emergency Alerts

* Critical patients

---

## 🔌 API Calls

```
GET /api/nurse/dashboard
GET /api/nurse/patients
GET /api/beds/status
```

---

# 3️⃣ 🧪 LAB TECH DASHBOARD

![Image](https://cdn.dribbble.com/userupload/45277858/file/97a4d0b3c167538a1d80defaf6840971.png?crop=0x0-3939x2954\&format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/16514951/file/original-d95fd85902b6934b4cb4a7fa7cdc5790.png?format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/46212755/file/6e18e4801fe3e9a81573482b4347ea57.jpg?format=webp\&resize=400x300\&vertical=center)

![Image](https://www.sourcecodester.com/sites/default/files/images/mayuri_k/managetest.JPG)

## 🎯 Lab Tech Sees:

### KPI Widgets

* Pending Tests
* Completed Today
* Delayed Reports

---

## 📂 Menu

### 🏠 Dashboard

* Pending workload

### 🧾 Lab Orders

* New orders
* In progress
* Completed

### 📄 Upload Reports

* Attach report file

---

## 🔌 API

```
GET /api/lab/dashboard
GET /api/lab/orders
POST /api/lab/upload-report
```

---

# 4️⃣ 💊 PHARMACIST DASHBOARD

![Image](https://s3-alpha.figma.com/hub/file/1670169094/9eac3a65-6056-47c6-9156-53899dcd3f68-cover.png)

![Image](https://cdn.dribbble.com/userupload/44340813/file/0a23c4e644b33e0c032b853c0f6d98e4.png?resize=752x\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/8399128/file/original-3e5ce0787c5e22b1b3fa91e3327eb77a.png?format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/5056050/file/original-40f074c74cac596be1cb6a05cc89fe21.png?format=webp\&resize=400x300\&vertical=center)

## 🎯 Pharmacist Sees:

### KPI

* Prescriptions Today
* Low Stock Items
* Out of Stock

---

## 📂 Menu

### 🏠 Dashboard

### 📜 Prescriptions

* Pending
* Dispensed

### 📦 Inventory

* Medicine list
* Stock level
* Low stock alerts

---

## 🔌 API

```
GET /api/pharmacy/dashboard
GET /api/pharmacy/prescriptions
GET /api/pharmacy/inventory
```

---

# 5️⃣ 🧾 RECEPTIONIST DASHBOARD

![Image](https://cdn.dribbble.com/userupload/18132871/file/original-8cacf6fbf932d6589524f7354926375f.png?crop=0x0-3201x2401\&format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/15086028/file/original-85d55cbb9cb13e565ee9d5d64ad717c4.png?format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/43660615/file/original-2e510606eaaaf5ac8a168add6565dd07.jpg?resize=752x\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/9496509/file/original-2f20c9e6b0b55260074a592ecafbaca3.png?format=webp\&resize=400x300\&vertical=center)

## 🎯 Receptionist Sees:

### KPI

* Today Appointments
* Walk-in Patients
* Cancelled

---

## 📂 Menu

### 🏠 Dashboard

### 📅 Appointments

* Book
* Reschedule
* Cancel

### 🧑 Register Patient

---

## 🔌 API

```
GET /api/reception/dashboard
POST /api/appointments/book
```

---

# 6️⃣ 💳 ACCOUNTANT DASHBOARD

![Image](https://cdn.dribbble.com/userupload/9512099/file/original-929e5d934c117bf12e3fa654f43f6f5a.jpg?resize=752x\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/46741721/file/5ccb6ac2673ba283511f7f0df1bac2c6.jpg?resize=752x\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/45157178/file/b383e7e7a9ac01d91b8a8dd53ce227dc.png?crop=0x0-3201x2401\&format=webp\&resize=400x300\&vertical=center)

![Image](https://cdn.dribbble.com/userupload/27271811/file/original-172c5571b8bc320fec6a010b26b2a9bc.jpg?resize=400x0)

## 🎯 Accountant Sees:

### KPI

* Today Revenue
* Pending Payments
* Insurance Claims

---

## 📂 Menu

### 🏠 Dashboard

### 💳 Payments

* Pending
* Completed

### 🧾 Invoices

* Generate
* Export PDF

### 📊 Reports

* Revenue monthly
* Doctor earnings

---

## 🔌 API

```
GET /api/account/dashboard
GET /api/payments
```

---

# 🔐 Role-Based Routing (Frontend Logic)

When user logs in:

```js
if(role === 'doctor') redirect('/doctor/dashboard')
if(role === 'nurse') redirect('/nurse/dashboard')
if(role === 'lab') redirect('/lab/dashboard')
if(role === 'pharmacist') redirect('/pharmacy/dashboard')
```

Backend only validates token.

---

# 🌐 Different Port Setup

Frontend → `http://localhost:3000`
Backend → `http://localhost:8000`

Enable CORS in backend:

```php
header("Access-Control-Allow-Origin: http://localhost:3000");
```

---

# 🏆 Interview Gold Explanation

If interviewer asks:

> How do you handle multiple dashboards?

Answer:

> We implemented role-based UI rendering. After authentication, role is stored in token. Frontend loads specific dashboard layout and API endpoints dynamically based on role. Backend validates access using middleware.

🔥 That answer is senior-level.

---

# 🚀 Next Step

Now choose:

1️⃣ Full Auth + Role Permission Flow (Production level)
2️⃣ Appointment End-to-End Workflow (Doctor → Nurse → Lab → Billing)
3️⃣ Billing + Insurance module deep dive
4️⃣ Bed allocation logic with real hospital flow

Reply with number.
