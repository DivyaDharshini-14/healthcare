@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Doctor Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Today Appointments</h3>
            <p id="todayAppointments" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">My Patients</h3>
            <p id="myPatients" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Pending Lab Reports</h3>
            <p id="pendingReports" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Completed Today</h3>
            <p id="completedToday" class="text-2xl font-bold">—</p>
        </div>
    </div>

    <div class="bg-white shadow p-4 rounded">
        <h2 class="font-bold mb-3">Today's Appointments</h2>
        <table class="min-w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="p-2">Patient</th>
                    <th class="p-2">Time</th>
                    <th class="p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr id="apptLoading"><td class="p-2" colspan="3">Loading…</td></tr>
                <tbody id="apptBody"></tbody>
            </tbody>
        </table>
    </div>
</div>
<script src="{{ asset('novena/js/doctor-dashboard.js') }}"></script>
@endsection
