@extends('layouts.app')

@section('title', 'Dashboard - DS Healthcare')

@section('content')
<section class="page-title bg-1">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <span class="text-white">Dashboard</span>
                    <h1 class="text-capitalize mb-5 text-lg">User Dashboard</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <!-- USER INFO (FROM API) -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 id="userInfo" class="title-color"></h2>
            <button onclick="logout()" class="btn btn-main-2">
                Logout <i class="icofont-logout ml-2"></i>
            </button>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="mb-4 title-color">Quick Actions</h3>
                        <a href="{{ route('appointments.book') }}"
                           class="btn btn-main btn-round-full w-100">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="mb-4 title-color">My Appointments</h3>
                        <div>
                            @if(isset($appointments) && count($appointments) > 0)
                                @foreach($appointments as $appointment)
                                    <div class="border rounded p-3 mb-3">
                                        <p class="mb-2"><strong>Date:</strong> {{ $appointment['date'] ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Time:</strong> {{ $appointment['time'] ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Reason:</strong> {{ $appointment['reason'] ?? $appointment['message'] ?? 'N/A' }}</p>
                                        @if(isset($appointment['status']))
                                            <span class="badge {{ $appointment['status'] === 'confirmed' ? 'badge-success' : 'badge-warning' }}">
                                                {{ ucfirst($appointment['status']) }}
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted">No appointments found.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script src="{{ asset('novena/js/api.js') }}"></script>
<script src="{{ asset('novena/js/auth.js') }}"></script>
@endsection

