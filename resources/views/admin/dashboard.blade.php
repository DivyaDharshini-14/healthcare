@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<section class="section">
    <div class="container">

        <h2 class="mb-4">
            Welcome Admin{{ isset($user['name']) ? ', ' . e($user['name']) : '' }}
        </h2>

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

    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    fetch("http://127.0.0.1:8000/api/admin/dashboard")
        .then(res => res.json())
        .then(res => {

            console.log("API RESPONSE:", res);

            let data = res.data;

            document.getElementById("doctors").innerText = data.doctors;
            document.getElementById("patients").innerText = data.patients;
            document.getElementById("services").innerText = data.services;
            document.getElementById("appointments").innerText = data.appointments;

            document.getElementById("pendingAppointments").innerText = data.pending_appointments;
            document.getElementById("todayAppointments").innerText = data.today_appointments;
            document.getElementById("beds").innerText = data.available_beds;
            document.getElementById("payments").innerText = data.pending_payments;

        })
        .catch(err => console.error(err));

});
</script>
@endsection
