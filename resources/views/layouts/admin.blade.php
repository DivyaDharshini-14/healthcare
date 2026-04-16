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
    @stack('styles')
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
            <form action="/logout" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>

    @yield('content')

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

</body>
</html>
