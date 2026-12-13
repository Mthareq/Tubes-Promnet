<!DOCTYPE html>
<html lang="id">
<head>
    @include('components.header')
    <title>{{ $found && $mahasiswa ? $mahasiswa->nama.' — Portofolio Publik' : 'Profil Mahasiswa' }} — SIPKPM</title>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <x-navbar active="beranda" />

    <main class="mx-auto max-w-6xl space-y-6 px-5 py-8 lg:px-8">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Profil mahasiswa tidak dapat dimuat saat ini.
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('publik.beranda') }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-brand no-underline hover:underline">
                &larr; Kembali ke Direktori Talenta
            </a>

            @if ($found && $mahasiswa)
                <button type="button"
                        onclick="navigator.clipboard?.writeText(window.location.href); this.textContent='Tautan Tersalin!'; setTimeout(() => this.textContent='Salin Tautan Portofolio', 1500);"
                        class="flex h-9 items-center rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand transition hover:bg-ice/50">
                    Salin Tautan Portofolio
                </button>
            @endif
        </div>

        @if (! $found || ! $mahasiswa)
            <div class="rounded-card border border-line bg-white p-12 text-center shadow-card">
                <h1 class="font-display text-xl font-bold text-ink">Profil Mahasiswa Tidak Ditemukan</h1>
                <p class="mt-2 text-xs text-muted">Mahasiswa yang Anda cari belum terdaftar atau belum aktif di direktori publik.</p>
                <a href="{{ route('publik.beranda') }}"
                   class="mt-5 inline-flex h-10 items-center rounded-xl bg-brand px-5 text-xs font-semibold text-white no-underline hover:bg-brand-dark">
                    Jelajahi Direktori Talenta
                </a>
            </div>
        @else
            @php
                $initial = collect(explode(' ', trim($mahasiswa->nama)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                    ->implode('');
            @endphp

            {{-- Profile Hero Card --}}
            <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
                <div class="flex h-32 items-start justify-end bg-gradient-to-r from-brand via-brand-dark to-sky p-5">
                    @if ($total_terverifikasi > 0)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gold px-3.5 py-1 text-xs font-bold text-[#271900] shadow-card">
                            &#10003;
                        </span>
                    @endif
                </div>

                <div class="-mt-14 flex flex-col gap-6 px-6 pb-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
                    <div class="flex-1">
                        <div class="grid h-28 w-28 place-items-center rounded-full border-4 border-gold bg-white font-display text-3xl font-bold text-brand shadow-card">
                            {{ $initial ?: 'MH' }}
                        </div>

                        <h1 class="mt-4 font-display text-2xl font-bold text-ink sm:text-3xl">{{ $mahasiswa->nama }}</h1>
                        <p class="mt-1 inline-flex rounded-full bg-ice px-3 py-1 text-xs font-semibold text-brand">
                            NIM {{ $mahasiswa->nim }}
                        </p>
                        <p class="mt-1 inline-flex rounded-full bg-ice px-3 py-1 text-xs font-semibold text-brand">
                            Angkatan {{ $mahasiswa->angkatan }}
                        </p>
                        <p class="mt-1 inline-flex rounded-full bg-ice px-3 py-1 text-xs font-semibold text-brand">
                            Pendidikan Ilmu Komputer
                        </p>

                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink">
                            {{ $mahasiswa->bio_headline ?: 'Mahasiswa Program Studi Pendidikan Ilmu Komputer.' }}
                        </p>

                        @if (count($skills) > 0)
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($skills as $skill)
                                    <span class="rounded-full bg-ice/80 px-3 py-1 text-xs font-medium text-brand">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="w-full shrink-0 rounded-2xl border border-line bg-cream/60 p-5 lg:w-72">
                        <p class="text-xs font-medium text-muted">Total Poin Keaktifan Sah</p>
                        <p class="mt-1 font-display text-3xl font-bold text-brand">{{ number_format($total_poin) }} Poin</p>
                        <p class="mt-2 text-xs text-muted">{{ $total_terverifikasi }} Aktivitas Terverifikasi</p>

                        @if ($mahasiswa->pengguna?->email_institusi || $mahasiswa->kontak)
                            <div class="mt-4 space-y-1 border-t border-line pt-3 text-xs text-ink">
                                @if ($mahasiswa->pengguna?->email_institusi)
                                    <p class="truncate">Email: <strong>{{ $mahasiswa->pengguna->email_institusi }}</strong></p>
                                @endif
                                @if ($mahasiswa->kontak)
                                    <p class="truncate">Kontak: <strong>{{ $mahasiswa->kontak }}</strong></p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Ringkasan 3 Kategori --}}
            <section class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-card border border-line bg-white p-5 shadow-card">
                    <p class="text-xs font-medium text-muted">Pengalaman Proyek Terverifikasi</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand">{{ $proyek->count() }} Proyek</p>
                </div>
                <div class="rounded-card border border-line bg-white p-5 shadow-card">
                    <p class="text-xs font-medium text-muted">Organisasi &amp; Kepanitiaan</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ $organisasi->count() }} Aktivitas</p>
                </div>
                <div class="rounded-card border border-line bg-white p-5 shadow-card">
                    <p class="text-xs font-medium text-muted">Lomba &amp; Prestasi</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ $lomba->count() }} Prestasi</p>
                </div>
            </section>

            {{-- 3. Lomba & Prestasi --}}
            <section class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-lg font-bold text-ink">Lomba &amp; Prestasi Terverifikasi</h2>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @forelse ($lomba as $l)
                        <article class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-ice px-2.5 py-0.5 text-[11px] font-semibold text-brand">{{ $l->tingkatLabel() }}</span>
                                <span class="rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                    &#10003; Verified (+{{ $l->validasi?->poin ?? 0 }} Poin)
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-base font-bold text-ink">{{ $l->nama_kompetisi }}</h3>
                            <p class="mt-0.5 text-xs text-muted">
                                {{ $l->peringkat_juara ?: 'Peserta' }} • {{ $l->penyelenggara }} ({{ $l->tahun }})
                            </p>
                            @if ($l->dosen)
                                <p class="mt-2 text-[11px] font-medium text-brand">Dosen Pembimbing: {{ $l->dosen->nama_lengkap }}</p>
                            @endif
                        </article>
                    @empty
                        <p class="py-6 text-center text-xs text-muted md:col-span-2">Belum ada catatan prestasi terverifikasi.</p>
                    @endforelse
                </div>
            </section>

            {{-- 1. Pengalaman Proyek --}}
            <section class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-lg font-bold text-ink">Pengalaman Proyek Terverifikasi</h2>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @forelse ($proyek as $p)
                        <article class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-ice px-2.5 py-0.5 text-[11px] font-semibold text-brand">{{ $p->jenisLabel() }}</span>
                                <span class="rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                    &#10003; Verified (+{{ $p->validasi?->poin ?? 0 }} Poin)
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-base font-bold text-ink">{{ $p->judul_proyek }}</h3>
                            <p class="mt-0.5 text-xs text-muted">{{ $p->peran }} {{ $p->durasi }}</p>
                            @if (! empty($p->deskripsi))
                                <p class="mt-2 text-xs leading-relaxed text-ink">{{ $p->deskripsi }}</p>
                            @endif
                            @if ($p->dosen)
                                <p class="mt-2 text-[11px] font-medium text-brand">Divalidasi oleh: {{ $p->dosen->nama_lengkap }}</p>
                            @endif
                        </article>
                    @empty
                        <p class="py-6 text-center text-xs text-muted">Belum ada pengalaman proyek terverifikasi.</p>
                    @endforelse
                </div>
            </section>

            {{-- 2. Organisasi & Kepanitiaan --}}
            <section class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-lg font-bold text-ink">Organisasi &amp; Kepanitiaan Terverifikasi</h2>

                <div class="mt-4 space-y-4">
                    @forelse ($organisasi as $o)
                        <article class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-ice px-2.5 py-0.5 text-[11px] font-semibold text-brand">{{ $o->lingkupLabel() }}</span>
                                <span class="rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                    &#10003; Disahkan Prodi (+{{ $o->validasi?->poin ?? 0 }} Poin)
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-base font-bold text-ink">{{ $o->jabatan }} — {{ $o->nama_organisasi }}</h3>
                            <p class="mt-0.5 text-xs text-muted">{{ $o->periode }}</p>
                            @if ($o->kontribusiBersih() !== '')
                                <p class="mt-2 text-xs leading-relaxed text-ink">{{ $o->kontribusiBersih() }}</p>
                            @endif
                        </article>
                    @empty
                        <p class="py-6 text-center text-xs text-muted">Belum ada pengalaman organisasi terverifikasi.</p>
                    @endforelse
                </div>
            </section>

            
        @endif
    </main>

    <footer class="mt-12 border-t border-line bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-4 px-5 py-8 text-xs text-muted sm:flex-row sm:items-center lg:px-8">
            <p class="font-jakarta text-sm font-bold text-brand">SIPKPM — Pendidikan Ilmu Komputer</p>
            <p>&copy; {{ date('Y') }} SIPKPM Pendidikan Ilmu Komputer</p>
        </div>
    </footer>
</body>
</html>
