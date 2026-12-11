{{--
    Sidebar Administrator SIPKPM
    Diadaptasi persis dari layer FigCraft "SIPKPM — Dashboard Administrator".

    DIPAKAI DI SEMUA MENU BEROLAH ADMIN:
        <x-sidebar-admin />

    Opsi:
        <x-sidebar-admin active="validasi" />   -> paksa menu tertentu aktif

    KONDISI: komponen hanya dirender jika login DAN peran === 'admin'.
    Menu aktif otomatis dari route name / URL, dan mendapat background #8ECDDD
    (aqua) + dot gold, sesuai layer FigCraft.

    STYLE: seluruhnya utility Tailwind dari konfigurasi components/header.blade.php
    (brand, aqua, sky, cream, gold, navy, ice, font-display, shadow-soft, dll).
    Pastikan @include('components.header') ada di <head> halaman.
--}}
@props([
    'active' => null,
])

@auth
@if (auth()->user()->peran === 'admin')
@php
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'pengguna' => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3 3 0 0 1 0 5.5"/><path d="M16 15a5 5 0 0 1 5 5"/>',
        'mahasiswa' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'dosen' => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="m16 11 2 2 4-4"/>',
        'validasi' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1"/><path d="m9 13 2 2 4-4"/>',
        'laporan' => '<path d="M3 3v18h18"/><path d="m7 15 4-5 3 3 5-7"/>',
    ];

    $menu = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'url' => 'admin/dashboard',
            'pattern' => ['admin/dashboard*'],
            'icon' => 'dashboard',
        ],
        [
            'key' => 'pengguna',
            'label' => 'Manajemen Pengguna',
            'route' => 'admin.pengguna',
            'url' => 'admin/manajemen-pengguna',
            'pattern' => ['admin/manajemen-pengguna*', 'admin/pengguna*'],
            'icon' => 'pengguna',
        ],
        [
            'key' => 'mahasiswa',
            'label' => 'Data Mahasiswa',
            'route' => 'admin.mahasiswa',
            'url' => 'admin/data-master-mahasiswa',
            'pattern' => ['admin/data-master-mahasiswa*', 'admin/master-mahasiswa*'],
            'icon' => 'mahasiswa',
        ],
        [
            'key' => 'dosen',
            'label' => 'Data Dosen',
            'route' => 'admin.dosen',
            'url' => 'admin/data-master-dosen',
            'pattern' => ['admin/data-master-dosen*', 'admin/master-dosen*'],
            'icon' => 'dosen',
        ],
        [
            'key' => 'validasi',
            'label' => 'Validasi & Poin Keaktifan',
            'badge' => '12',
            'route' => 'admin.validasi',
            'url' => 'admin/validasi-poin',
            'pattern' => ['admin/validasi-poin*', 'admin/validasi*'],
            'icon' => 'validasi',
        ],
        [
            'key' => 'laporan',
            'label' => 'Rekap Laporan',
            'route' => 'admin.laporan',
            'url' => 'admin/rekap-laporan',
            'pattern' => ['admin/rekap-laporan*', 'admin/laporan*'],
            'icon' => 'laporan',
        ],
    ];

    // Pakai route() bila sudah terdaftar; jika belum, fallback ke URL.
    $href = function (array $item): string {
        if (! empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
            return route($item['route']);
        }

        return url($item['url'] ?? '#');
    };

    $isActive = function (array $item) use ($active): bool {
        if ($active !== null) {
            return $active === $item['key'];
        }
        if (! empty($item['route']) && request()->routeIs($item['route'])) {
            return true;
        }
        foreach ($item['pattern'] ?? [] as $pattern) {
            if (request()->is($pattern)) {
                return true;
            }
        }

        return false;
    };
@endphp

<div class="w-auto shrink-0 md:w-[288px]">
    {{-- Drawer CSS-only untuk mobile via variant `peer` Tailwind --}}
    <input class="peer/toggle hidden" type="checkbox" id="admin-sidebar-toggle" aria-label="Buka atau tutup menu admin">

    <label for="admin-sidebar-toggle" aria-hidden="true"
           class="fixed left-3 top-3 z-50 grid h-10 w-10 cursor-pointer place-items-center rounded-xl bg-brand text-gold shadow-soft md:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
    </label>

    <label for="admin-sidebar-toggle" aria-hidden="true"
           class="pointer-events-none fixed inset-0 z-20 bg-navy/45 opacity-0 transition-opacity duration-200 peer-checked/toggle:pointer-events-auto peer-checked/toggle:opacity-100 md:hidden"></label>

    <aside class="fixed inset-y-0 left-0 z-30 h-screen w-[288px] -translate-x-full bg-brand font-display text-white transition-transform duration-200 peer-checked/toggle:translate-x-0 md:sticky md:top-0 md:z-30 md:translate-x-0"
           aria-label="Navigasi administrator SIPKPM">
        <div class="flex h-full flex-col p-4">
            {{-- Brand: SIPKPM / Admin Prodi Panel --}}
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl no-underline">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/><path d="M22 8v6"/>
                    </svg>
                </span>
                <span class="flex flex-col">
                    <span class="text-xl font-semibold leading-6 text-white">SIPKPM</span>
                    <span class="text-xs font-medium leading-4 text-ice">Admin Prodi Panel</span>
                </span>
            </a>

            {{-- Menu navigasi administrator --}}
            <nav class="mt-6 flex flex-col gap-1">
                @foreach ($menu as $item)
                    @php($current = $isActive($item))
                    <a href="{{ $href($item) }}"
                       class="flex min-h-8 items-center gap-3 rounded-xl px-2 py-1.5 text-xs font-medium no-underline transition-colors{{ $current ? ' bg-aqua text-navy hover:bg-aqua' : ' text-white hover:bg-white/10' }}"
                       @if ($current) aria-current="page" @endif>
                        <span class="grid h-4 w-4 shrink-0 place-items-center{{ $current ? ' text-navy' : ' text-ice' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $icons[$item['icon']] !!}
                            </svg>
                        </span>

                        <span class="flex flex-col leading-tight">
                            <span>{{ $item['label'] }}</span>
                            @if (! empty($item['sub']))
                                <span class="text-xs font-normal{{ $current ? ' text-navy/80' : ' text-ice' }}">{{ $item['sub'] }}</span>
                            @endif
                        </span>

                        @if (! empty($item['badge']))
                            <span class="ml-auto rounded-full bg-gold px-2 text-xs font-medium text-[#271900]">{{ $item['badge'] }}</span>
                        @elseif ($current)
                            <span class="ml-auto h-2 w-2 rounded-full bg-gold" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- Footer: profil admin & keluar --}}
            <div class="mt-auto flex flex-col">
                <div class="flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-aqua text-sm font-medium text-navy">AP</span>
                    <span class="flex flex-col">
                        <span class="text-sm font-medium text-white">Admin Prodi Ilkom</span>
                        <span class="text-xs font-normal text-ice">Pendidikan Ilmu Komputer</span>
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-4" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun SIPKPM?')">
                    @csrf
                    <button type="submit"
                            class="flex h-[38px] w-full items-center justify-center gap-3 rounded-xl bg-navy/40 text-sm font-medium text-white transition-colors hover:bg-navy/60">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
@endif
@endauth
