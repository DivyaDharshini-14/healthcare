@php
    $currentRoute = request()->route()->getName() ?? '';
    $currentPath = request()->path();
    $isLoggedIn = session('api_token');
    
    $isActive = function($route, $path = null) use ($currentRoute, $currentPath) {
        if ($path) {
            return $currentPath === $path || str_starts_with($currentPath, $path);
        }
        return $currentRoute === $route || str_starts_with($currentRoute, $route);
    };
@endphp

<nav class="navbar navbar-expand-lg navigation" id="navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
            <img src="{{ asset('storage/images/Black Modern Circle Business Initials Video Logo.png') }}" alt="DS Health care Logo" class="img-fluid" style="max-height: 50px;">
            <span class="ml-2 font-weight-bold" style="color: #333; font-size: 1.1rem;">DS Health care</span>
        </a>

        <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarmain" aria-controls="navbarmain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="icofont-navigation-menu"></span>
        </button>
  
        <div class="collapse navbar-collapse" id="navbarmain">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item {{ $isActive('landing') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('landing') }}">Home</a>
                </li>
                <li class="nav-item {{ $isActive('pages.show', 'about') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('pages.show', 'about') }}">About</a>
                </li>
                <li class="nav-item {{ $isActive('services.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('services.index') }}">Services</a>
                </li>

                <li class="nav-item dropdown {{ $isActive('pages.show', 'department') ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle" href="{{ route('pages.show', 'department') }}" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Department <i class="icofont-thin-down"></i></a>
                    <ul class="dropdown-menu" aria-labelledby="dropdown02">
                        <li><a class="dropdown-item" href="{{ route('pages.show', 'department') }}">Departments</a></li>
                        <li><a class="dropdown-item" href="{{ route('services.show', 'department-single') }}">Department Single</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown {{ $isActive('pages.show', 'doctor') ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle" href="{{ route('pages.show', 'doctor') }}" id="dropdown03" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Doctors <i class="icofont-thin-down"></i></a>
                    <ul class="dropdown-menu" aria-labelledby="dropdown03">
                        <li><a class="dropdown-item" href="{{ route('pages.show', 'doctor') }}">Doctors</a></li>
                        <li><a class="dropdown-item" href="{{ route('services.show', 'doctor-single') }}">Doctor Single</a></li>
                        <li><a class="dropdown-item" href="{{ route('appointments.book') }}">Appoinment</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown {{ $isActive('blog.index') ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle" href="{{ route('blog.index') }}" id="dropdown05" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Blog <i class="icofont-thin-down"></i></a>
                    <ul class="dropdown-menu" aria-labelledby="dropdown05">
                        <li><a class="dropdown-item" href="{{ route('blog.index') }}">Blog with Sidebar</a></li>
                        @php
                            try {
                                $firstPost = \App\Models\Post::where('status', 'published')->first();
                            } catch (\Exception $e) {
                                $firstPost = null;
                            }
                        @endphp
                        @if($firstPost)
                            <li><a class="dropdown-item" href="{{ route('blog.show', $firstPost) }}">Blog Single</a></li>
                        @else
                            <li><a class="dropdown-item" href="{{ route('blog.index') }}">Blog Single</a></li>
                        @endif
                    </ul>
                </li>
                <li class="nav-item {{ $isActive('pages.show', 'contact') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('pages.show', 'contact') }}">Contact</a>
                </li>
                @if($isLoggedIn)
                    @php
                        $userData = session('user', []);
                        $role = data_get($userData, 'role') ?? (data_get($userData, 'roles') ? data_get($userData, 'roles.0') : null);
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @if($role === 'admin')
                        <li class="nav-item dropdown {{ $isActive('admin.') ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle" href="{{ route('admin.dashboard') }}" id="dropdownAdmin" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Admin <i class="icofont-thin-down"></i></a>
                            <ul class="dropdown-menu" aria-labelledby="dropdownAdmin">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.departments.index') }}">Departments</a></li>
                            </ul>
                        </li>
                    @endif
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline-block">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link p-0 border-0 text-left" style="background: none; color: inherit; text-decoration: none; cursor: pointer;">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
