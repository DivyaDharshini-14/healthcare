<!DOCTYPE html>
<html lang="zxx">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="description" content="@yield('meta_description', 'Quality healthcare services, diagnostics, wellness and care at DS Healthcare.')">
  <meta name="author" content="DS Healthcare">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'DS Healthcare - Health & Care Medical')</title>

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('novena/images/favicon.ico') }}" />

  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="{{ asset('novena/plugins/bootstrap/css/bootstrap.min.css') }}">
  <!-- Icon Font Css -->
  <link rel="stylesheet" href="{{ asset('novena/plugins/icofont/icofont.min.css') }}">
  <!-- Slick Slider  CSS -->
  <link rel="stylesheet" href="{{ asset('novena/plugins/slick-carousel/slick/slick.css') }}">
  <link rel="stylesheet" href="{{ asset('novena/plugins/slick-carousel/slick/slick-theme.css') }}">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="{{ asset('novena/css/style.css') }}">

  @stack('styles')
</head>

<body id="top">

    {{-- Top header bar --}}
    @include('components.header')

    {{-- Main navigation --}}
    @include('components.nav')

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    <!-- 
    Essential Scripts
    =====================================-->
    
    <!-- Main jQuery -->
    <script src="{{ asset('novena/plugins/jquery/jquery.js') }}"></script>
    <script>
        window.BACKEND_API_URL = "{{ config('services.backend.url', 'http://127.0.0.1:8000/api') }}";
        window.AUTH_TOKEN = "{{ session('api_token') }}";
        if (window.jQuery) {
            window.jQuery.easing = window.jQuery.easing || {};
            window.jQuery.easing.swing = window.jQuery.easing.swing || function(p) { return 0.5 - Math.cos(p * Math.PI)/2; };
        }
    </script>
    <!-- Bootstrap 4.3.2 -->
    <script src="{{ asset('novena/plugins/bootstrap/js/popper.js') }}"></script>
    <script src="{{ asset('novena/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('novena/plugins/counterup/jquery.easing.js') }}"></script>
    <!-- Slick Slider -->
    <script src="{{ asset('novena/plugins/slick-carousel/slick/slick.min.js') }}"></script>
    <!-- Counterup -->
    <script src="{{ asset('novena/plugins/counterup/jquery.waypoints.min.js') }}"></script>
    
    <script src="{{ asset('novena/plugins/shuffle/shuffle.min.js') }}"></script>
    <script src="{{ asset('novena/plugins/counterup/jquery.counterup.min.js') }}"></script>
    <!-- Google Map -->
    <script src="{{ asset('novena/plugins/google-map/map.js') }}"></script>
    
    <script src="{{ asset('novena/js/script.js') }}"></script>
    <script src="{{ asset('novena/js/contact.js') }}"></script>

    {{-- Vite: JS (Alpine etc.) --}}
    @vite('resources/js/app.js')

    {{-- Additional scripts from views --}}
    @stack('scripts')

    {{-- Flash message for appointment success --}}
    @if(session('status'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="fixed bottom-4 right-4 z-50 rounded-lg bg-emerald-600 text-white px-4 py-3 shadow-lg text-sm flex items-center gap-2"
        >
            <i class="icofont-check-circled text-lg"></i>
            <span>{{ session('status') }}</span>
            <button class="ml-2" @click="show = false">
                <i class="icofont-close text-xs"></i>
            </button>
        </div>
    @endif
    @yield('scripts')
</body>
</html>
