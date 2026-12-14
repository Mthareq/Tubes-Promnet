<!DOCTYPE html>
<html lang="id">
<script>document.documentElement.classList.add('js');</script>
<head>
    @include('components.header')
    <title>Statistik &amp; Capaian Prodi — SIPKPM</title>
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
        .hero-vector-float { animation: heroFloatSlow 9s ease-in-out infinite; }
        .hero-vector-dash { stroke-dasharray: 12 10; animation: heroDashFlow 14s linear infinite; }
        .hero-node-pulse { transform-box: fill-box; transform-origin: center; animation: heroPulseNode 4s ease-in-out infinite; }
        .hero-node-pulse-delay { transform-box: fill-box; transform-origin: center; animation: heroPulseNode 4s ease-in-out 1.8s infinite; }
        @media (prefers-reduced-motion: reduce) {
            .hero-vector-float, .hero-vector-dash, .hero-node-pulse, .hero-node-pulse-delay { animation: none; }
        }

        /* Kartu disembunyikan hanya kalau JS aktif — aman jika JS mati */
        html.js .reveal-card:not(.is-visible) { opacity: 0; }

        @media (prefers-reduced-motion: reduce) {
            html.js .reveal-card:not(.is-visible) { opacity: 1; }
            .animate-swipe-up,
            .animate-slide-in-left,
            .animate-slide-in-right { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <x-navbar active="statistik" />

    @php
        $profilPublikBase = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
            ? route('publik.profil-mahasiswa')
            : url('publik/profil-mahasiswa');

        $maxBar = max(1, (int) $chartAngkatan->map(fn ($r) => max($r['proyek'], $r['organisasi'], $r['lomba']))->max());

        $totalLombaDist = max(1, array_sum($tingkatCounts));
        $pctInt = ($tingkatCounts['internasional'] / $totalLombaDist) * 100;
        $pctNas = ($tingkatCounts['nasional'] / $totalLombaDist) * 100;
        $pctReg = ($tingkatCounts['regional'] / $totalLombaDist) * 100;
        $akhirNas = $pctInt + $pctNas;
        $akhirReg = $akhirNas + $pctReg;

        $maxSkill = max(1, (int) ($topSkills->max('jumlah') ?? 1));
    @endphp

    {{-- Hero Statistik & Capaian Prodi --}}
    <section class="relative flex min-h-[340px] items-center overflow-hidden bg-gradient-to-br from-brand via-brand-dark to-navy pb-14 text-white md:h-[340px]">
        <div class="pointer-events-none absolute inset-0 opacity-25" aria-hidden="true">
            <svg class="hero-vector-float h-full w-full" viewBox="0 0 1440 420" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="hero-vector-dash" d="M-40 100 L260 190 L580 85 L920 205 L1240 100 L1480 175" stroke="#8ECDDD" stroke-width="2"/>
                <path class="hero-vector-dash" d="M-40 250 L210 340 L520 230 L860 330 L1180 225 L1480 315" stroke="#8ECDDD" stroke-width="2"/>
                <path d="M220 -20 L220 440 M540 -20 L540 440 M880 -20 L880 440 M1200 -20 L1200 440" stroke="#8ECDDD" stroke-width="1.2" stroke-opacity="0.4"/>
                <circle class="hero-node-pulse" cx="260" cy="190" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse-delay" cx="580" cy="85" r="7" fill="#FFCC70"/>
                <circle class="hero-node-pulse" cx="920" cy="205" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse-delay" cx="1240" cy="100" r="8" fill="#FFCC70"/>
            </svg>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-7xl flex-col justify-between gap-8 px-5 py-8 lg:flex-row lg:items-center lg:px-8">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gold px-3.5 py-1 text-[11px] font-bold text-[#271900]">
                    Data Terbuka &amp; Rekam Jejak Terverifikasi
                </span>
                <h1 class="mt-4 font-display text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                    Statistik Keaktifan &amp; Capaian Prestasi Program Studi
                </h1>
                <p class="mt-3 text-xs leading-relaxed text-ice/90 sm:text-sm">
                    Visualisasi agregat potensi, produktivitas proyek, partisipasi organisasi (Kemakom/UKM), dan prestasi mahasiswa Pendidikan Ilmu Komputer yang telah divalidasi.
                </p>
            </div>

            {{-- Filter Periode Akademik Card --}}
            <div class="group relative w-full max-w-sm rounded-2xl bg-white p-5 text-ink shadow-soft transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-semibold text-ink">Filter Periode Akademik</span>
                    <span class="text-muted">Pembaruan: {{ now()->translatedFormat('M Y') }}</span>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ([
                        'semua' => 'Semua Periode',
                        '2026' => '2026/2027',
                        '2025' => '2025/2026',
                    ] as $key => $label)
                        <a href="{{ route('publik.statistik', ['periode' => (string) $key]) }}"
                           class="rounded-full px-3.5 py-1.5 text-[11px] font-semibold no-underline transition {{ (string) $periode === (string) $key ? 'bg-brand text-white shadow-sm' : 'bg-cream text-ink hover:bg-ice' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('publik.beranda') }}"
                   class="mt-4 flex h-10 w-full items-center justify-center rounded-xl bg-gold text-xs font-bold text-[#271900] no-underline transition hover:brightness-95">
                    Jelajahi Direktori Talenta &rarr;
                </a>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    <main class="relative z-20 mx-auto -mt-10 max-w-7xl space-y-6 px-5 pb-12 lg:px-8">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink shadow-card">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong>.
            </div>
        @endif

        {{-- 4 Kartu Ringkasan --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="reveal-card group relative rounded-card border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-medium text-muted">Total Aktivitas Terverifikasi</p>
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-ice text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-2xl font-bold text-ink">
                    <span class="count-up tabular-nums" data-count="{{ $stats['total_capaian'] }}">{{ number_format($stats['total_capaian']) }}</span> Karya &amp; Kegiatan
                </p>
                <p class="mt-1.5 text-[11px] font-medium text-muted">Rekam jejak resmi prodi</p>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>

            <article class="reveal-card group relative rounded-card border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-medium text-muted">Tingkat Keaktifan Mahasiswa</p>
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-ice text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-2xl font-bold text-ink">
                    <span class="count-up tabular-nums" data-count="{{ $stats['partisipasi_persen'] }}">{{ number_format($stats['partisipasi_persen'], 1) }}</span> %
                </p>
                <p class="mt-1.5 text-[11px] text-muted">{{ $stats['mahasiswa_berkontribusi'] }} dari {{ $stats['mahasiswa_aktif'] }} mahasiswa aktif berkarya</p>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>

            <article class="reveal-card group relative rounded-card border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-medium text-muted">Prestasi Lomba Tervalidasi</p>
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-gold/40 text-[#271900]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M12 13v4M8 21h8"/></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-2xl font-bold text-ink">
                    <span class="count-up tabular-nums" data-count="{{ $stats['total_lomba'] }}">{{ number_format($stats['total_lomba']) }}</span> Prestasi
                </p>
                <p class="mt-1.5 text-[11px] text-muted">{{ $stats['prestasi_nas_int'] }} tingkat Nasional &amp; Internasional</p>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>

            <article class="reveal-card group relative rounded-card border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-medium text-muted">Proyek &amp; Pengabdian Dosen-Mahasiswa</p>
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-ice text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-2xl font-bold text-ink">
                    <span class="count-up tabular-nums" data-count="{{ $stats['total_proyek'] }}">{{ number_format($stats['total_proyek']) }}</span> Proyek
                </p>
                <p class="mt-1.5 text-[11px] text-muted">Divalidasi langsung oleh {{ $stats['total_dosen'] }} dosen prodi</p>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>
        </section>

        {{-- Pertumbuhan Capaian per Tahun + Proporsi Tingkat Kompetisi --}}
        <section class="grid gap-6 lg:grid-cols-[1.45fr_1fr]">
            <article class="reveal-card group relative rounded-card border border-line bg-white p-6 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl" data-reveal="left">
                <h2 class="font-display text-base font-bold text-ink">Pertumbuhan Capaian Mahasiswa per Tahun &amp; Kategori</h2>
                <p class="mt-1 text-xs text-muted">Perbandingan jumlah aktivitas terverifikasi berdasarkan 3 pilar utama SIPKPM.</p>

                <div class="mt-4 flex flex-wrap items-center gap-4 text-[11px] text-ink">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-brand"></span> Pengalaman Proyek</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-sky"></span> Organisasi &amp; Kepanitiaan</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-gold"></span> Lomba &amp; Prestasi</span>
                </div>

                @if ($chartAngkatan->isEmpty())
                    <p class="py-16 text-center text-sm text-muted">Belum ada data capaian per angkatan.</p>
                @else
                    <div class="mt-6 flex h-56 items-end justify-around gap-4 border-b border-line pb-3">
                        @foreach ($chartAngkatan as $bar)
                            @php
                                $hProyek = max(8, (int) round(($bar['proyek'] / $maxBar) * 165));
                                $hOrg = max(8, (int) round(($bar['organisasi'] / $maxBar) * 165));
                                $hLomba = max(8, (int) round(($bar['lomba'] / $maxBar) * 165));
                            @endphp
                            <div class="flex flex-col items-center gap-2">
                                <div class="flex items-end gap-1.5">
                                    <div class="w-5 rounded-t bg-brand" style="height: {{ $hProyek }}px" title="Proyek: {{ $bar['proyek'] }}"></div>
                                    <div class="w-5 rounded-t bg-sky" style="height: {{ $hOrg }}px" title="Organisasi: {{ $bar['organisasi'] }}"></div>
                                    <div class="w-5 rounded-t bg-gold" style="height: {{ $hLomba }}px" title="Lomba: {{ $bar['lomba'] }}"></div>
                                </div>
                                <span class="text-[11px] font-medium text-muted">{{ $bar['tahun'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-sky [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>

            <article class="reveal-card group relative flex flex-col justify-between rounded-card border border-line bg-white p-6 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl" data-reveal="right">
                <div>
                    <h2 class="font-display text-base font-bold text-ink">Proporsi Tingkat Kompetisi &amp; Prestasi</h2>
                    <p class="mt-1 text-xs text-muted">Sebaran capaian lomba yang telah disahkan.</p>

                    <div class="my-6 grid place-items-center">
                        <div class="grid h-44 w-44 place-items-center rounded-full"
                             @style(["background: conic-gradient(#FFCC70 0% {$pctInt}%, #22668D {$pctInt}% {$akhirNas}%, #8ECDDD {$akhirNas}% {$akhirReg}%, #CBD5E1 {$akhirReg}% 100%)"])>
                            <div class="grid h-28 w-28 place-items-center rounded-full bg-white text-center">
                                <div>
                                    <p class="font-display text-2xl font-bold text-ink">{{ number_format($stats['total_lomba']) }}</p>
                                    <p class="text-[11px] text-muted">Prestasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 text-[11px]">
                    <div class="flex items-center justify-between rounded-lg border border-line px-3 py-2">
                        <span class="inline-flex items-center gap-1.5 text-muted"><span class="h-2 w-2 rounded-full bg-gold"></span> Internasional</span>
                        <strong class="text-ink">{{ $tingkatCounts['internasional'] }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-line px-3 py-2">
                        <span class="inline-flex items-center gap-1.5 text-muted"><span class="h-2 w-2 rounded-full bg-brand"></span> Nasional</span>
                        <strong class="text-ink">{{ $tingkatCounts['nasional'] }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-line px-3 py-2">
                        <span class="inline-flex items-center gap-1.5 text-muted"><span class="h-2 w-2 rounded-full bg-sky"></span> Wilayah / Prov.</span>
                        <strong class="text-ink">{{ $tingkatCounts['regional'] }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-line px-3 py-2">
                        <span class="inline-flex items-center gap-1.5 text-muted"><span class="h-2 w-2 rounded-full bg-slate-300"></span> Lokal / Kampus</span>
                        <strong class="text-ink">{{ $tingkatCounts['lokal'] }}</strong>
                    </div>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-sky [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>
        </section>

        {{-- Pemetaan Keahlian Terpopuler + Sebaran Keaktifan Organisasi --}}
        <section class="grid gap-6 lg:grid-cols-2">
            <article class="reveal-card group relative rounded-card border border-line bg-white p-6 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <h2 class="font-display text-base font-bold text-ink">Pemetaan Keahlian (Skills) Terpopuler Mahasiswa</h2>
                <p class="mt-1 text-xs text-muted">Kompetensi terverifikasi yang paling banyak dikuasai mahasiswa Pendidikan Ilmu Komputer.</p>

                <div class="mt-5 space-y-4">
                    @forelse ($topSkills as $idx => $skill)
                        @php
                            $pct = max(12, (int) round(($skill['jumlah'] / $maxSkill) * 100));
                            $barColor = match ($idx % 3) {
                                0 => 'bg-brand',
                                1 => 'bg-sky',
                                default => 'bg-gold',
                            };
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-ink">{{ $skill['nama'] }}</span>
                                <span class="font-semibold text-brand">{{ $skill['jumlah'] }} Mahasiswa</span>
                            </div>
                            <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-muted">Belum ada data keahlian mahasiswa.</p>
                    @endforelse
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>

            <article class="reveal-card group relative rounded-card border border-line bg-white p-6 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <h2 class="font-display text-base font-bold text-ink">Sebaran Keaktifan Organisasi &amp; Kepanitiaan</h2>
                <p class="mt-1 text-xs text-muted">Partisipasi aktif mahasiswa dalam kepemimpinan, kemahasiswaan, dan komunitas.</p>

                <div class="mt-5 space-y-3">
                    @foreach ([
                        ['label' => 'Himpunan Mahasiswa (Kemakom)', 'count' => $sebaranOrg['kemakom'], 'bg' => 'bg-ice text-brand'],
                        ['label' => 'Unit Kegiatan Mahasiswa (UKM Kampus)', 'count' => $sebaranOrg['ukm'], 'bg' => 'bg-sky/30 text-brand'],
                        ['label' => 'Kepanitiaan Skala Nasional & Kampus', 'count' => $sebaranOrg['kepanitiaan'], 'bg' => 'bg-gold/40 text-[#271900]'],
                        ['label' => 'Organisasi & Komunitas Eksternal', 'count' => $sebaranOrg['eksternal'], 'bg' => 'bg-ice text-brand'],
                    ] as $orgRow)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-line bg-cream/40 px-4 py-3 text-xs">
                            <div class="flex items-center gap-3">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg {{ $orgRow['bg'] }}">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14a5 5 0 0 1 6 6"/>
                                    </svg>
                                </span>
                                <span class="font-semibold text-ink">{{ $orgRow['label'] }}</span>
                            </div>
                            <span class="shrink-0 text-[11px] font-medium text-muted">{{ $orgRow['count'] }} Aktivitas Terverifikasi</span>
                        </div>
                    @endforeach
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </article>
        </section>

        {{-- Prestasi & Karya Terbaru yang Baru Saja Terverifikasi --}}
        <section class="reveal-card rounded-card border border-line bg-white p-6 shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display text-base font-bold text-ink">Prestasi &amp; Karya Terbaru yang Baru Saja Terverifikasi</h2>
                <a href="{{ route('publik.beranda') }}" class="text-xs font-semibold text-brand no-underline hover:underline">
                    Lihat Semua di Direktori &rarr;
                </a>
            </div>

            <div class="mt-4 grid gap-4 md:grid-cols-3">
                @forelse ($terbaru as $item)
                    <a href="{{ $profilPublikBase }}?nim={{ urlencode((string) $item['nim']) }}"
                       class="block rounded-xl border border-line bg-cream/40 p-4 no-underline transition hover:border-brand">
                        <div class="flex items-center justify-between gap-2">
                            <span class="grid h-8 w-8 place-items-center rounded-lg {{ $item['jenis'] === 'lomba' ? 'bg-gold/40 text-[#271900]' : 'bg-ice text-brand' }}">
                                @if ($item['jenis'] === 'lomba')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M12 13v4M8 21h8"/></svg>
                                @else
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                                @endif
                            </span>
                            <span class="rounded-full bg-gold px-2.5 py-0.5 text-[10px] font-bold text-[#271900]">Verified</span>
                        </div>
                        <h3 class="mt-3 text-xs font-bold leading-snug text-ink">{{ $item['judul'] }}</h3>
                        <p class="mt-1.5 text-[11px] text-muted">{{ $item['sub'] }}</p>
                    </a>
                @empty
                    <p class="py-8 text-center text-xs text-muted md:col-span-3">Belum ada prestasi atau karya terverifikasi terbaru.</p>
                @endforelse
            </div>
        </section>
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
                const animClass = card.dataset.reveal === 'left' ? 'animate-slide-in-left'
                    : card.dataset.reveal === 'right' ? 'animate-slide-in-right'
                    : 'animate-swipe-up';

                card.classList.add('is-visible');
                card.classList.add(animClass);

                
                function cleanup(e) {
                    if (e.target !== card) return;
                    if (!/swipe-up|slide-in-(left|right)/.test(e.animationName)) return;
                    card.classList.remove(animClass);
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
