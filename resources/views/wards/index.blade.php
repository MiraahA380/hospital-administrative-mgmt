@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Wards</h1>
        <a href="{{ route('wards.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create New Ward
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($wards as $ward)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">{{ $ward->name }}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                    {{ $ward->type === 'male' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                    {{ ucfirst($ward->type) }}
                </span>
                    </div>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Capacity:</span>
                            <span class="font-medium">{{ $ward->capacity }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Vacant Beds:</span>
                            <span class="font-medium {{ $ward->vacant_bed_count > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $ward->vacant_bed_count }}
                    </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Current Patients:</span>
                            <span class="font-medium">{{ $ward->patients_count }}</span>
                        </div>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                        <div class="bg-blue-600 h-2 rounded-full"
                             style="width: {{ ($ward->patients_count / $ward->capacity) * 100 }}%"></div>
                    </div>

                    <a href="{{ route('wards.show', $ward) }}" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-center py-2 rounded-md transition">
                        View Details
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
