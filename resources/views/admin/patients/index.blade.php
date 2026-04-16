@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Patients</h1>
        <a href="#" class="bg-green-600 text-white px-4 py-2 rounded-lg">Register Patient</a>
    </div>
    @php $patients = $patients ?? []; @endphp
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Age</th>
                    <th class="p-3">Gender</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                <tr class="border-b">
                    <td class="p-3">{{ $patient->name }}</td>
                    <td class="p-3">{{ $patient->phone }}</td>
                    <td class="p-3">{{ $patient->age }}</td>
                    <td class="p-3">{{ $patient->gender }}</td>
                    <td class="p-3"><a href="#" class="text-blue-600">Edit</a></td>
                </tr>
                @empty
                <tr><td class="p-3" colspan="5">No data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
