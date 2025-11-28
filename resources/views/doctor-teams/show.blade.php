@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-800">Doctor Team: {{ $doctorTeam->name }}</h2>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-blue-900 mb-2">Team Information</h3>
                        <div class="space-y-2">
                            <p><span class="font-medium">Team Name:</span> {{ $doctorTeam->name }}</p>
                            <p><span class="font-medium">Consultant:</span> {{ $doctorTeam->consultant->name }}</p>
                            <p><span class="font-medium">Consultant Grade:</span> {{ $doctorTeam->consultant->grade }}</p>
                        </div>
                    </div>

                    <div class="bg-green-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-green-900 mb-2">Statistics</h3>
                        <div class="space-y-2">
                            <p><span class="font-medium">Total Doctors:</span> {{ $doctorTeam->doctors->count() }}</p>
                            <p><span class="font-medium">Current Patients:</span> {{ $doctorTeam->patients->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Doctors in this Team</h3>
                        @if($doctorTeam->doctors->count() > 0)
                            <div class="space-y-3">
                                @foreach($doctorTeam->doctors as $doctor)
                                    <div class="bg-white border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $doctor->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $doctor->grade }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs rounded-full
                                        {{ $doctor->grade === 'consultant' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $doctor->grade }}
                                    </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <p class="text-yellow-800">No doctors assigned to this team.</p>
                            </div>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Patients under this Team</h3>
                        @if($doctorTeam->patients->count() > 0)
                            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ward</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($doctorTeam->patients as $patient)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $patient->name }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->ward->name }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <p class="text-yellow-800">No patients currently under this team's care.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
