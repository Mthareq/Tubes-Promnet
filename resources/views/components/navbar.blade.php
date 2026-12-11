{{--
    Topbar Menu Publik SIPKPM — Direktori Talenta

    CARA PAKAI:
        @include('components.header')
        <x-navbar active="beranda" />
--}}
@props([
    'active' => null,
])

@php
    $berandaUrl = \Illuminate\Support\Facades\Route::has('publik.beranda')
        ? route('publik.beranda')
        : url('direktori-talenta');

    $statistikUrl = \Illuminate\Support\Facades\Route::has('publik.statistik')
        ? route('publik.statistik')
        : url('statistik-capaian-prodi');

    $tentangUrl = \Illuminate\Support\Facades\Route::has('publik.tentang')
        ? route('publik.tentang')
        : url('tentang-sipkpm');

    $navItems = [
        [
            'key' => 'beranda',
            'label' => 'Direktori Talenta',
            'href' => $berandaUrl,
            'active' => $active === 'beranda' || request()->routeIs('publik.beranda'),
        ],
        [
            'key' => 'statistik',
            'label' => 'Statistik & Capaian Prodi',
            'href' => $statistikUrl,
            'active' => $active === 'statistik' || request()->routeIs('publik.statistik'),
        ],
        [
            'key' => 'tentang',
            'label' => 'Tentang SIPKPM',
            'href' => $tentangUrl,
            'active' => $active === 'tentang' || request()->routeIs('publik.tentang'),
        ],
    ];

    $dashboardUrl = null;
    if (auth()->check()) {
        $dashboardUrl = match (auth()->user()->peran) {
            'admin' => route('admin.dashboard'),
            'dosen' => route('dosen.dashboard'),
            default => route('mahasiswa.dashboard'),
        };
    }
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 lg:px-8">
        {{-- Brand --}}
        <a href="{{ $berandaUrl }}" class="flex items-center gap-3 py-3 no-underline">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/><path d="M22 8v6"/>
                </svg>
            </span>
            <span class="flex flex-col">
                <span class="font-jakarta text-base font-bold leading-tight tracking-tight text-brand">SIPKPM</span>
                <span class="text-[11px] font-medium text-muted">Pendidikan Ilmu Komputer</span>
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-7 self-stretch md:flex" aria-label="Navigasi publik SIPKPM">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="inline-flex items-center border-b-2 px-1 text-xs font-medium no-underline transition {{ $item['active'] ? 'border-brand text-brand font-semibold' : 'border-transparent text-muted hover:text-brand' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Right Actions --}}
        <div class="flex items-center gap-2.5 py-3">
            @if ($dashboardUrl)
                <a href="{{ $dashboardUrl }}"
                   class="flex h-10 items-center gap-2 rounded-full bg-brand px-5 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
                    Ke Dashboard Saya
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="flex h-10 items-center gap-2 rounded-full bg-brand px-5 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                    Masuk (Mahasiswa / Dosen / Admin)
                </a>
            @endif

            <button type="button"
                    onclick="document.getElementById('mobile-public-nav').classList.toggle('hidden')"
                    class="grid h-9 w-9 place-items-center rounded-xl border border-line text-ink md:hidden"
                    aria-label="Buka menu navigasi">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown --}}
    <div id="mobile-public-nav" class="hidden border-t border-line bg-white px-5 py-3 md:hidden">
        <nav class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold no-underline {{ $item['active'] ? 'bg-ice text-brand' : 'text-ink hover:bg-cream' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
