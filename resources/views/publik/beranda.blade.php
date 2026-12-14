<!DOCTYPE html>
<html lang="id">
<script>document.documentElement.classList.add('js');</script>
<head>
    @include('components.header')
    <title>Direktori Talenta Mahasiswa — SIPKPM</title>
    <style>
        @keyframes heroFloatSlow {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-10px) translateX(6px); }
        }
        @keyframes heroPulseNode {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.25); }
        }
        @keyframes heroDashFlow {
            0% { stroke-dashoffset: 0; }
            100% { stroke-dashoffset: -120; }
        }
        .hero-vector-float {
            animation: heroFloatSlow 9s ease-in-out infinite;
        }
        .hero-vector-dash {
            stroke-dasharray: 12 10;
            animation: heroDashFlow 14s linear infinite;
        }
        .hero-node-pulse {
            transform-box: fill-box;
            transform-origin: center;
            animation: heroPulseNode 4s ease-in-out infinite;
        }
        .hero-node-pulse-delay {
            transform-box: fill-box;
            transform-origin: center;
            animation: heroPulseNode 4s ease-in-out 1.8s infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-vector-float,
            .hero-vector-dash,
            .hero-node-pulse,
            .hero-node-pulse-delay {
                animation: none;
            }
        }
        .rotator-word {
            opacity: 0;
            transform: translateY(-10px);           
            transition: opacity .3s ease-out, transform .3s ease-out;
        }
        .rotator-word.is-active {
            opacity: 1;
            transform: translateY(0);              
        }
        .rotator-word.is-leave {
            opacity: 0;
            transform: translateY(10px);            /* keluar ke bawah */
        }

        /* Kartu disembunyikan hanya kalau JS aktif — aman jika JS mati */
        html.js .reveal-card:not(.is-visible) { opacity: 0; }

        @media (prefers-reduced-motion: reduce) {
            html.js .reveal-card:not(.is-visible) { opacity: 1; }
            .animate-swipe-up { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <x-navbar active="beranda" />

    @php
        $profilPublikBase = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
            ? route('publik.profil-mahasiswa')
            : url('publik/profil-mahasiswa');
    @endphp

    {{-- Hero Direktori Talenta --}}
    <section class="relative flex min-h-[340px] items-center overflow-hidden bg-gradient-to-br from-brand via-brand-dark to-navy pb-14 text-white">
        {{-- Animated Vector Background --}}
        <div class="pointer-events-none absolute inset-0 opacity-25" aria-hidden="true">
            <svg class="hero-vector-float h-full w-full" viewBox="0 0 1440 480" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="hero-vector-dash" d="M-40 110 L260 210 L580 95 L920 220 L1240 115 L1480 190" stroke="#8ECDDD" stroke-width="2"/>
                <path class="hero-vector-dash" d="M-40 270 L210 370 L520 250 L860 360 L1180 245 L1480 340" stroke="#8ECDDD" stroke-width="2"/>
                <path d="M180 -20 L180 500 M480 -20 L480 500 M820 -20 L820 500 M1140 -20 L1140 500" stroke="#8ECDDD" stroke-width="1.2" stroke-opacity="0.4"/>
                <circle class="hero-node-pulse" cx="260" cy="210" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse-delay" cx="580" cy="95" r="7" fill="#FFCC70"/>
                <circle class="hero-node-pulse" cx="920" cy="220" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse-delay" cx="1240" cy="115" r="8" fill="#FFCC70"/>
                <circle class="hero-node-pulse-delay" cx="520" cy="250" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse" cx="860" cy="360" r="7" fill="#FFCC70"/>
            </svg>
        </div>
        <div class="relative z-10 mx-auto grid w-full max-w-7xl items-center gap-10 px-5 py-12 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)] lg:px-8 lg:py-2">
            <div class="max-w-5xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold text-ice">
                    <span class="h-2 w-2 rounded-full bg-gold"></span>
                    Direktori Talenta Pendidikan Ilmu Komputer
                </span>

                @php
                    $rotatingWords = ['Rekam Jejak & Portofolio', 'Prestasi & Publikasi'];
                @endphp

                <h1 class="mt-4 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                    Temukan
                    <span class="inline-grid align-baseline">
                        @foreach ($rotatingWords as $i => $word)
                            <span class="rotator-word col-start-1 row-start-1 {{ $i === 0 ? 'is-active' : '' }}">
                                {{ $word }}
                            </span>
                        @endforeach
                    </span>
                    Mahasiswa Terbaik
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-ice/90 sm:text-base font-display">
                    Jelajahi proyek penelitian, pengabdian, keaktifan organisasi, serta prestasi lomba mahasiswa yang telah divalidasi oleh dosen dan disahkan oleh program studi.
                </p>
            </div>
            <div class="hidden lg:block">
                @include('components.login-hero-showcase')
            </div>
        </div>
        

    </section>

    <main id="direktori" class="relative z-20 mx-auto -mt-10 max-w-7xl space-y-6 px-5 pb-8 lg:px-8">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink shadow-card font-display">
                Database belum dapat diakses. Menampilkan direktori talenta kosong.
            </div>
        @endif

        {{-- Ringkasan Statistik Publik (4 Grid) --}}
        <section id="statistik" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-ice text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">
                        <span class="count-up tabular-nums" data-count="{{ $stats['total_talenta'] }}">{{ number_format($stats['total_talenta']) }}</span> Mahasiswa Terdaftar
                    </p>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-muted font-display">Direktori talenta aktif Pendidikan Ilmu Komputer</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>

            <div class="group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-ice/80 text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">
                        <span class="count-up tabular-nums" data-count="{{ $stats['total_terverifikasi'] }}">{{ number_format($stats['total_terverifikasi']) }}</span> Aktivitas Terverifikasi
                    </p>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-muted font-display">Divalidasi langsung oleh dosen pembimbing &amp; prodi</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>

            <div class="group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold/25 text-[#9a6700]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                        <path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">
                        <span class="count-up tabular-nums" data-count="{{ $stats['total_prestasi'] }}">{{ number_format($stats['total_prestasi'])  }}</span> Poin Keaktifan
                    </p>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-muted font-display">Rekam jejak kompetisi mahasiswa teruji</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>

            <div class="group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky/25 text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">
                        <span class="count-up tabular-nums" data-count="{{ $stats['total_poin'] }}">{{ number_format($stats['total_poin']) }}</span> Poin Keaktifan
                    </p>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-muted font-display">Akumulasi poin aktivitas tervalidasi program studi</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>
        </section>

        {{-- Search & Filter Bar --}}
        <section class="rounded-2xl border border-line bg-white p-3.5 shadow-card">
            <form method="GET" action="{{ route('publik.beranda') }}" class="flex flex-col gap-2.5 lg:flex-row lg:items-center">
                <input type="hidden" name="keahlian" value="{{ $filters['keahlian'] }}">
                <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                        placeholder="Cari nama mahasiswa, keahlian (misal: React, UI/UX, Python), atau prestasi..."
                        class=" font-display h-11 w-full rounded-xl border border-sky/80 bg-white pl-10 pr-4 text-xs text-ink outline-none placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5 sm:flex-nowrap">
                    <select name="angkatan" onchange="this.form.submit()"
                            class="h-11 rounded-xl border border-sky/80 bg-white px-3.5 text-xs font-medium text-ink outline-none focus:border-brand font-display">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatanList as $thn)
                            <option value="{{ $thn }}" @selected((string) $filters['angkatan'] === (string) $thn)>Angkatan {{ $thn }}</option>
                        @endforeach
                    </select>

                    <select name="kategori" onchange="this.form.submit()"
                            class="h-11 rounded-xl border border-sky/80 bg-white px-3.5 text-xs font-medium text-ink outline-none focus:border-brand font-display">
                        <option value="">Kategori Capaian</option>
                        <option value="proyek" @selected($filters['kategori'] === 'proyek')>Memiliki Proyek Terverifikasi</option>
                        <option value="organisasi" @selected($filters['kategori'] === 'organisasi')>Aktif Organisasi</option>
                        <option value="lomba" @selected($filters['kategori'] === 'lomba')>Memiliki Prestasi Lomba</option>
                    </select>

                    <button type="submit"
                            class="h-11 font-display shrink-0 rounded-xl bg-brand px-7 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-dark">
                        Cari Talenta
                    </button>
                </div>
            </form>
        </section>

        {{-- Keahlian Populer Pills (Multi-select) --}}
        @php
            $selectedSkills = $filters['keahlian_list'] ?? [];
            $filtersQuery = collect($filters)->except('keahlian_list')->all();
        @endphp
        <section class="flex flex-wrap items-center gap-2">
            <span class="mr-1 text-xs font-medium text-muted font-display">Keahlian Populer:</span>
            <a href="{{ route('publik.beranda', array_merge($filtersQuery, ['keahlian' => ''])) }}"
                class="rounded-full font-display px-4 py-1.5 text-xs font-semibold no-underline transition {{ empty($selectedSkills) ? 'bg-brand text-white shadow-sm' : 'border border-line bg-white text-ink hover:border-sky' }}">
                Semua ({{ number_format($stats['total_talenta']) }})
            </a>

            @foreach ($skillPopuler as $skill)
                <?php
                    $isSkillActive = collect($selectedSkills)->contains(fn ($s) => mb_strtolower($s) === mb_strtolower($skill));
                    $nextSkills = $isSkillActive
                        ? collect($selectedSkills)->reject(fn ($s) => mb_strtolower($s) === mb_strtolower($skill))->values()->all()
                        : array_merge($selectedSkills, [$skill]);
                ?>
                <a href="{{ route('publik.beranda', array_merge($filtersQuery, ['keahlian' => implode(',', $nextSkills)])) }}"
                    class="rounded-full px-4 py-1.5 text-xs font-medium no-underline transition {{ $isSkillActive ? 'bg-brand text-white shadow-sm' : 'border border-line bg-white text-ink hover:border-sky' }}">
                    {{ $skill }}
                </a>
            @endforeach

            @if ($filters['q'] !== '' || $filters['angkatan'] !== '' || ! empty($selectedSkills) || $filters['kategori'] !== '')
                <a href="{{ route('publik.beranda') }}"
                    class="ml-auto text-xs font-semibold text-brand no-underline hover:underline">
                    Reset Filter
                </a>
            @endif
        </section>

        {{-- Header Daftar Profil & Urutan --}}
        @php
            $jumlahTampil = $talenta instanceof \Illuminate\Pagination\LengthAwarePaginator
                ? $talenta->total()
                : count($talenta);
        @endphp
        <section class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <h2 class="font-display text-lg font-bold text-ink">
                Menampilkan {{ number_format($jumlahTampil) }} Profil Mahasiswa
            </h2>

            <form method="GET" action="{{ route('publik.beranda') }}">
                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                <input type="hidden" name="angkatan" value="{{ $filters['angkatan'] }}">
                <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                <input type="hidden" name="keahlian" value="{{ $filters['keahlian'] }}">

                <select name="sort" onchange="this.form.submit()"
                        class="h-10 rounded-xl border border-line bg-white px-3.5 text-xs font-medium text-ink shadow-sm outline-none focus:border-brand font-display">
                    <option value="poin_desc" @selected($filters['sort'] === 'poin_desc')>Urutkan: Poin Tertinggi</option>
                    <option value="terverifikasi_desc" @selected($filters['sort'] === 'terverifikasi_desc')>Urutkan: Terverifikasi Terbanyak</option>
                    <option value="nama_asc" @selected($filters['sort'] === 'nama_asc')>Urutkan: Nama (A-Z)</option>
                    <option value="angkatan_desc" @selected($filters['sort'] === 'angkatan_desc')>Urutkan: Angkatan Terbaru</option>
                </select>
            </form>
        </section>

        {{-- Grid Kartu Talenta Mahasiswa --}}
        <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($talenta as $t)
                @php
                    $initial = collect(explode(' ', trim($t['nama'])))
                        ->filter()
                        ->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                        ->implode('');
                    $skillsTampil = array_slice($t['skills'], 0, 4);
                    $sisaSkills = max(0, count($t['skills']) - 4);
                @endphp

                <article class="reveal-card flex flex-col justify-between overflow-hidden rounded-card border border-line bg-white shadow-card transition hover:-translate-y-0.5 hover:border-sky">
                    <div>
                        <div class="relative flex h-20 items-start justify-between overflow-hidden bg-gradient-to-r from-brand to-sky p-4">
                            @if (! empty($t['banner_profil']))
                                <img src="{{ $t['banner_profil'] }}" alt="Banner {{ $t['nama'] }}" class="absolute inset-0 h-full w-full object-cover">
                            @endif
                            <span class="relative z-10 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-brand">
                                Angkatan {{ $t['angkatan'] }}
                            </span>
                            @if ($t['terverifikasi_total'] > 0)
                                <span class="relative z-10 inline-flex items-center gap-1 rounded-full bg-gold/80 px-2.5 py-1 text-[10px] font-bold text-[#00000]">
                                    &#10003;
                                </span>
                            @endif
                        </div>

                        <div class="relative z-10 -mt-9 px-6">
                            <div class="grid h-[72px] w-[72px] place-items-center overflow-hidden rounded-full border-4 border-gold bg-white font-display text-lg font-bold text-brand shadow-card">
                                @if (! empty($t['foto_profil']))
                                    <img src="{{ $t['foto_profil'] }}" alt="Foto {{ $t['nama'] }}" class="h-full w-full object-cover">
                                @else
                                    {{ $initial ?: 'MH' }}
                                @endif
                            </div>

                            <h2 class="mt-3 font-display text-lg font-bold text-ink">{{ $t['nama'] }}</h2>
                            <p class="text-[11px] font-medium text-muted font-display">NIM: {{ $t['nim'] }}</p>
                            <p class="text-[11px] font-medium text-muted font-display">Prodi: Pendidikan Ilmu Komputer</p>

                            <p class="mt-2.5 line-clamp-2 text-xs leading-relaxed text-ink font-display">
                                {{ $t['headline'] }}
                            </p>

                            @if (count($skillsTampil) > 0)
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ($skillsTampil as $skill)
                                        <span class="rounded-full bg-gold/80 px-2.5 py-0.5 text-[10px] font-medium text-[#271900]">{{ $skill }}</span>
                                    @endforeach
                                    @if ($sisaSkills > 0)
                                        <span class="text-[10px] font-semibold text-muted">+{{ $sisaSkills }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 border-t border-line px-6 py-4">
                        <div class="flex items-center justify-between text-[11px] text-muted font-display">
                            <span>{{ $t['proyek_count'] }} Proyek | {{ $t['organisasi_count'] }} Org | {{ $t['lomba_count'] }} Lomba</span>
                            <span class="rounded-full bg-gold px-2.5 py-0.5 font-bold text-[#271900]">
                                {{ $t['total_poin'] }} Poin
                            </span>
                        </div>

                        <a href="{{ $profilPublikBase }}?nim={{ urlencode((string) $t['nim']) }}"
                           class="mt-3 flex h-9 w-full items-center justify-center rounded-xl border border-brand bg-white text-xs font-semibold text-brand no-underline transition hover:bg-brand hover:text-white">
                            Lihat Portofolio Publik
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-card border border-line bg-white p-12 text-center shadow-card md:col-span-2 xl:col-span-3">
                    <p class="text-sm text-muted">Belum ada talenta mahasiswa yang sesuai dengan filter pencarian.</p>
                </div>
            @endforelse
        </section>

        @if ($talenta instanceof \Illuminate\Pagination\LengthAwarePaginator && $talenta->total() > 0)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-line bg-white px-6 py-4 text-xs text-muted shadow-card">
                <p>
                    Menampilkan {{ $talenta->firstItem() }}–{{ $talenta->lastItem() }} dari {{ number_format($talenta->total()) }} talenta
                </p>
                <div>
                    {{ $talenta->links() }}
                </div>
            </div>
        @endif
    </main>

    <x-footer />

    <script>
    (function () {
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fmt = new Intl.NumberFormat('id-ID');

        document.querySelectorAll('.count-up').forEach(function (el) {
        const target = parseInt(el.dataset.count, 10) || 0;
        const duration = Math.min(5000, Math.round(650 + 800 * Math.log10(target + 1)));
            if (reduce || target === 0) {
                el.textContent = fmt.format(target);
                return;
            }

            const start = performance.now();
            el.textContent = fmt.format(0);

            function tick(now) {
                const t = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - t, 3); // ease-out cubic
                el.textContent = fmt.format(Math.round(target * eased));
                if (t < 1) requestAnimationFrame(tick);
                else el.textContent = fmt.format(target);
            }
            requestAnimationFrame(tick);
        });
    })();

    (function () {
        const words = document.querySelectorAll('.rotator-word');
        if (words.length < 2 || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        let active = 0;
        setInterval(function () {
            const current = words[active];
            current.classList.remove('is-active');
            current.classList.add('is-leave');      // turun ke bawah

            active = (active + 1) % words.length;
            const next = words[active];

            next.classList.remove('is-leave');
            next.classList.add('rotator-word'); 
            void next.offsetWidth;              

            next.classList.add('is-active');    
        }, 2400);
    })();

    (function () {
        const cards = document.querySelectorAll('.reveal-card');
        if (!cards.length) return;

        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Fallback: tampilkan semua kalau motion dimatikan / browser tanpa IO
        if (reduce || !('IntersectionObserver' in window)) {
            cards.forEach(function (c) { c.classList.add('is-visible'); });
            return;
        }

        const io = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;

                const i = Array.prototype.indexOf.call(cards, entry.target);
                entry.target.style.animationDelay = Math.min(i, 6) * 80 + 'ms';

                const card = entry.target;
                card.classList.add('is-visible');
                card.classList.add('animate-swipe-up');

                
                function cleanup(e) {
                    if (e.target !== card || e.animationName !== 'swipe-up') return;
                    card.classList.remove('animate-swipe-up');
                    card.style.animationDelay = '';
                    card.removeEventListener('animationend', cleanup);
                }
                card.addEventListener('animationend', cleanup);

                observer.unobserve(card); // animasi hanya sekali
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

        cards.forEach(function (c) { io.observe(c); });
    })();
</script>
</body>
</html>
