@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Receptionist Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Today Appointments</h3>
            <p id="todayAppointments" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Walk-ins</h3>
            <p id="walkIns" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Cancelled</h3>
            <p id="cancelled" class="text-2xl font-bold">—</p>
        </div>
    </div>
</div>
<script src="{{ asset('novena/js/receptionist-dashboard.js') }}"></script>
@endsection
