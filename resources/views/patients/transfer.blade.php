@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-800">Transfer Patient: {{ $patient->name }}</h2>
            </div>
            <div class="p-6">
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <p class="text-blue-800"><span class="font-medium">Current Ward:</span> {{ $patient->ward->name }} ({{ $patient->ward->type }})</p>
                </div>

                <form action="{{ route('patients.transfer', $patient) }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="new_ward_id" class="block text-sm font-medium text-gray-700 mb-2">Select New Ward</label>
                        <select id="new_ward_id" name="new_ward_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select New Ward</option>
                            @foreach($wards as $ward)
                                <option value="{{ $ward->id }}">{{ $ward->name }} ({{ $ward->type }}) - {{ $ward->vacant_bed_count }} beds available</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-md transition">
                            Transfer Patient
                        </button>
                        <a href="{{ route('patients.show', $patient) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
