@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Staff</h1>
        <a href="#" class="bg-purple-600 text-white px-4 py-2 rounded-lg">Add Staff</a>
    </div>
    @php $staff = $staff ?? []; @endphp
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Role</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $member)
                <tr class="border-b">
                    <td class="p-3">{{ $member->name }}</td>
                    <td class="p-3">{{ $member->email }}</td>
                    <td class="p-3 capitalize">{{ $member->role }}</td>
                    <td class="p-3">{{ $member->status ? 'Active' : 'Inactive' }}</td>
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
