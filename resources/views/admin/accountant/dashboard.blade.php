@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Accountant Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Today Revenue</h3>
            <p id="todayRevenue" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Pending Payments</h3>
            <p id="pendingPayments" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Insurance Claims</h3>
            <p id="insuranceClaims" class="text-2xl font-bold">—</p>
        </div>
    </div>
</div>
<script src="{{ asset('novena/js/accountant-dashboard.js') }}"></script>
@endsection
