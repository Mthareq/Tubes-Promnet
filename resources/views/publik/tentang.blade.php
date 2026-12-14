<!DOCTYPE html>
<html lang="id">
<script>document.documentElement.classList.add('js');</script>
<head>
    @include('components.header')
    <title>Tentang SIPKPM — Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa</title>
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
            .animate-swipe-up { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <x-navbar active="tentang" />

    {{-- Hero Tentang SIPKPM --}}
    <section class="relative flex min-h-[340px] items-center overflow-hidden bg-gradient-to-br from-brand via-brand-dark to-navy pb-14 text-white md:h-[340px]">
        <div class="pointer-events-none absolute inset-0 opacity-25" aria-hidden="true">
            <svg class="hero-vector-float h-full w-full" viewBox="0 0 1440 420" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="hero-vector-dash" d="M-40 110 L260 200 L580 90 L920 215 L1240 105 L1480 185" stroke="#8ECDDD" stroke-width="2"/>
                <path class="hero-vector-dash" d="M-40 260 L210 350 L520 240 L860 340 L1180 235 L1480 325" stroke="#8ECDDD" stroke-width="2"/>
                <path d="M200 -20 L200 440 M520 -20 L520 440 M860 -20 L860 440 M1180 -20 L1180 440" stroke="#8ECDDD" stroke-width="1.2" stroke-opacity="0.4"/>
                <circle class="hero-node-pulse" cx="260" cy="200" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse-delay" cx="580" cy="90" r="7" fill="#FFCC70"/>
                <circle class="hero-node-pulse" cx="920" cy="215" r="6" fill="#8ECDDD"/>
                <circle class="hero-node-pulse-delay" cx="1240" cy="105" r="8" fill="#FFCC70"/>
            </svg>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-5 py-8 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex font-display items-center gap-2 rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold text-ice">
                    <span class="h-2 w-2 rounded-full bg-gold"></span>
                    Tentang Sistem
                </span>
                <p class="mt-2 text-xs leading-relaxed text-mute sm:text-sm">
                <h1 class="mt-3 font-display text-3xl font-display font-bold tracking-tight sm:text-4xl">
                    Sistem Informasi Pemantauan Keaktifan &amp; Rekam Prestasi Mahasiswa
                </h1>
                <p class="mt-2.5 text-sm font-display leading-relaxed text-ice/90">
                    SIPKPM menyatukan portofolio proyek, pengalaman organisasi, dan prestasi lomba mahasiswa ke dalam satu rekam jejak akademik terverifikasi yang dapat diakses oleh mitra, perekrut, dan masyarakat umum.
                </p>

                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ route('publik.beranda') }}"
                       class="flex h-9 items-center font-display rounded-xl bg-gold px-5 text-xs font-bold text-[#271900] no-underline transition hover:brightness-95">
                        Jelajahi Direktori Talenta
                    </a>
                    <a href="{{ route('publik.statistik') }}"
                       class="flex h-9 font-display items-center rounded-xl border border-white/30 bg-white/10 px-5 text-xs font-semibold text-white no-underline transition hover:bg-white/20">
                        Lihat Statistik Prodi
                    </a>
                </div>
            </div>
        </div>
    </section>

    <main class="relative z-20 mx-auto -mt-10 max-w-7xl space-y-10 px-5 pb-10 lg:px-8">
        {{-- Ringkasan Statistik (Floating Grid) --}}
        <section class="grid gap-4 sm:grid-cols-3">
            <div class="reveal-card group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-ice text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">{{ number_format($ringkasan['mahasiswa']) }} Mahasiswa</p>
                    <p class="mt-0.5 text-[11px] leading-relaxed font-display text-muted">Mahasiswa Aktif Pendidikan Ilmu Komputer</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>

            <div class="reveal-card group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky/25 text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="m16 11 2 2 4-4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">{{ number_format($ringkasan['dosen']) }} Dosen</p>
                    <p class="mt-0.5 text-[11px] font-display leading-relaxed text-muted">Dosen Validator Pembimbing &amp; Prodi</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>

            <div class="reveal-card group relative flex items-start gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold/25 text-[#9a6700]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-bold leading-snug text-ink">{{ number_format($ringkasan['terverifikasi']) }} Aktivitas</p>
                    <p class="mt-0.5 text-[11px] font-display leading-relaxed text-muted">Aktivitas Terverifikasi &amp; Disahkan Prodi</p>
                </div>
                <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
            </div>
        </section>

        @if ($ringkasan['dbError'])
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink shadow-card">
                Database belum dapat diakses. Menampilkan statistik ringkas <strong>0</strong>.
            </div>
        @endif

        {{-- 1. Latar Belakang & Inovasi Solusi --}}
        <section>
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-display text-2xl font-bold text-ink">Latar Belakang &amp; Inovasi Solusi</h2>
                <p class="mt-2 text-xs leading-relaxed text-mute font-display sm:text-sm">
                    Menjawab tantangan pendataan dan visibilitas rekam jejak kemahasiswaan secara terpadu.
                </p>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                {{-- Tantangan Sebelumnya --}}
                <article class="reveal-tw js:opacity-0 motion-reduce:animate-none group relative rounded-card border border-line bg-white p-6 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl" data-reveal="left">
                    <div class="flex items-center justify-between gap-3 border-b border-line pb-4">
                        <h3 class="font-display text-base font-bold text-ink">Tantangan Sebelumnya</h3>
                        <span class="rounded-full bg-gold/30 px-3 py-1 text-[11px] font-semibold text-[#271900]">Kondisi Awal</span>
                    </div>

                    <div class="mt-5 space-y-5 text-xs">
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gold/25 text-[#271900]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-ink">Arsip Portofolio Terfragmentasi</p>
                                <p class="mt-1 leading-relaxed text-muted">Sertifikat lomba dan bukti kegiatan tersimpan terpisah sehingga menyulitkan penyusunan portofolio saat melamar magang, karier, maupun beasiswa.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gold/25 text-[#271900]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-ink">Minimnya Rekam Jejak Tervalidasi</p>
                                <p class="mt-1 leading-relaxed text-muted">Mitra eksternal dan dosen kesulitan memverifikasi keabsahan klaim keterlibatan proyek atau keahlian mahasiswa.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gold/25 text-[#271900]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-ink">Keterbatasan Visibilitas Kelembagaan</p>
                                <p class="mt-1 leading-relaxed text-muted">Belum tersedianya basis data terpadu yang merekam keaktifan mahasiswa di himpunan (Kemakom), UKM, maupun organisasi eksternal.</p>
                            </div>
                        </div>
                    </div>
                    <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
                </article>

                {{-- Solusi Terpadu SIPKPM --}}
                <article class="reveal-tw js:opacity-0 motion-reduce:animate-none group relative rounded-card border border-sky/60 bg-white p-6 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl" data-reveal="right">
                    <div class="flex items-center justify-between gap-3 border-b border-line pb-4">
                        <h3 class="font-display text-base font-bold text-brand">Solusi Terpadu SIPKPM</h3>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">Ekosistem Digital</span>
                    </div>

                    <div class="mt-5 space-y-5 text-xs">
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ice text-brand">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-ink">Etalase Portofolio Ala LinkedIn</p>
                                <p class="mt-1 leading-relaxed text-muted">Mahasiswa membangun profil profesional mandiri lengkap dengan daftar keahlian (skills), linimasa proyek, dan ekspor CV PDF.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ice text-brand">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-ink">Stempel Kepercayaan Dosen &amp; Prodi</p>
                                <p class="mt-1 leading-relaxed text-muted">Setiap proyek, organisasi, dan prestasi diverifikasi langsung oleh dosen pembimbing dan Admin Prodi untuk menerbitkan lencana Verified.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ice text-brand">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-ink">Direktori Talenta Terbuka</p>
                                <p class="mt-1 leading-relaxed text-muted">Masyarakat umum dan perekrut dapat menelusuri profil serta capaian mahasiswa secara terbuka tanpa perlu login.</p>
                            </div>
                        </div>
                    </div>
                    <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-sky [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
                </article>
            </div>
        </section>

        {{-- 2. Ekosistem Kolaboratif 4 Peran Pengguna --}}
        <section>
            <h2 class="text-center font-display text-2xl font-bold text-ink">Ekosistem Kolaboratif 4 Peran Pengguna</h2>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['nama' => 'Mahasiswa', 'tag' => 'Kreator Portofolio', 'iconBg' => 'bg-ice text-brand', 'tagBg' => 'bg-ice text-brand', 'desc' => 'Mengelola profil publik, mengunggah riwayat proyek, organisasi (Kemakom/UKM), dan prestasi beserta bukti sertifikat, serta mengunduh CV PDF.'],
                    ['nama' => 'Dosen', 'tag' => 'Validator Akademik', 'iconBg' => 'bg-gold/35 text-[#271900]', 'tagBg' => 'bg-cream text-ink', 'desc' => 'Meninjau klaim keterlibatan mahasiswa pada proyek penelitian, pengabdian, maupun bimbingan lomba dengan validasi satu klik.'],
                    ['nama' => 'Admin Prodi', 'tag' => 'Pengelola & Pengesah', 'iconBg' => 'bg-brand text-white', 'tagBg' => 'bg-gold/30 text-[#271900]', 'desc' => 'Mengelola master data sivitas, memvalidasi dokumen administratif organisasi/lomba mandiri, menetapkan poin keaktifan, dan menyusun laporan prodi.'],
                    ['nama' => 'Masyarakat Umum', 'tag' => 'Pencari Talenta', 'iconBg' => 'bg-ice text-brand', 'tagBg' => 'bg-ice/60 text-brand', 'desc' => 'Menjelajahi direktori mahasiswa, mencari talenta berdasarkan keahlian, dan melihat profil terverifikasi secara terbuka tanpa login.'],
                ] as $role)
                    <article class="reveal-card group relative rounded-card border border-line bg-white p-5 shadow-card transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl">
                        <div class="flex items-center justify-between gap-2">
                            <span class="grid h-10 w-10 place-items-center rounded-xl {{ $role['iconBg'] }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            </span>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $role['tagBg'] }}">{{ $role['tag'] }}</span>
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-ink">{{ $role['nama'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $role['desc'] }}</p>
                        @if ($role['nama'] === 'Mahasiswa' || $role['nama'] === 'Admin Prodi')
                            <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-sky [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
                        @else
                            <span class="pointer-events-none absolute -inset-[3px] rounded-[19px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
                        @endif  
                    </article>
                @endforeach
            </div>
        </section>

        {{-- 3. Bagaimana Alur Validasi Kredibel Bekerja? --}}
        <section class="reveal-card rounded-card border border-line bg-white p-6 shadow-card lg:p-8">
            <h2 class="text-center font-display text-xl font-bold text-ink">Bagaimana Alur Validasi Kredibel Bekerja?</h2>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['no' => '01', 'judul' => 'Unggah Aktivitas & Bukti', 'desc' => 'Mahasiswa menginput kegiatan dan melampirkan sertifikat atau SK.', 'iconBg' => 'bg-ice text-brand'],
                    ['no' => '02', 'judul' => 'Tinjauan Dosen Terkait', 'desc' => 'Notifikasi terkirim ke dosen pembimbing untuk verifikasi keterlibatan.', 'iconBg' => 'bg-gold/35 text-[#271900]'],
                    ['no' => '03', 'judul' => 'Pengesahan & Poin Admin', 'desc' => 'Admin Prodi memeriksa kelengkapan dokumen dan menetapkan bobot poin.', 'iconBg' => 'bg-ice text-brand'],
                    ['no' => '04', 'judul' => 'Tayang Lencana Verified', 'desc' => 'Portofolio terbit secara publik dengan lencana terverifikasi resmi.', 'iconBg' => 'bg-gold text-[#271900]'],
                ] as $step)
                    <div class="group relative rounded-xl border border-line bg-cream/40 p-4 transition-all duration-300 ease-out hover:-translate-y-1.5 hover:bg-white hover:shadow-xl">
                        <div class="flex items-center justify-between">
                            <span class="grid h-8 w-8 place-items-center rounded-lg {{ $step['iconBg'] }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                            </span>
                            <span class="font-display text-xs font-bold text-muted">{{ $step['no'] }}</span>
                        </div>
                        <h3 class="mt-3 text-xs font-bold text-ink">{{ $step['judul'] }}</h3>
                        <p class="mt-1 text-[11px] leading-relaxed text-muted">{{ $step['desc'] }}</p>
                        <span class="pointer-events-none absolute -inset-[3px] rounded-[15px] border-[3px] border-gold [clip-path:inset(0_100%_0_0)] transition-[clip-path] duration-300 ease-out group-hover:[clip-path:inset(0_0_0_0)]" aria-hidden="true"></span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 4. Banner CTA Program Studi Pendidikan Ilmu Komputer --}}
        <section class="reveal-card flex flex-col justify-between gap-6 rounded-card bg-brand p-6 text-white shadow-card lg:flex-row lg:items-center lg:p-8">
            <div class="flex items-start gap-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/>
                    </svg>
                </span>
                <div>
                    <h2 class="font-display text-lg font-bold text-white">Program Studi Pendidikan Ilmu Komputer</h2>
                    <p class="mt-1 max-w-2xl text-xs leading-relaxed text-ice/90">
                        Fakultas Pendidikan Matematika dan Ilmu Pengetahuan Alam (FPMIPA) — Universitas Pendidikan Indonesia. Dikembangkan sebagai wujud transformasi digital tata kelola portofolio dan pemantauan prestasi mahasiswa.
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-3">
                <a href="{{ route('publik.beranda') }}"
                   class="flex h-10 items-center rounded-xl bg-gold px-5 text-xs font-bold text-[#271900] no-underline transition hover:brightness-95">
                    Jelajahi Direktori Mahasiswa
                </a>
                <a href="{{ route('publik.statistik') }}"
                   class="flex h-10 items-center rounded-xl border border-white/40 bg-transparent px-5 text-xs font-semibold text-white no-underline transition hover:bg-white/10">
                    Lihat Statistik Prodi
                </a>
            </div>
        </section>
    </main>

    <x-footer />

    <script>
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

                // Lepaskan animasi setelah selesai agar efek hover tetap bekerja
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

    // Versi full-Tailwind: state awal & reduced-motion memakai utilitas, bukan CSS kustom
    (function () {
        const cards = document.querySelectorAll('.reveal-tw');
        if (!cards.length) return;

        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

        function reveal(card) {
            card.classList.remove('js:opacity-0');
            if (reduce || !('IntersectionObserver' in window)) return;

            const anim = card.dataset.reveal === 'right' ? 'animate-slide-in-right' : 'animate-slide-in-left';
            card.classList.add(anim);

            function cleanup(e) {
                if (e.target !== card || !/slide-in-(left|right)/.test(e.animationName)) return;
                card.classList.remove(anim);
                card.removeEventListener('animationend', cleanup);
            }
            card.addEventListener('animationend', cleanup);
        }

        if (reduce || !('IntersectionObserver' in window)) {
            cards.forEach(reveal);
            return;
        }

        const io = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                reveal(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

        cards.forEach(function (c) { io.observe(c); });
    })();
    </script>
</body>
</html>
