@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Doctors</h1>
        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Add Doctor</a>
    </div>
    @php $doctors = $doctors ?? []; @endphp
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">Department</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">On Duty</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                <tr class="border-b">
                    <td class="p-3">{{ $doctor->name }}</td>
                    <td class="p-3">{{ optional($doctor->department)->name }}</td>
                    <td class="p-3">{{ $doctor->phone }}</td>
                    <td class="p-3">{{ $doctor->is_on_duty ? 'Yes' : 'No' }}</td>
                    <td class="p-3">{{ $doctor->status ? 'Active' : 'Inactive' }}</td>
                    <td class="p-3">
                        <a href="#" class="text-blue-600">Edit</a>
                    </td>
                </tr>
                @empty
                <tr><td class="p-3" colspan="6">No data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
