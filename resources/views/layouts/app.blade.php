<!DOCTYPE html> <!--ini buat navbar sama sidebar-->
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>

<body class="bg-pink-50 font-[Poppins]">

<div class="flex">

    <!-- Sidebar -->
    <div class="w-64 min-h-screen bg-gradient-to-b from-green-200 to-green-300 text-green-900 p-5 shadow-lg">

        <h2 class="text-xl font-bold mb-6">🎀 Inventaris</h2>

        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded-lg hover:bg-pink-300 transition
               {{ request()->is('dashboard') ? 'bg-pink-300 font-semibold' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('barang.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-pink-300 transition
               {{ request()->is('barang*') ? 'bg-pink-300 font-semibold' : '' }}">
                Barang
            </a>

        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6">

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl shadow flex items-center gap-2">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

        @yield('content')

    </div>

</div>

</body>
</html>