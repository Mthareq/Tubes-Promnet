{{--
    Sidebar Portofolio Mahasiswa SIPKPM
    Diadaptasi persis dari layer FigCraft "SIPKPM — Dashboard Portofolio Mahasiswa".

    CARA PAKAI:
        @include('components.header')
        <x-sidebar-mahasiswa />

    KONDISI: hanya dirender jika login DAN peran === 'mahasiswa'.
    Menu aktif otomatis dari route name / URL, background #8ECDDD + dot gold.
    Opsi: <x-sidebar-mahasiswa active="proyek" />
--}}
@props([
    'active' => null,
    'force' => false,
])

@if ($force || (auth()->check() && auth()->user()->peran === 'mahasiswa'))
@php
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'profil' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'proyek' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
        'organisasi' => '<path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-6h6v6"/><path d="M7.5 10h.01M16.5 10h.01"/>',
        'lomba' => '<path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a3 3 0 0 0 3 3M16 6h3v2a3 3 0 0 1-3 3"/><path d="M12 13v4M8 21h8M9 17h6"/>',
        'validasi' => '<path d="M9 4h6l2 2h3a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3l2-2Z"/><path d="m9 13 2 2 4-4"/>',
    ];

    $menu = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard & Portofolio',
            'route' => 'mahasiswa.dashboard',
            'url' => 'mahasiswa/dashboard',
            'pattern' => ['mahasiswa/dashboard*'],
            'icon' => 'dashboard',
        ],
        [
            'key' => 'profil',
            'label' => 'Profil & Keahlian (Skills)',
            'route' => 'mahasiswa.profil',
            'url' => 'mahasiswa/profil',
            'pattern' => ['mahasiswa/profil*'],
            'icon' => 'profil',
        ],
        [
            'key' => 'proyek',
            'label' => 'Pengalaman Proyek',
            'route' => 'mahasiswa.proyek',
            'url' => 'mahasiswa/proyek',
            'pattern' => ['mahasiswa/proyek*'],
            'icon' => 'proyek',
        ],
        [
            'key' => 'organisasi',
            'label' => 'Organisasi',
            'route' => 'mahasiswa.organisasi',
            'url' => 'mahasiswa/organisasi',
            'pattern' => ['mahasiswa/organisasi*'],
            'icon' => 'organisasi',
        ],
        [
            'key' => 'lomba',
            'label' => 'Prestasi',
            'route' => 'mahasiswa.lomba',
            'url' => 'mahasiswa/lomba',
            'pattern' => ['mahasiswa/lomba*'],
            'icon' => 'lomba',
        ],
        [
            'key' => 'validasi',
            'label' => 'Status Validasi',
            'badge' => '2',
            'route' => 'mahasiswa.validasi',
            'url' => 'mahasiswa/validasi',
            'pattern' => ['mahasiswa/validasi*'],
            'icon' => 'validasi',
        ],
    ];

    $href = function (array $item): string {
        if (! empty($item['href'])) {
            return $item['href'];
        }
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

    $profilPublik = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa')
        : url('publik/profil-mahasiswa');
@endphp

<div class="w-auto shrink-0 md:w-[288px]">
    <input class="peer/toggle hidden" type="checkbox" id="mahasiswa-sidebar-toggle" aria-label="Buka atau tutup menu mahasiswa">

    <label for="mahasiswa-sidebar-toggle" aria-hidden="true"
           class="fixed left-3 top-3 z-50 grid h-10 w-10 cursor-pointer place-items-center rounded-xl bg-brand text-gold shadow-soft md:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
    </label>

    <label for="mahasiswa-sidebar-toggle" aria-hidden="true"
           class="pointer-events-none fixed inset-0 z-20 bg-navy/45 opacity-0 transition-opacity duration-200 peer-checked/toggle:pointer-events-auto peer-checked/toggle:opacity-100 md:hidden"></label>

    <aside class="fixed inset-y-0 left-0 z-30 h-screen w-[288px] -translate-x-full bg-brand font-display text-white transition-transform duration-200 peer-checked/toggle:translate-x-0 md:sticky md:top-0 md:z-30 md:translate-x-0"
           aria-label="Navigasi mahasiswa SIPKPM">
        <div class="flex h-full flex-col p-4">
            {{-- Brand: SIPKPM / Portal Mahasiswa --}}
            <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-3 rounded-xl no-underline">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/><path d="M22 8v6"/>
                    </svg>
                </span>
                <span class="flex flex-col">
                    <span class="text-xl font-semibold leading-6 text-white">SIPKPM</span>
                    <span class="text-xs font-medium leading-4 text-ice">Portal Mahasiswa</span>
                </span>
            </a>

            {{-- Menu navigasi mahasiswa --}}
            <nav class="mt-[18px] flex flex-col gap-1">
                @foreach ($menu as $item)
                    @php($current = $isActive($item))
                    <a href="{{ $href($item) }}"
                       class="flex h-8 items-center gap-3 rounded-xl px-2 text-xs font-medium no-underline transition-colors{{ $current ? ' bg-aqua text-navy hover:bg-aqua' : ' text-white hover:bg-white/10' }}"
                       @if ($current) aria-current="page" @endif>
                        <span class="grid h-4 w-4 shrink-0 place-items-center{{ $current ? ' text-navy' : ' text-ice' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $icons[$item['icon']] !!}
                            </svg>
                        </span>
                        <span>{{ $item['label'] }}</span>

                        @if (! empty($item['badge']))
                            <span class="ml-auto rounded-full bg-gold px-2 text-xs font-medium text-[#271900]">{{ $item['badge'] }}</span>
                        @elseif ($current)
                            <span class="ml-auto h-2 w-2 rounded-full bg-gold" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- Footer: akses profil publik & keluar --}}
            <div class="mt-auto flex flex-col gap-2">
                <a href="{{ $profilPublik }}"
                   class="flex h-[34px] items-center gap-3 rounded-xl bg-white/10 px-4 text-xs font-medium text-white no-underline transition-colors hover:bg-white/20">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/>
                    </svg>
                    Lihat Profil Publik Saya
                    <svg class="ml-auto h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7M9 7h8v8"/>
                    </svg>
                </a>

                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun SIPKPM?')">
                    @csrf
                    <button type="submit"
                            class="flex h-[38px] w-full items-center justify-center gap-3 rounded-xl bg-navy/40 text-xs font-medium text-white transition-colors hover:bg-navy/60">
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
