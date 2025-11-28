@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-gray-800">Patient Details: {{ $patient->name }}</h2>
                <a href="{{ route('patients.record-treatment-form', $patient) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Record Treatment
                </a>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Personal Information</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="space-y-2">
                                    <p><span class="font-medium text-gray-700">Name:</span> {{ $patient->name }}</p>
                                    <p><span class="font-medium text-gray-700">Age:</span> {{ $patient->age }}</p>
                                    <p><span class="font-medium text-gray-700">Admission Date:</span> {{ $patient->admission_date->format('Y-m-d H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Location</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p><span class="font-medium text-gray-700">Ward:</span> {{ $patient->ward->name }} ({{ $patient->ward->type }})</p>
                                <p><span class="font-medium text-gray-700">Capacity:</span> {{ $patient->ward->occupied_beds }}/{{ $patient->ward->capacity }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Medical Team</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="space-y-2">
                                    <p><span class="font-medium text-gray-700">Doctor Team:</span> {{ $patient->doctorTeam->name }}</p>
                                    <p><span class="font-medium text-gray-700">Consultant:</span> {{ $patient->doctorTeam->consultant->name }}</p>
                                    <p><span class="font-medium text-gray-700">Consultant Grade:</span> {{ $patient->doctorTeam->consultant->grade }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Treatment History</h3>
                    @if($patient->doctors->count() > 0)
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Team</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($patient->doctors as $doctor)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $doctor->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $doctor->grade }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $doctor->doctorTeam->name }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <p class="text-yellow-800">No treatment records found for this patient.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
