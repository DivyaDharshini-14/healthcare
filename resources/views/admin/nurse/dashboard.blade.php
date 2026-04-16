@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Nurse Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Assigned Patients</h3>
            <p id="assignedPatients" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Occupied Beds</h3>
            <p id="occupiedBeds" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Emergency Alerts</h3>
            <p id="emergencyAlerts" class="text-2xl font-bold">—</p>
        </div>
    </div>
</div>
<script src="{{ asset('novena/js/nurse-dashboard.js') }}"></script>
@endsection
