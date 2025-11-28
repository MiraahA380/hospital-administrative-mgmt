@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-800">Ward: {{ $ward->name }}</h2>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-blue-900 mb-2">Ward Information</h3>
                        <div class="space-y-2">
                            <p><span class="font-medium">Type:</span> {{ ucfirst($ward->type) }}</p>
                            <p><span class="font-medium">Capacity:</span> {{ $ward->capacity }}</p>
                            <p><span class="font-medium">Vacant Beds:</span> {{ $ward->vacant_bed_count }}</p>
                        </div>
                    </div>

                    <div class="bg-green-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-green-900 mb-2">Occupancy</h3>
                        <div class="space-y-2">
                            <p><span class="font-medium">Current Patients:</span> {{ $ward->patients->count() }}</p>
                            <p><span class="font-medium">Occupancy Rate:</span> {{ number_format(($ward->patients->count() / $ward->capacity) * 100, 1) }}%</p>
                        </div>
                    </div>

                    <div class="bg-purple-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-purple-900 mb-2">Statistics</h3>
                        <div class="space-y-2">
                            <p><span class="font-medium">Available Beds:</span> {{ $ward->vacant_bed_count }}</p>
                            <p><span class="font-medium">Bed Status:</span>
                                <span class="{{ $ward->vacant_bed_count > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $ward->vacant_bed_count > 0 ? 'Available' : 'Full' }}
                            </span>
                            </p>
                        </div>
                    </div>
                </div>

                <h3 class="text-xl font-semibold text-gray-800 mb-4">Patients in this Ward</h3>
                @if($ward->patients->count() > 0)
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor Team</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admission Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($ward->patients as $patient)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $patient->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->age }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->doctorTeam->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->admission_date->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-yellow-800">No patients currently in this ward.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
