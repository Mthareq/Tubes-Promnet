<!DOCTYPE html>
<html lang="id">
<head>
    @include('components.header')

    <title>@yield('title', 'Dashboard Admin') — SIPKPM</title>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar hanya tampil untuk peran admin (logika di dalam komponen) --}}
        <x-sidebar-admin />

        <main class="min-w-0 flex-1">
            @yield('content')
        </main>
    </div>
</body>
</html>
