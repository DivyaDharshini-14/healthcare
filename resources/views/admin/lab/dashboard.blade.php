@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Lab Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Pending Tests</h3>
            <p id="pendingTests" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Completed Today</h3>
            <p id="completedTests" class="text-2xl font-bold">—</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold mb-1">Delayed Reports</h3>
            <p id="delayedReports" class="text-2xl font-bold">—</p>
        </div>
    </div>
</div>
<script src="{{ asset('novena/js/lab-dashboard.js') }}"></script>
@endsection
