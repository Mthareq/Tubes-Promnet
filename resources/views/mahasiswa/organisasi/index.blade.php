@extends('layouts.mahasiswa')

@section('title', 'Pengalaman Organisasi & Kepanitiaan')

@section('content')
<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Organisasi</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Pengalaman Organisasi &amp; Kepanitiaan</h1>
        </div>

        <button type="button" onclick="document.getElementById('modal-tambah-organisasi').classList.remove('hidden')"
                class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Pengalaman Organisasi
        </button>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan daftar organisasi kosong.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        {{-- Ringkasan & Filter Organisasi --}}
        <section class="rounded-card border border-line bg-white p-5 shadow-card">
            <div class="flex flex-wrap items-center gap-3 border-b border-line pb-4 text-xs">
                <span class="font-medium text-muted">Total Aktivitas: <strong class="text-ink">{{ $stats['total'] }}</strong></span>
                <span class="text-line">|</span>
                <span class="rounded-full bg-brand px-3 py-1 font-semibold text-white">Himpunan (Kemakom): {{ $stats['kemakom'] }}</span>
                <span class="rounded-full bg-sky/40 px-3 py-1 font-semibold text-brand">UKM &amp; Kepanitiaan Kampus: {{ $stats['kampus'] }}</span>
                <span class="text-line">|</span>
                <span class="font-medium text-muted">Organisasi Eksternal: <strong class="text-ink">{{ $stats['eksternal'] }}</strong></span>
                <span class="rounded-full bg-gold px-3 py-1 font-bold text-[#271900]">Terverifikasi Admin: {{ $stats['terverifikasi'] }}</span>
            </div>

            <form method="GET" action="{{ route('mahasiswa.organisasi') }}" class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari nama organisasi, kepanitiaan, atau jabatan..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="lingkup" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Lingkup</option>
                        <option value="kemakom" @selected($filters['lingkup'] === 'kemakom')>Himpunan Mahasiswa (Kemakom)</option>
                        <option value="kampus" @selected($filters['lingkup'] === 'kampus')>UKM &amp; Kepanitiaan Kampus</option>
                        <option value="eksternal" @selected($filters['lingkup'] === 'eksternal')>Organisasi Eksternal</option>
                    </select>

                    <select name="status" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Status</option>
                        <option value="disetujui" @selected($filters['status'] === 'disetujui')>Disahkan Prodi</option>
                        <option value="menunggu" @selected($filters['status'] === 'menunggu')>Menunggu Validasi Admin</option>
                        <option value="revisi" @selected($filters['status'] === 'revisi')>Perlu Revisi</option>
                    </select>
                </div>
            </form>
        </section>

        {{-- Daftar Pengalaman Organisasi & Kepanitiaan --}}
        <section class="space-y-4">
            @forelse ($organisasi as $item)
                @php
                    $status = $item->validasi?->status_dosen ?? 'tidak_perlu';
                    $poin = (int) ($item->validasi?->poin ?? 0);
                    $bukti = $item->validasi?->file_bukti ?? '';
                    $lingkup = $item->lingkupLabel();
                    $kontribusi = $item->kontribusiBersih();
                    $initial = collect(explode(' ', trim($item->nama_organisasi)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                        ->implode('');
                @endphp

                <article class="rounded-card border border-line bg-white p-6 shadow-card">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-ice font-display text-xs font-bold text-brand">
                                {{ $initial ?: 'OR' }}
                            </span>
                            <div>
                                <span class="inline-flex rounded-full bg-ice px-3 py-0.5 text-[11px] font-semibold text-brand">
                                    {{ $lingkup }}
                                </span>
                                <h2 class="mt-2 font-display text-lg font-bold text-ink">
                                    {{ $item->jabatan }} — {{ $item->nama_organisasi }}
                                </h2>
                                <p class="mt-0.5 text-xs font-medium text-muted">{{ $item->periode }}</p>
                            </div>
                        </div>

                        @if ($status === 'disetujui')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                Disahkan Prodi • +{{ $poin }} Poin
                            </span>
                        @elseif ($status === 'revisi')
                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-[11px] font-semibold text-red-700">
                                Perlu Revisi
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-gold/50 px-3 py-1 text-[11px] font-semibold text-[#271900]">
                                Menunggu Validasi Admin
                            </span>
                        @endif
                    </div>

                    @if ($kontribusi !== '')
                        <p class="mt-4 text-xs leading-relaxed text-ink">{{ $kontribusi }}</p>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-cream/40 px-4 py-2.5 text-xs">
                        <span class="text-muted">
                            {{ $status === 'disetujui' ? 'Validator Administratif:' : 'Dalam Antrean Pemeriksaan:' }}
                            <strong class="text-ink">Admin Prodi Pendidikan Ilmu Komputer</strong>
                        </span>

                        @if (! empty($bukti))
                            <a href="{{ asset('storage/'.$bukti) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-2.5 py-1 text-[11px] font-medium text-brand no-underline hover:border-brand">
                                {{ basename($bukti) }}
                            </a>
                        @endif
                    </div>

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
                                Pratinjau SK/Sertifikat
                            </a>
                        @endif

                        <a href="{{ route('mahasiswa.organisasi.edit', $item) }}"
                           class="inline-flex items-center gap-1.5 text-ink no-underline hover:text-brand">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                            Edit
                        </a>

                        <form method="POST" action="{{ route('mahasiswa.organisasi.destroy', $item) }}"
                              onsubmit="return confirm('Hapus pengalaman {{ addslashes($item->nama_organisasi) }}?');">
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
                    <p class="text-sm text-muted">Belum ada pengalaman organisasi atau kepanitiaan yang tercatat.</p>
                    <button type="button" onclick="document.getElementById('modal-tambah-organisasi').classList.remove('hidden')"
                            class="mt-4 inline-flex h-10 items-center rounded-xl bg-brand px-5 text-xs font-semibold text-white hover:bg-brand-dark">
                        + Tambah Pengalaman Organisasi Pertama
                    </button>
                </div>
            @endforelse
        </section>
    </div>
</div>

{{-- Modal Popup Tambah Pengalaman Organisasi --}}
<div id="modal-tambah-organisasi"
     class="fixed inset-0 z-50 {{ $errors->any() ? '' : 'hidden' }} flex items-center justify-center overflow-y-auto bg-navy/50 p-4">
    <div class="w-full max-w-2xl rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between border-b border-line pb-4">
            <div>
                <h2 class="font-display text-lg font-bold text-ink">Tambah Pengalaman Organisasi &amp; Kepanitiaan</h2>
                <p class="mt-0.5 text-xs text-muted">Catat keaktifan organisasi, himpunan, UKM, atau kepanitiaan Anda.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-tambah-organisasi').classList.add('hidden')"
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

        <form method="POST" action="{{ route('mahasiswa.organisasi.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="modal_nama_organisasi" class="block text-xs font-semibold text-ink">Nama Organisasi / Kepanitiaan <span class="text-red-500">*</span></label>
                <input id="modal_nama_organisasi" type="text" name="nama_organisasi" value="{{ old('nama_organisasi') }}" required
                       placeholder="Contoh: Keluarga Mahasiswa Ilmu Komputer (Kemakom)"
                       class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="modal_jabatan" class="block text-xs font-semibold text-ink">Jabatan / Posisi <span class="text-red-500">*</span></label>
                    <input id="modal_jabatan" type="text" name="jabatan" value="{{ old('jabatan') }}" required
                           placeholder="Contoh: Staf Divisi Pengembangan Komunitas"
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div>
                    <label for="modal_lingkup" class="block text-xs font-semibold text-ink">Lingkup Organisasi</label>
                    <select id="modal_lingkup" name="lingkup"
                            class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                        <option value="Himpunan Mahasiswa (Kemakom)" @selected(old('lingkup') === 'Himpunan Mahasiswa (Kemakom)')>Himpunan Mahasiswa (Kemakom)</option>
                        <option value="Kepanitiaan Kampus" @selected(old('lingkup') === 'Kepanitiaan Kampus')>Kepanitiaan Kampus</option>
                        <option value="UKM Kampus" @selected(old('lingkup') === 'UKM Kampus')>UKM Kampus</option>
                        <option value="Organisasi Eksternal" @selected(old('lingkup') === 'Organisasi Eksternal')>Organisasi Eksternal</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="modal_periode" class="block text-xs font-semibold text-ink">Periode Keaktifan <span class="text-red-500">*</span></label>
                <input id="modal_periode" type="text" name="periode" value="{{ old('periode') }}" required
                       placeholder="Contoh: Feb 2026 – Sekarang"
                       class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
            </div>

            <div>
                <label for="modal_rincian" class="block text-xs font-semibold text-ink">Rincian Kontribusi</label>
                <textarea id="modal_rincian" name="rincian_kontribusi" rows="3"
                          placeholder="Jelaskan tugas utama, program kerja, atau kontribusi Anda..."
                          class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">{{ old('rincian_kontribusi') }}</textarea>
            </div>

            <div>
                <label for="modal_file_bukti_org" class="block text-xs font-semibold text-ink">SK / Sertifikat / Surat Keterangan (PDF / JPG / PNG, maks. 10MB)</label>
                <input id="modal_file_bukti_org" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="mt-1.5 block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            </div>

            <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                <button type="button" onclick="document.getElementById('modal-tambah-organisasi').classList.add('hidden')"
                        class="h-10 rounded-xl border border-line px-4 text-xs font-semibold text-muted hover:text-ink">
                    Batal
                </button>
                <button type="submit"
                        class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                    Simpan Organisasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
