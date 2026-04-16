@extends('layouts.auth')

@section('title', 'Register - DS Healthcare')

@section('content')
<section class="page-title bg-1">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <span class="text-white">Register</span>
                    <h1 class="text-capitalize mb-5 text-lg">Create your account</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        @if(session('success'))
                            <div class="alert alert-success mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        <p class="text-center mb-4">
                            Already have an account? <a href="{{ route('login') }}" class="text-color">Sign in here</a>
                        </p>

                        <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    {{-- Full Name --}}
                    <div class="form-group mb-4">
                        <label>Full Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter your full name"
                            value="{{ old('name') }}"
                            required
                        >
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group mb-4">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group mb-4">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a password"
                            required
                        >
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group mb-4">
                        <label>Confirm Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirm password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-main btn-round-full w-100">
                        CREATE ACCOUNT
                    </button>
                </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
<script src="{{ asset('novena/js/api.js') }}"></script>
<script src="{{ asset('novena/js/register.js') }}"></script>
