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
                @php
                    $publikUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
                        ? route('publik.profil-mahasiswa', ['nim' => $mahasiswa->nim])
                        : url('publik/profil-mahasiswa?nim=' . urlencode((string) $mahasiswa->nim));
                @endphp
                <button type="button"
                        onclick="bukaModalQrProfil()"
                        class="flex h-9 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand transition hover:bg-ice/50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
                    Salin Tautan / QR Profil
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
                <div class="relative flex h-32 items-start justify-end overflow-hidden bg-gradient-to-r from-brand via-brand-dark to-sky p-5">
                    @if ($mahasiswa->bannerProfilUrl())
                        <img src="{{ $mahasiswa->bannerProfilUrl() }}" alt="Banner {{ $mahasiswa->nama }}" class="absolute inset-0 h-full w-full object-cover">
                    @endif
                    @if ($total_terverifikasi > 0)
                        <span class="relative z-10 inline-flex items-center gap-1.5 rounded-full bg-gold px-3.5 py-1 text-xs font-bold text-[#271900] shadow-card">
                            &#10003;
                        </span>
                    @endif
                </div>

                <div class="relative z-10 -mt-14 flex flex-col gap-6 px-6 pb-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
                    <div class="flex-1">
                        <div class="grid h-28 w-28 place-items-center overflow-hidden rounded-full border-4 border-gold bg-white font-display text-3xl font-bold text-brand shadow-card">
                            @if ($mahasiswa->fotoProfilUrl())
                                <img src="{{ $mahasiswa->fotoProfilUrl() }}" alt="Foto {{ $mahasiswa->nama }}" class="h-full w-full object-cover">
                            @else
                                {{ $initial ?: 'MH' }}
                            @endif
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

    <x-footer />

    @if ($found && $mahasiswa)
        {{-- Modal Salin Tautan & QR Profil --}}
        <div id="modal-qr-profil" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="qr-modal-title">
            <div class="w-full max-w-md rounded-2xl border border-line bg-white p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 id="qr-modal-title" class="font-display text-base font-bold text-ink">Bagikan Profil Publik</h3>
                        <p class="mt-0.5 text-xs text-muted">Pindai QR Code atau salin tautan portofolio terverifikasi ini.</p>
                    </div>
                    <button type="button" onclick="tutupModalQrProfil()" class="grid h-8 w-8 place-items-center rounded-lg text-muted hover:bg-cream hover:text-ink" aria-label="Tutup modal">&times;</button>
                </div>

                <div class="mt-5 flex flex-col items-center rounded-2xl border border-line bg-cream/40 p-5 text-center">
                    <div class="rounded-xl border border-line bg-white p-3 shadow-sm">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($publikUrl) }}"
                             alt="QR Code Profil {{ $mahasiswa->nama }}"
                             class="h-44 w-44">
                    </div>
                    <p class="mt-3 font-display text-sm font-bold text-ink">{{ $mahasiswa->nama }}</p>
                    <p class="text-[11px] text-muted">NIM {{ $mahasiswa->nim }} &bull; Pendidikan Ilmu Komputer</p>
                </div>

                <div class="mt-4">
                    <label for="publik-share-url" class="block text-[11px] font-semibold text-ink">Tautan Portofolio Publik</label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input id="publik-share-url" type="text" value="{{ $publikUrl }}" readonly
                               class="h-9 min-w-0 flex-1 rounded-xl border border-line bg-cream/40 px-3 text-[11px] text-ink outline-none">
                        <button type="button" id="btn-salin-url-qr" onclick="salinTautanQr()"
                                class="h-9 shrink-0 rounded-xl bg-brand px-3.5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                            Salin
                        </button>
                    </div>
                    <p id="status-salin-qr" class="mt-1.5 hidden text-[11px] font-medium text-[#1B7A57]">
                        Tautan profil berhasil disalin ke clipboard!
                    </p>
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t border-line pt-4">
                    <button type="button" onclick="tutupModalQrProfil()"
                            class="inline-flex h-9 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink transition hover:bg-cream">
                        Tutup
                    </button>
                    <a href="https://api.qrserver.com/v1/create-qr-code/?size=400x400&data={{ urlencode($publikUrl) }}"
                       download="qr-profil-{{ $mahasiswa->nim }}.png" target="_blank"
                       class="inline-flex h-9 items-center rounded-xl bg-gold px-4 text-xs font-bold text-[#271900] no-underline transition hover:brightness-95">
                        Unduh QR Code
                    </a>
                </div>
            </div>
        </div>

        <script>
            function salinTautanQr() {
                const input = document.getElementById('publik-share-url');
                const btn = document.getElementById('btn-salin-url-qr');
                const status = document.getElementById('status-salin-qr');
                if (!input) return;

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(input.value);
                } else {
                    input.select();
                    document.execCommand('copy');
                }

                if (status) status.classList.remove('hidden');
                if (btn) {
                    btn.textContent = 'Tersalin!';
                    setTimeout(() => { btn.textContent = 'Salin'; }, 1800);
                }
            }

            function bukaModalQrProfil() {
                const modal = document.getElementById('modal-qr-profil');
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                salinTautanQr();
            }

            function tutupModalQrProfil() {
                const modal = document.getElementById('modal-qr-profil');
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        </script>
    @endif
</body>
</html>
