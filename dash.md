Perfect 🔥 now we’ll upgrade your UI to a **professional admin panel**
👉 Keeping your **existing theme (Bootstrap + colors)**
👉 No logic change
👉 Only UI enhancement

---

# 🎯 WHAT YOU WILL GET

✔ Fixed header + sidebar
✔ Clean spacing
✔ Active menu highlight
✔ Icons
✔ Better cards UI
✔ Professional layout

---

# 📁 1. UPDATE MAIN LAYOUT (MOST IMPORTANT)

## 📍 File:

```bash
resources/views/layouts/app.blade.php
```

---

## ✅ FULL UPDATED CODE

```blade
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1e3a8a;
            color: white;
            position: fixed;
            padding: 20px;
        }

        .sidebar h4 {
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #cbd5f5;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: #fff;
        }

        .main {
            margin-left: 250px;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .card h3 {
            font-weight: bold;
        }

        .topbar {
            background: white;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h4>DS Healthcare</h4>

    @php
        $user = session('user', []);
        $role = $user['role'] ?? null;
    @endphp

    @if($role === 'admin')

        <a href="/admin/dashboard"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="/admin/users"
           class="{{ request()->is('admin/users') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>

        <a href="/admin/departments"
           class="{{ request()->is('admin/departments') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Departments
        </a>

    @endif

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOP BAR -->
    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">@yield('title')</h5>
        <div>
            <span class="me-3">Admin</span>
            <a href="/logout" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </div>

    @yield('content')

</div>

</body>
</html>
```

---

# 📁 2. UPDATE DASHBOARD UI

## 📍 File:

```bash
resources/views/admin/dashboard.blade.php
```

---

## ✅ IMPROVED UI

Replace cards section with:

```blade
<div class="row g-4">

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="doctors">0</h3>
            <p>Doctors</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="patients">0</h3>
            <p>Patients</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="services">0</h3>
            <p>Departments</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="appointments">0</h3>
            <p>Appointments</p>
        </div>
    </div>

</div>

<div class="row g-4 mt-2">

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="pendingAppointments">0</h3>
            <p>Pending</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="todayAppointments">0</h3>
            <p>Today</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="beds">0</h3>
            <p>Beds</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 shadow-sm text-center">
            <h3 id="payments">0</h3>
            <p>Payments</p>
        </div>
    </div>

</div>
```

---

# 📁 3. UPDATE USERS PAGE UI

## 📍 File:

```bash
resources/views/admin/users.blade.php
```

---

## ✅ IMPROVED UI

Replace form section:

```blade
<div class="card p-4 shadow-sm mb-4">

    <h5 class="mb-3">Create User</h5>

    <div class="row g-2">
        <div class="col-md-3">
            <input id="name" class="form-control" placeholder="Name">
        </div>

        <div class="col-md-3">
            <input id="email" class="form-control" placeholder="Email">
        </div>

        <div class="col-md-2">
            <input id="password" type="password" class="form-control" placeholder="Password">
        </div>

        <div class="col-md-2">
            <select id="role" class="form-control">
                <option value="user">Patient</option>
                <option value="doctor">Doctor</option>
                <option value="nurse">Nurse</option>
                <option value="lab">Lab</option>
                <option value="pharmacist">Pharmacist</option>
                <option value="receptionist">Receptionist</option>
                <option value="accountant">Accountant</option>
            </select>
        </div>

        <div class="col-md-2">
            <button onclick="addUser()" class="btn btn-primary w-100">
                Add
            </button>
        </div>
    </div>

</div>
```

---

# 🎯 FINAL RESULT

Your UI now looks like:

✔ Sidebar fixed
✔ Clean dashboard cards
✔ Professional spacing
✔ Icons + hover effects
✔ Modern admin panel

---

# 🚀 NEXT (REAL PRO FEATURES)

We can now add:

👉 Edit user modal
👉 Role update
👉 Status toggle
👉 Search + pagination
👉 Charts (analytics)

---

👉 Reply:

**"next features"**

We’ll make this **enterprise-level healthcare dashboard 🔥**
