@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-800">Record Doctor Treatment</h2>
            </div>

            <div class="p-6">
                <!-- Patient Information -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Patient Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p><span class="font-medium">Name:</span> {{ $patient->name }}</p>
                            <p><span class="font-medium">Age:</span> {{ $patient->age }}</p>
                            <p><span class="font-medium">Ward:</span> {{ $patient->ward->name }}</p>
                        </div>
                        <div>
                            <p><span class="font-medium">Doctor Team:</span> {{ $patient->doctorTeam->name }}</p>
                            <p><span class="font-medium">Consultant:</span> {{ $patient->doctorTeam->consultant->name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Record Treatment Form -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Record New Treatment</h3>
                    <form action="{{ route('patients.record-treatment', $patient) }}" method="POST">
                        @csrf
                        <div class="mb-6">
                            <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Select Doctor Who Treated the Patient
                            </label>
                            <select id="doctor_id" name="doctor_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select a Doctor</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->name }}
                                        ({{ $doctor->grade }})
                                        @if($doctor->isConsultant())
                                            - Consultant
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-sm text-gray-500">
                                Only doctors from the patient's current team ({{ $patient->doctorTeam->name }}) are available.
                            </p>
                        </div>

                        <div class="flex space-x-4">
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-md transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Record Treatment
                            </button>
                            <a href="{{ route('patients.show', $patient) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Current Treatment Records -->
                <div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Current Treatment Records</h3>

                    @if($patient->doctors->count() > 0)
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Team</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recorded On</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($patient->doctors as $doctor)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $doctor->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            {{ $doctor->isConsultant() ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $doctor->grade }}
                                        </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $doctor->doctorTeam->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $doctor->pivot->created_at->format('M j, Y g:i A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <form action="{{ route('patients.remove-doctor-treatment', ['patient' => $patient, 'doctor' => $doctor]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-900 bg-red-100 hover:bg-red-200 px-3 py-1 rounded transition text-sm"
                                                        onclick="return confirm('Are you sure you want to remove this doctor from treatment records?')">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <p class="text-yellow-800">No doctors have been recorded as treating this patient yet.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
