@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Pharmacy Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Prescriptions Today</h3>
            <p id="prescriptionsToday" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Low Stock</h3>
            <p id="lowStock" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Out of Stock</h3>
            <p id="outOfStock" class="text-2xl font-bold">—</p>
        </div>
    </div>
</div>
<script src="{{ asset('novena/js/pharmacy-dashboard.js') }}"></script>
@endsection
