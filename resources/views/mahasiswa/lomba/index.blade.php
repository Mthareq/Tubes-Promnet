@extends('layouts.mahasiswa')

@section('title', 'Etalase Lomba & Prestasi')

@section('content')
<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Lomba &amp; Prestasi</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Etalase Lomba &amp; Prestasi</h1>
        </div>

        <button type="button" onclick="document.getElementById('modal-tambah-prestasi').classList.remove('hidden')"
                class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Catatan Prestasi
        </button>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan etalase prestasi kosong.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        {{-- Ringkasan & Filter Prestasi --}}
        <section class="rounded-card border border-line bg-white p-5 shadow-card">
            <div class="flex flex-wrap items-center gap-3 border-b border-line pb-4 text-xs">
                <span class="font-medium text-muted">Total Prestasi: <strong class="text-ink">{{ $stats['total'] }}</strong></span>
                <span class="text-line">|</span>
                <span class="rounded-full bg-gold px-3 py-1 font-bold text-[#271900]">Tingkat Nasional &amp; Internasional: {{ $stats['nasional_internasional'] }}</span>
                <span class="rounded-full bg-sky/40 px-3 py-1 font-semibold text-brand">Tingkat Wilayah / Lokal: {{ $stats['wilayah_lokal'] }}</span>
                <span class="text-line">|</span>
                <span class="font-medium text-muted">Total Poin Prestasi: <strong class="text-brand">{{ number_format($stats['total_poin']) }} Poin</strong></span>
            </div>

            <form method="GET" action="{{ route('mahasiswa.lomba') }}" class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari nama kompetisi, penyelenggara, atau peringkat..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="tingkat" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Tingkat</option>
                        <option value="internasional" @selected($filters['tingkat'] === 'internasional')>Internasional</option>
                        <option value="nasional" @selected($filters['tingkat'] === 'nasional')>Nasional</option>
                        <option value="regional" @selected($filters['tingkat'] === 'regional')>Regional / Wilayah</option>
                        <option value="lokal" @selected($filters['tingkat'] === 'lokal')>Lokal / Kampus</option>
                    </select>

                    <select name="tahun" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Tahun</option>
                        @foreach ($tahunList as $thn)
                            <option value="{{ $thn }}" @selected((string) $filters['tahun'] === (string) $thn)>{{ $thn }}</option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Status</option>
                        <option value="disetujui" @selected($filters['status'] === 'disetujui')>Terverifikasi</option>
                        <option value="menunggu" @selected($filters['status'] === 'menunggu')>Menunggu Validasi</option>
                        <option value="revisi" @selected($filters['status'] === 'revisi')>Perlu Revisi</option>
                    </select>
                </div>
            </form>
        </section>

        {{-- Etalase Prestasi Mahasiswa (Grid 2 Kolom) --}}
        <section class="grid gap-5 lg:grid-cols-2">
            @forelse ($lomba as $item)
                @php
                    $status = $item->validasi?->status_dosen ?? 'menunggu';
                    $poin = (int) ($item->validasi?->poin ?? 0);
                    $bukti = $item->validasi?->file_bukti ?? '';
                @endphp

                <article class="flex flex-col justify-between rounded-card border border-line bg-white p-6 shadow-card">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold/60 text-[#271900]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a3 3 0 0 0 3 3M16 6h3v2a3 3 0 0 1-3 3"/><path d="M12 13v4M8 21h8"/>
                                </svg>
                            </span>

                            @if (! empty($item->peringkat_juara))
                                <span class="rounded-full bg-gold/40 px-2.5 py-1 text-[11px] font-semibold text-[#271900]">
                                    {{ $item->peringkat_juara }}
                                </span>
                            @endif

                            <span class="rounded-full bg-ice px-2.5 py-1 text-[11px] font-semibold text-brand">
                                {{ $item->tingkatLabel() }}
                            </span>
                        </div>

                        <div class="mt-3">
                            @if ($status === 'disetujui')
                                <span class="inline-flex rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                    Terverifikasi • +{{ $poin }} Poin
                                </span>
                            @elseif ($status === 'revisi')
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-[11px] font-semibold text-red-700">
                                    Perlu Revisi
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-gold/40 px-3 py-1 text-[11px] font-semibold text-[#271900]">
                                    {{ $item->dosen ? 'Menunggu Validasi Dosen' : 'Menunggu Pengesahan Prodi' }}
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-3 font-display text-lg font-bold text-ink">{{ $item->nama_kompetisi }}</h2>
                        <p class="mt-1 text-xs text-muted">{{ $item->penyelenggara }} • Tahun {{ $item->tahun }}</p>

                        <div class="mt-4 rounded-xl px-3.5 py-2.5 text-xs {{ $item->dosen ? 'bg-ice/50 text-brand' : 'bg-cream text-muted' }}">
                            @if ($item->dosen)
                                {{ $status === 'disetujui' ? 'Dosen Pembimbing:' : 'Menandai Pembimbing:' }}
                                <strong>{{ $item->dosen->nama_lengkap }}</strong>
                            @else
                                Partisipasi Mandiri (Tanpa Dosen Pembimbing)
                            @endif
                        </div>

                        @if ($status === 'revisi' && ! empty($item->validasi?->catatan_revisi))
                            <div class="mt-3 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
                                Catatan Revisi: {{ $item->validasi->catatan_revisi }}
                            </div>
                        @endif
                    </div>

                    <div class="mt-5 border-t border-line pt-4">
                        @if (! empty($bukti))
                            <a href="{{ asset('storage/'.$bukti) }}" target="_blank"
                               class="mb-3 inline-flex items-center gap-1.5 rounded-lg border border-line bg-cream/40 px-3 py-1.5 text-[11px] font-medium text-brand no-underline hover:border-brand">
                                {{ basename($bukti) }}
                            </a>
                        @endif

                        <div class="flex flex-wrap items-center gap-4 text-xs font-semibold">
                            @if (! empty($bukti))
                                <a href="{{ asset('storage/'.$bukti) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-brand no-underline hover:underline">
                                    Pratinjau
                                </a>
                            @endif

                            <a href="{{ route('mahasiswa.lomba.edit', $item) }}"
                               class="inline-flex items-center gap-1 text-ink no-underline hover:text-brand">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('mahasiswa.lomba.destroy', $item) }}"
                                  onsubmit="return confirm('Hapus catatan prestasi {{ addslashes($item->nama_kompetisi) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-card border border-line bg-white p-12 text-center shadow-card lg:col-span-2">
                    <p class="text-sm text-muted">Belum ada catatan lomba atau prestasi yang tercatat.</p>
                    <button type="button" onclick="document.getElementById('modal-tambah-prestasi').classList.remove('hidden')"
                            class="mt-4 inline-flex h-10 items-center rounded-xl bg-brand px-5 text-xs font-semibold text-white hover:bg-brand-dark">
                        + Tambah Catatan Prestasi Pertama
                    </button>
                </div>
            @endforelse
        </section>
    </div>
