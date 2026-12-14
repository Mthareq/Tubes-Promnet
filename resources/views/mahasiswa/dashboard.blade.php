@extends('layouts.mahasiswa')

@section('title', 'Dashboard & Portofolio')

@section('content')
@php
    $tabLabel = [
        'semua' => 'Semua',
        'terverifikasi' => 'Terverifikasi',
        'menunggu' => 'Menunggu Validasi',
        'revisi' => 'Perlu Revisi',
    ];
    $totalCatatan = $organisasiCount + $lombaCount;
    $initial = collect(explode(' ', trim($nama)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $publikUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa', ['nim' => $nim])
        : url('publik/profil-mahasiswa?nim=' . urlencode((string) $nim));
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Overview</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Dashboard Portofolio Mahasiswa</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="bukaModalQrProfil()"
                    class="flex h-[34px] items-center gap-2 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink transition hover:border-brand">
                <svg class="h-4 w-4 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
                Salin Tautan / QR Profil
            </button>
            <a href="{{ route('mahasiswa.ekspor-cv') }}" target="_blank"
               class="flex h-[34px] items-center gap-2 rounded-xl border border-sky bg-white px-3 text-xs font-medium text-brand no-underline transition hover:bg-sky/20">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/></svg>
                Ekspor CV / Portofolio (PDF)
            </a>
            <button type="button" data-buka-modal="proyek"
                    class="flex h-8 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-medium text-white transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Aktivitas
            </button>
        </div>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan keterangan &ldquo;Belum ada data&rdquo;.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        {{-- Profil & kesiapan portofolio --}}
        <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
            <div class="relative h-24 overflow-hidden bg-gradient-to-r from-brand to-sky">
                @if (! empty($bannerProfilUrl))
                    <img src="{{ $bannerProfilUrl }}" alt="Banner {{ $nama }}" class="h-full w-full object-cover">
                @endif
            </div>
            <div class="flex flex-col gap-6 px-6 pb-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="relative z-10 -mt-12 flex-1">
                    <div class="grid h-24 w-24 place-items-center overflow-hidden rounded-full border-4 border-gold bg-white font-display text-2xl font-semibold text-brand shadow-card">
                        @if (! empty($fotoProfilUrl))
                            <img src="{{ $fotoProfilUrl }}" alt="Foto profil {{ $nama }}" class="h-full w-full object-cover">
                        @else
                            {{ $initial ?: 'MH' }}
                        @endif
                    </div>
                    <h2 class="mt-4 font-display text-2xl font-bold text-ink">{{ $nama }}</h2>
                    <p class="mt-1 inline-flex rounded-full bg-ice px-3 py-1 text-xs font-medium text-brand">NIM {{ $nim }}</p>
                    <p class="mt-1 inline-flex rounded-full bg-ice px-3 py-1 text-xs font-medium text-brand">Angkatan {{ $angkatan }}</p>
                    <p class="mt-3 max-w-xl whitespace-pre-line text-sm text-muted">{{ $headline }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        @forelse ($keahlian as $skill)
                            <span class="rounded-full bg-ice/70 px-3 py-1 text-[11px] font-medium text-brand">{{ is_array($skill) ? ($skill['nama'] ?? '') : $skill }}</span>
                        @empty
                            <span class="text-xs text-muted">Belum ada data keahlian.</span>
                        @endforelse
                        <button type="button" class="rounded-full border border-sky px-3 py-1 text-[11px] font-semibold text-brand transition hover:bg-sky/20">Edit Keahlian</button>
                    </div>
                </div>

                <div class="w-full rounded-xl bg-cream/70 p-4 lg:w-[340px]">
                    <p class="text-xs font-medium text-muted">Total Poin Keaktifan</p>
                    <div class="mt-1 flex items-center justify-between gap-3">
                        <p class="font-display text-2xl font-bold text-brand">{{ number_format($totalPoin) }} Poin Terverifikasi</p>
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 2.5 5.5L20 9l-4 4 1 6-5-3-5 3 1-6-4-4 5.5-.5L12 3Z"/></svg>
                        </span>
                    </div>
                    <div class="mt-4">
                        <p class="text-[11px] font-medium text-muted">Kelengkapan Profil Publik: {{ $profilLengkap }}%</p>
                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-line">
                            <div class="h-full rounded-full bg-brand" @style(['width: ' . $profilLengkap . '%'])></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan aktivitas & validasi --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Aktivitas Terverifikasi</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#D9F5EA] text-[#1B7A57]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($terverifikasi) }} Kegiatan</p>
                <p class="mt-2 text-[11px] text-muted">Tampil di Profil Publik</p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Menunggu Validasi Dosen/Admin</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($menunggu) }} Kegiatan</p>
                <p class="mt-2 text-[11px] text-muted">Dalam antrean pemeriksaan</p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Pengalaman Proyek</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($proyekCount) }} Proyek</p>
                <p class="mt-2 text-[11px] text-muted">Penelitian &amp; Mandiri</p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Organisasi &amp; Prestasi</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-6h6v6"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($totalCatatan) }} Catatan</p>
                <p class="mt-2 text-[11px] text-muted">Kemakom &amp; Lomba Nasional</p>
            </div>
        </section>

        {{-- Linimasa & aksi cepat --}}
        <section class="grid gap-4 xl:grid-cols-[65fr_35fr]">
            <div class="rounded-card border border-line bg-white p-6 shadow-card">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="font-display text-base font-bold text-ink">Linimasa Portofolio &amp; Status Pengajuan</h2>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($tabLabel as $key => $label)
                            <a href="{{ route('mahasiswa.dashboard', ['status' => $key]) }}"
                               class="rounded-full px-3 py-1.5 text-[11px] font-semibold no-underline transition{{ $statusFilter === $key ? ' bg-brand text-white' : ' bg-cream text-muted hover:text-brand' }}">
                                {{ $label }} ({{ $tabCounts[$key] }})
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($timeline as $item)
                        <article class="rounded-xl border border-line p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">{{ $item['kategori'] }}</span>
                                <span class="rounded-full px-3 py-1 text-[11px] font-semibold{{ $item['status'] === 'terverifikasi' ? ' bg-gold/40 text-[#271900]' : ($item['status'] === 'revisi' ? ' bg-red-50 text-red-700' : ' bg-cream text-brand') }}">
                                    {{ $item['status_label'] }}
                                </span>
                            </div>
                            <h3 class="mt-3 font-display text-sm font-bold text-ink">{{ $item['judul'] }}</h3>
                            <p class="mt-1 text-xs text-muted">{{ $item['meta'] }}</p>
                            <p class="mt-1 text-[11px] text-muted">{{ $item['validator'] }} • {{ $item['waktu'] }}</p>

                            @if ($item['status'] === 'revisi' && $item['catatan'])
                                <p class="mt-2 rounded-lg bg-red-50 px-3 py-2 text-[11px] text-red-700">Catatan: {{ $item['catatan'] }}</p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                @if ($item['file_bukti'] !== '')
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($item['file_bukti']) }}" target="_blank" rel="noopener"
                                       class="rounded-lg border border-sky px-3 py-1.5 text-[11px] font-semibold text-brand no-underline transition hover:bg-sky/20">Lihat Bukti</a>
                                @else
                                    <span class="text-[11px] text-muted">Belum ada data bukti</span>
                                @endif
                                <a href="{{ url('mahasiswa/'.$item['slug'].'/'.$item['aktivitas_id'].'/edit') }}"
                                   class="rounded-lg border border-line px-3 py-1.5 text-[11px] font-semibold text-muted no-underline transition hover:border-brand hover:text-brand">Edit</a>
                            </div>
                        </article>
                    @empty
                        <p class="py-10 text-center text-sm text-muted">Belum ada data.</p>
                    @endforelse
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Aksi Cepat Tambah Portofolio</h2>
                    <div class="mt-4 space-y-2">
                        @foreach ([
                            ['kategori' => 'proyek', 'label' => 'Unggah Pengalaman Proyek', 'warna' => 'bg-brand text-white'],
                            ['kategori' => 'organisasi', 'label' => 'Catat Aktivitas Organisasi', 'warna' => 'bg-sky text-brand'],
                            ['kategori' => 'lomba', 'label' => 'Tambah Lomba & Prestasi', 'warna' => 'bg-gold text-[#271900]'],
                        ] as $aksi)
                            <button type="button" data-buka-modal="{{ $aksi['kategori'] }}"
                                    class="flex h-[70px] w-full items-center gap-3 rounded-xl border border-line px-4 text-xs font-semibold transition hover:border-brand">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg {{ $aksi['warna'] }}">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                                <span class="flex-1 text-left">{{ $aksi['label'] }}</span>
                                <svg class="h-4 w-4 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Notifikasi Validasi Terbaru</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($notifikasi as $notif)
                            <div class="flex items-start gap-3 border-b border-line/70 pb-4 last:border-0 last:pb-0">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg{{ $notif['status'] === 'terverifikasi' ? ' bg-[#D9F5EA] text-[#1B7A57]' : ' bg-gold text-[#271900]' }}">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                </span>
                                <div>
                                    <p class="text-xs text-ink">{{ $notif['teks'] }}</p>
                                    <p class="mt-1 text-[11px] text-muted">{{ $notif['waktu'] }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-muted">Belum ada data.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Modal Tambah Aktivitas (layer "Fitur tambah aktivitas") --}}
    <x-modal-tambah-aktivitas :dosen="$dosenList" />

    {{-- Modal Salin Tautan & QR Profil --}}
    <div id="modal-qr-profil" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="qr-modal-title">
        <div class="w-full max-w-md rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="qr-modal-title" class="font-display text-base font-bold text-ink">Bagikan Profil Publik</h3>
                    <p class="mt-0.5 text-xs text-muted">Pindai QR Code atau salin tautan portofolio terverifikasi Anda.</p>
                </div>
                <button type="button" onclick="tutupModalQrProfil()" class="grid h-8 w-8 place-items-center rounded-lg text-muted hover:bg-cream hover:text-ink" aria-label="Tutup modal">&times;</button>
            </div>

            <div class="mt-5 flex flex-col items-center rounded-2xl border border-line bg-cream/40 p-5 text-center">
                <div class="rounded-xl border border-line bg-white p-3 shadow-sm">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($publikUrl) }}"
                         alt="QR Code Profil {{ $nama }}"
                         class="h-44 w-44">
                </div>
                <p class="mt-3 font-display text-sm font-bold text-ink">{{ $nama }}</p>
                <p class="text-[11px] text-muted">NIM {{ $nim }} &bull; Pendidikan Ilmu Komputer</p>
            </div>

            <div class="mt-4">
                <label for="dashboard-publik-url" class="block text-[11px] font-semibold text-ink">Tautan Portofolio Publik</label>
                <div class="mt-1.5 flex items-center gap-2">
                    <input id="dashboard-publik-url" type="text" value="{{ $publikUrl }}" readonly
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
                <a href="{{ $publikUrl }}" target="_blank"
                   class="inline-flex h-9 items-center rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand no-underline transition hover:bg-ice/50">
                    Buka Profil Publik
                </a>
                <a href="https://api.qrserver.com/v1/create-qr-code/?size=400x400&data={{ urlencode($publikUrl) }}"
                   download="qr-profil-{{ $nim }}.png" target="_blank"
                   class="inline-flex h-9 items-center rounded-xl bg-gold px-4 text-xs font-bold text-[#271900] no-underline transition hover:brightness-95">
                    Unduh QR Code
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function salinTautanQr() {
        const input = document.getElementById('dashboard-publik-url');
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
@endsection
