<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Administrative Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<nav class="bg-indigo-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('dashboard') }}" class="text-white text-xl font-bold">HAMS</a>
            <div class="flex space-x-4">
                <a class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition" href="{{ route('patients.index') }}">Patients</a>
                <a class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition" href="{{ route('wards.index') }}">Wards</a>
                <a class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition" href="{{ route('doctor-teams.index') }}">Doctor Teams</a>
                <a class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition" href="{{ route('doctors.index') }}">Doctors</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