</div>

{{-- Modal Popup Tambah Catatan Prestasi (sesuai layer FigCraft "SIPKPM — Modal Tambah Catatan Prestasi") --}}
<div id="modal-tambah-prestasi"
     class="fixed inset-0 z-50 {{ $errors->any() ? '' : 'hidden' }} flex items-start justify-center overflow-y-auto bg-navy/55 p-4 sm:items-center">
    <div class="my-6 w-full max-w-[720px] overflow-hidden rounded-[20px] border border-line bg-white shadow-soft">
        <div class="h-1.5 w-full bg-brand"></div>

        {{-- Modal Header --}}
        <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
            <div class="flex items-start gap-3.5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold text-[#271900] shadow-card">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a3 3 0 0 0 3 3M16 6h3v2a3 3 0 0 1-3 3"/><path d="M12 13v4M8 21h8"/>
                    </svg>
                </span>
                <div>
                    <h2 class="font-display text-lg font-bold text-ink">Tambah Catatan Lomba &amp; Prestasi</h2>
                    <p class="mt-0.5 text-xs text-muted">Lengkapi detail capaian kompetisi dan unggah sertifikat bukti untuk proses validasi.</p>
                </div>
            </div>

            <button type="button" onclick="tutupModalPrestasi()"
                    class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-line text-base text-muted transition hover:bg-cream hover:text-ink"
                    aria-label="Tutup modal">
                &times;
            </button>
        </div>

        <form id="form-tambah-prestasi" method="POST" action="{{ route('mahasiswa.lomba.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="max-h-[72vh] space-y-6 overflow-y-auto px-6 py-5">
                @if ($errors->any())
                    <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 1. Informasi Kompetisi & Capaian --}}
                <div class="space-y-4">
                    <h3 class="font-display text-sm font-bold text-brand">1. Informasi Kompetisi &amp; Capaian</h3>

                    <div>
                        <label for="modal_nama_kompetisi" class="block text-xs font-semibold text-ink">Nama Kompetisi / Lomba <span class="text-red-500">*</span></label>
                        <input id="modal_nama_kompetisi" type="text" name="nama_kompetisi" value="{{ old('nama_kompetisi') }}" required
                               placeholder="Contoh: GEMASTIK XVIII — Divisi Desain Pengalaman Pengguna (UI/UX)"
                               class="mt-1.5 h-10 w-full rounded-xl border border-brand/50 px-3.5 text-xs text-ink outline-none transition focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-[1.65fr_1fr]">
                        <div>
                            <label for="modal_penyelenggara" class="block text-xs font-semibold text-ink">Penyelenggara Kompetisi <span class="text-red-500">*</span></label>
                            <div class="relative mt-1.5">
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/>
                                </svg>
                                <input id="modal_penyelenggara" type="text" name="penyelenggara" value="{{ old('penyelenggara') }}" required
                                       placeholder="Contoh: Pusat Prestasi Nasional (Puspresnas)"
                                       class="h-10 w-full rounded-xl border border-line pl-9 pr-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                            </div>
                        </div>

                        <div>
                            <label for="modal_tahun" class="block text-xs font-semibold text-ink">Tahun Perolehan <span class="text-red-500">*</span></label>
                            <select id="modal_tahun" name="tahun" required
                                    class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                                @foreach (range((int) date('Y') + 1, 2020) as $yr)
                                    <option value="{{ $yr }}" @selected((int) old('tahun', date('Y')) === $yr)>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Segmented Pill Selector: Tingkat Kompetisi --}}
                    <div>
                        <label class="block text-xs font-semibold text-ink">Tingkat Kompetisi <span class="text-red-500">*</span></label>
                        @php($tingkatDipilih = old('tingkat', 'nasional'))
                        <input type="hidden" id="modal_tingkat_input" name="tingkat" value="{{ $tingkatDipilih }}">

                        <div class="mt-1.5 grid grid-cols-2 gap-1.5 rounded-xl bg-cream p-1 sm:grid-cols-4">
                            @foreach ([
                                'lokal' => 'Lokal / Kampus',
                                'regional' => 'Wilayah / Provinsi',
                                'nasional' => 'Nasional',
                                'internasional' => 'Internasional',
                            ] as $val => $lbl)
                                <button type="button"
                                        data-tingkat-pill="{{ $val }}"
                                        onclick="pilihTingkatKompetisi('{{ $val }}')"
                                        class="rounded-lg px-3 py-2 text-xs font-semibold transition {{ $tingkatDipilih === $val ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-ink' }}">
                                    {{ $lbl }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="modal_peringkat" class="block text-xs font-semibold text-ink">Peringkat / Capaian Juara <span class="text-red-500">*</span></label>
                            <select id="modal_peringkat" name="peringkat_juara"
                                    class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                                @foreach (['Juara 1', 'Juara 2', 'Juara 3', 'Harapan / Best Category', 'Finalis', 'Peserta / Delegasi'] as $rank)
                                    <option value="{{ $rank }}" @selected(old('peringkat_juara', 'Juara 2') === $rank)>{{ $rank }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="modal_peran_tim" class="block text-xs font-semibold text-ink">Kategori / Peran Tim</label>
                            <select id="modal_peran_tim" name="peran_tim"
                                    class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                                <option value="Ketua Tim">Ketua Tim</option>
                                <option value="Anggota Tim">Anggota Tim</option>
                                <option value="Individu / Solo">Individu / Solo</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- 2. Dosen Pembimbing (Opsional — untuk Validasi) --}}
                <div class="rounded-xl border border-sky/60 bg-ice/40 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="modal_dosen_lomba" class="text-xs font-semibold text-ink">Dosen Pembimbing (Opsional — untuk Validasi)</label>
                        <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-medium text-brand">
                            <input id="modal_tanpa_dosen" type="checkbox" name="tanpa_dosen" value="1"
                                   onchange="toggleDosenPembimbing(this.checked)"
                                   class="h-3.5 w-3.5 rounded border-brand text-brand">
                            Tanpa Dosen Pembimbing (Partisipasi Mandiri)
                        </label>
                    </div>

                    <select id="modal_dosen_lomba" name="dosen_id"
                            class="mt-2.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                        <option value="">— Pilih Dosen Pembimbing —</option>
                        @foreach ($dosenList as $dsn)
                            <option value="{{ $dsn->id }}" @selected((string) old('dosen_id') === (string) $dsn->id)>
                                {{ $dsn->nama_lengkap }}{{ $dsn->nip ? ' (NIP. '.$dsn->nip.')' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <p class="mt-2.5 flex items-start gap-1.5 text-[11px] text-brand">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M12 16v-4M12 8h.01"/>
                        </svg>
                        <span>Jika memilih dosen pembimbing, notifikasi validasi otomatis dikirim ke dosen terkait sebelum pengesahan poin oleh Admin Prodi.</span>
                    </p>
                </div>

                {{-- 3. Deskripsi Singkat & Dokumen Bukti --}}
                <div class="space-y-4">
                    <h3 class="font-display text-sm font-bold text-brand">3. Deskripsi Singkat &amp; Dokumen Bukti</h3>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="modal_deskripsi_lomba" class="text-xs font-semibold text-ink">Deskripsi Singkat Karya / Kontribusi (Tampil di Profil Publik)</label>
                            <span id="modal_deskripsi_counter" class="text-[11px] text-muted">0/300</span>
                        </div>
                        <textarea id="modal_deskripsi_lomba" name="deskripsi_karya" rows="3" maxlength="300"
                                  oninput="document.getElementById('modal_deskripsi_counter').textContent = this.value.length + '/300'"
                                  placeholder="Jelaskan secara singkat inovasi, proyek, atau kontribusi Anda dalam kompetisi ini..."
                                  class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">{{ old('deskripsi_karya') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink">Unggah Sertifikat / Piagam Prestasi <span class="text-red-500">*</span></label>

                        <label for="modal_file_bukti_lomba"
                               class="mt-1.5 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-sky bg-cream/60 px-4 py-6 text-center transition hover:bg-cream">
                            <svg class="h-7 w-7 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 16V4m0 0-4 4m4-4 4 4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                            </svg>
                            <p class="mt-2 text-xs font-semibold text-ink">Klik untuk memilih berkas atau seret sertifikat ke sini</p>
                            <p class="mt-1 text-[11px] text-muted">Format yang didukung: PDF, JPG, atau PNG (Maksimal ukuran file 5 MB).</p>
                            <input id="modal_file_bukti_lomba" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png,.webp"
                                   onchange="tampilkanPreviewFileLomba(this)" class="hidden">
                        </label>

                        <div id="modal_file_preview" class="mt-2.5 hidden items-center justify-between gap-3 rounded-xl border border-line bg-white px-3.5 py-2.5 text-xs">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-red-50 text-red-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/>
                                    </svg>
                                </span>
                                <span id="modal_file_nama" class="truncate font-medium text-ink"></span>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <span class="grid h-5 w-5 place-items-center rounded-full bg-[#1B7A57] text-[10px] font-bold text-white">&#10003;</span>
                                <button type="button" onclick="hapusFileLomba()" class="text-muted hover:text-red-600" title="Hapus berkas">&times;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Footer (Sticky bottom bar) --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line bg-cream/30 px-6 py-4">
                <p id="modal_status_awal" class="flex items-center gap-1.5 text-[11px] text-muted">
                    <svg class="h-4 w-4 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                    </svg>
                    <span>Status awal setelah dikirim: <strong>Menunggu Validasi</strong></span>
                </p>

                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="tutupModalPrestasi()"
                            class="h-10 rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink transition hover:border-brand">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex h-10 items-center gap-2 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
                        </svg>
                        Simpan &amp; Ajukan Validasi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function tutupModalPrestasi() {
        document.getElementById('modal-tambah-prestasi').classList.add('hidden');
    }

    function pilihTingkatKompetisi(nilai) {
        document.getElementById('modal_tingkat_input').value = nilai;
        document.querySelectorAll('[data-tingkat-pill]').forEach((btn) => {
            const aktif = btn.getAttribute('data-tingkat-pill') === nilai;
            btn.className = 'rounded-lg px-3 py-2 text-xs font-semibold transition ' +
                (aktif ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-ink');
        });
    }

    function toggleDosenPembimbing(tanpaDosen) {
        const select = document.getElementById('modal_dosen_lomba');
        select.disabled = tanpaDosen;
        if (tanpaDosen) {
            select.value = '';
        }
        const statusEl = document.getElementById('modal_status_awal').querySelector('strong');
        statusEl.textContent = tanpaDosen ? 'Menunggu Pengesahan Admin Prodi' : 'Menunggu Validasi';
    }

    function tampilkanPreviewFileLomba(input) {
        const preview = document.getElementById('modal_file_preview');
        const namaEl = document.getElementById('modal_file_nama');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const mb = (file.size / (1024 * 1024)).toFixed(2);
            namaEl.textContent = `${file.name} (${mb} MB)`;
            preview.classList.remove('hidden');
            preview.classList.add('flex');
        }
    }

    function hapusFileLomba() {
        const input = document.getElementById('modal_file_bukti_lomba');
        const preview = document.getElementById('modal_file_preview');
        input.value = '';
        preview.classList.add('hidden');
        preview.classList.remove('flex');
    }
</script>
@endsection
