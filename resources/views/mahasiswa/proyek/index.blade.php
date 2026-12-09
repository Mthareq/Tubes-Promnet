@extends('layouts.mahasiswa')

@section('title', 'Portofolio Pengalaman Proyek')

@section('content')
<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Pengalaman Proyek</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Portofolio Pengalaman Proyek</h1>
        </div>

        <button type="button" onclick="document.getElementById('modal-tambah-proyek').classList.remove('hidden')"
                class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Pengalaman Proyek
        </button>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan daftar proyek kosong.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        {{-- Ringkasan & Filter Proyek --}}
        <section class="rounded-card border border-line bg-white p-5 shadow-card">
            <div class="flex flex-wrap items-center gap-3 border-b border-line pb-4 text-xs">
                <span class="font-medium text-muted">Total Proyek: <strong class="text-ink">{{ $stats['total'] }}</strong></span>
                <span class="text-line">|</span>
                <span class="rounded-full bg-ice px-3 py-1 font-semibold text-brand">Terverifikasi Dosen: {{ $stats['terverifikasi'] }}</span>
                <span class="rounded-full bg-gold/60 px-3 py-1 font-semibold text-[#271900]">Menunggu Validasi: {{ $stats['menunggu'] }}</span>
                <span class="text-line">|</span>
                <span class="font-medium text-muted">Proyek Mandiri: <strong class="text-brand">{{ $stats['mandiri'] }}</strong></span>
            </div>

            <form method="GET" action="{{ route('mahasiswa.proyek') }}" class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari judul proyek, peran, atau deskripsi..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="jenis" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Jenis</option>
                        <option value="penelitian" @selected($filters['jenis'] === 'penelitian')>Proyek Penelitian</option>
                        <option value="pengabdian" @selected($filters['jenis'] === 'pengabdian')>Pengabdian Masyarakat</option>
                        <option value="mandiri" @selected($filters['jenis'] === 'mandiri')>Proyek Mandiri</option>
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

        {{-- Daftar Pengalaman Proyek --}}
        <section class="space-y-4">
            @forelse ($proyek as $item)
                @php
                    $status = $item->validasi?->status_dosen ?? 'menunggu';
                    $poin = (int) ($item->validasi?->poin ?? 0);
                    $bukti = $item->validasi?->file_bukti ?? '';
                @endphp

                <article class="rounded-card border border-line bg-white p-6 shadow-card">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <span class="inline-flex rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                            {{ $item->jenisLabel() }}
                        </span>

                        @if ($status === 'disetujui')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                Terverifikasi • +{{ $poin }} Poin
                            </span>
                        @elseif ($status === 'revisi')
                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-[11px] font-semibold text-red-700">
                                Perlu Revisi
                            </span>
                        @elseif ($status === 'tidak_perlu')
                            <span class="inline-flex rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                                Mandiri (Menunggu Pengesahan Prodi)
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-gold/50 px-3 py-1 text-[11px] font-semibold text-[#271900]">
                                Menunggu Validasi Dosen
                            </span>
                        @endif
                    </div>

                    <h2 class="mt-3 font-display text-lg font-bold text-ink">{{ $item->judul_proyek }}</h2>
                    <p class="mt-1 text-xs font-medium text-muted">{{ $item->peran }} • {{ $item->durasi }}</p>

                    @if ($item->dosen)
                        <div class="mt-3 rounded-xl bg-ice/50 px-4 py-2.5 text-xs font-medium text-brand">
                            {{ $status === 'disetujui' ? 'Divalidasi oleh Dosen Pembimbing:' : 'Menandai Validator:' }}
                            <strong>{{ $item->dosen->nama_lengkap }}</strong>
                        </div>
                    @endif

                    @if (! empty($item->deskripsi))
                        <p class="mt-3 text-xs leading-relaxed text-ink">{{ $item->deskripsi }}</p>
                    @endif

                    @if ($status === 'revisi' && ! empty($item->validasi?->catatan_revisi))
                        <div class="mt-3 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                            Catatan Revisi: {{ $item->validasi->catatan_revisi }}
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center justify-end gap-4 border-t border-line pt-4 text-xs font-semibold">
                        @if (! empty($bukti))
                            <a href="{{ asset('storage/'.$bukti) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 text-brand no-underline hover:underline">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                                </svg>
                                Pratinjau Bukti
                            </a>
                        @endif

                        <a href="{{ route('mahasiswa.proyek.edit', $item) }}"
                           class="inline-flex items-center gap-1.5 text-ink no-underline hover:text-brand">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                            Edit
                        </a>

                        <form method="POST" action="{{ route('mahasiswa.proyek.destroy', $item) }}"
                              onsubmit="return confirm('Hapus pengalaman proyek {{ addslashes($item->judul_proyek) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 text-red-600 hover:underline">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-card border border-line bg-white p-12 text-center shadow-card">
                    <p class="text-sm text-muted">Belum ada pengalaman proyek yang tercatat.</p>
                    <button type="button" onclick="document.getElementById('modal-tambah-proyek').classList.remove('hidden')"
                            class="mt-4 inline-flex h-10 items-center rounded-xl bg-brand px-5 text-xs font-semibold text-white hover:bg-brand-dark">
                        + Tambah Pengalaman Proyek Pertama
                    </button>
                </div>
            @endforelse
        </section>
    </div>
</div>

{{-- Modal Popup Tambah Pengalaman Proyek --}}
<div id="modal-tambah-proyek"
     class="fixed inset-0 z-50 {{ $errors->any() ? '' : 'hidden' }} flex items-center justify-center overflow-y-auto bg-navy/50 p-4">
    <div class="w-full max-w-2xl rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between border-b border-line pb-4">
            <div>
                <h2 class="font-display text-lg font-bold text-ink">Tambah Pengalaman Proyek</h2>
                <p class="mt-0.5 text-xs text-muted">Catat pengalaman proyek penelitian, pengabdian, atau proyek mandiri Anda.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-tambah-proyek').classList.add('hidden')"
                    class="grid h-8 w-8 place-items-center rounded-lg text-lg text-muted hover:bg-cream hover:text-ink" aria-label="Tutup modal">
                &times;
            </button>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('mahasiswa.proyek.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="modal_judul_proyek" class="block text-xs font-semibold text-ink">Judul Proyek <span class="text-red-500">*</span></label>
                <input id="modal_judul_proyek" type="text" name="judul_proyek" value="{{ old('judul_proyek') }}" required
                       placeholder="Contoh: Pengembangan Platform Pembelajaran Adaptif Berbasis Web"
                       class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="modal_jenis" class="block text-xs font-semibold text-ink">Jenis Proyek <span class="text-red-500">*</span></label>
                    <select id="modal_jenis" name="jenis" required
                            class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                        <option value="penelitian" @selected(old('jenis') === 'penelitian')>Proyek Penelitian</option>
                        <option value="pengabdian" @selected(old('jenis') === 'pengabdian')>Pengabdian Masyarakat</option>
                        <option value="mandiri" @selected(old('jenis') === 'mandiri')>Proyek Mandiri</option>
                    </select>
                </div>

                <div>
                    <label for="modal_dosen_id" class="block text-xs font-semibold text-ink">Dosen Pembimbing / Validator</label>
                    <select id="modal_dosen_id" name="dosen_id"
                            class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                        <option value="">— Tanpa Dosen (Proyek Mandiri) —</option>
                        @foreach ($dosenList as $id => $namaDosen)
                            <option value="{{ $id }}" @selected((string) old('dosen_id') === (string) $id)>{{ $namaDosen }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="modal_peran" class="block text-xs font-semibold text-ink">Peran dalam Proyek <span class="text-red-500">*</span></label>
                    <input id="modal_peran" type="text" name="peran" value="{{ old('peran') }}" required
                           placeholder="Contoh: Lead Frontend Developer"
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div>
                    <label for="modal_durasi" class="block text-xs font-semibold text-ink">Durasi / Periode <span class="text-red-500">*</span></label>
                    <input id="modal_durasi" type="text" name="durasi" value="{{ old('durasi') }}" required
                           placeholder="Contoh: Sep 2026 – Des 2026 (4 Bulan)"
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>
            </div>

            <div>
                <label for="modal_deskripsi" class="block text-xs font-semibold text-ink">Deskripsi Singkat &amp; Kontribusi</label>
                <textarea id="modal_deskripsi" name="deskripsi" rows="3"
                          placeholder="Jelaskan ruang lingkup proyek, teknologi yang digunakan, serta kontribusi Anda..."
                          class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label for="modal_file_bukti" class="block text-xs font-semibold text-ink">Dokumen Bukti (PDF / JPG / PNG, maks. 10MB)</label>
                <input id="modal_file_bukti" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="mt-1.5 block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            </div>

            <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                <button type="button" onclick="document.getElementById('modal-tambah-proyek').classList.add('hidden')"
                        class="h-10 rounded-xl border border-line px-4 text-xs font-semibold text-muted hover:text-ink">
                    Batal
                </button>
                <button type="submit"
                        class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                    Simpan Proyek
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
