<!DOCTYPE html>
<html lang="id">
<head>
    @include('components.header')

    <title>@yield('title', 'Dashboard Validasi Dosen') — SIPKPM</title>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar hanya tampil untuk peran dosen (logika di dalam komponen) --}}
        <x-sidebar-dosen />

        <main class="min-w-0 flex-1">
            @yield('content')
        </main>
    </div>
</body>
</html>
