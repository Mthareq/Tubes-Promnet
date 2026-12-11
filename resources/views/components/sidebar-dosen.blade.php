{{--
    Sidebar Dosen Validator SIPKPM
    Diadaptasi persis dari layer FigCraft "SIPKPM — Dashboard Dosen Validator".

    CARA PAKAI:
        @include('components.header')
        <x-sidebar-dosen />

    KONDISI: hanya dirender jika login DAN peran === 'dosen'.
    Menu aktif otomatis dari route name / URL, background #8ECDDD + badge gold.
    Opsi: <x-sidebar-dosen active="riwayat" />
--}}
@props([
    'active' => null,
])

@auth
@if (auth()->user()->peran === 'dosen')
@php
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'riwayat' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'direktori' => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M15 20a5 5 0 0 1 6-4"/>',
        'validasi' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1"/><path d="m9 13 2 2 4-4"/>',
        'profil' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    ];

    $menu = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'badge' => '5',
            'route' => 'dosen.dashboard',
            'url' => 'dosen/dashboard',
            'pattern' => ['dosen/dashboard*'],
            'icon' => 'dashboard',
        ],
        [
            'key' => 'profil',
            'label' => 'Profil Dosen',
            'route' => 'dosen.profil',
            'url' => 'dosen/profil',
            'pattern' => ['dosen/profil*'],
            'icon' => 'profil',
        ],
        [
            'key' => 'riwayat',
            'label' => 'Riwayat',
            'route' => 'dosen.riwayat',
            'url' => 'dosen/riwayat',
            'pattern' => ['dosen/riwayat*'],
            'icon' => 'riwayat',
        ],
        [
            'key' => 'validasi',
            'label' => 'Validasi & Poin Keaktifan',
            'route' => 'dosen.validasi-poin',
            'url' => 'dosen/validasi-poin',
            'pattern' => ['dosen/validasi-poin*'],
            'icon' => 'validasi',
        ],
        [
            'key' => 'direktori',
            'label' => 'Direktori Portofolio Mahasiswa',
            'route' => 'publik.beranda',
            'url' => 'direktori-talenta',
            'pattern' => ['direktori-talenta*'],
            'icon' => 'direktori',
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
@endphp

<div class="w-auto shrink-0 md:w-[288px]">
    <input class="peer/toggle hidden" type="checkbox" id="dosen-sidebar-toggle" aria-label="Buka atau tutup menu dosen">

    <label for="dosen-sidebar-toggle" aria-hidden="true"
           class="fixed left-3 top-3 z-50 grid h-10 w-10 cursor-pointer place-items-center rounded-xl bg-brand text-gold shadow-soft md:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
    </label>

    <label for="dosen-sidebar-toggle" aria-hidden="true"
           class="pointer-events-none fixed inset-0 z-20 bg-navy/45 opacity-0 transition-opacity duration-200 peer-checked/toggle:pointer-events-auto peer-checked/toggle:opacity-100 md:hidden"></label>

    <aside class="fixed inset-y-0 left-0 z-30 h-screen w-[288px] -translate-x-full bg-brand font-display text-white transition-transform duration-200 peer-checked/toggle:translate-x-0 md:sticky md:top-0 md:z-30 md:translate-x-0"
           aria-label="Navigasi dosen validator SIPKPM">
        <div class="flex h-full flex-col p-4">
            {{-- Brand: SIPKPM / Portal Dosen Validator --}}
            <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-3 rounded-xl no-underline">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/><path d="M22 8v6"/>
                    </svg>
                </span>
                <span class="flex flex-col">
                    <span class="text-xl font-semibold leading-6 text-white">SIPKPM</span>
                    <span class="text-xs font-medium leading-4 text-ice">Portal Dosen Validator</span>
                </span>
            </a>

            {{-- Menu navigasi dosen --}}
            <nav class="mt-[18px] flex flex-col gap-2">
                @foreach ($menu as $item)
                    @php($current = $isActive($item))
                    <a href="{{ $href($item) }}"
                        class="flex min-h-8 items-center gap-3 rounded-xl px-2 text-xs font-medium no-underline transition-colors{{ $current ? ' bg-aqua text-navy hover:bg-aqua' : ' text-white hover:bg-white/10' }}"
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

            {{-- Footer: profil dosen & keluar --}}
            <div class="mt-auto flex flex-col">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-aqua text-xs font-medium text-navy">HW</span>
                    <span class="flex flex-col">
                        <span class="text-xs font-medium leading-4 text-white">Dr. Harsa Wara Prabawa, S.Si., M.Pd.</span>
                        <span class="text-xs font-normal leading-[18px] text-ice">Pendidikan Ilmu Komputer</span>
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-4" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun SIPKPM?')">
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
@endauth
