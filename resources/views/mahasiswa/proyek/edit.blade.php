@extends('layouts.mahasiswa')

@section('title', 'Edit Pengalaman Proyek')

@section('content')
<div class="min-h-screen bg-cream">
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Pengalaman Proyek / Edit</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Edit Pengalaman Proyek</h1>
        </div>
        <a href="{{ route('mahasiswa.proyek') }}"
           class="flex h-10 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink no-underline transition hover:border-brand">
            Kembali ke Daftar
        </a>
    </header>

    <div class="mx-auto max-w-3xl px-6 py-6 lg:px-10">
        <div class="rounded-card border border-line bg-white p-6 shadow-card">
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('mahasiswa.proyek.update', $proyek) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="judul_proyek" class="block text-xs font-semibold text-ink">Judul Proyek <span class="text-red-500">*</span></label>
                    <input id="judul_proyek" type="text" name="judul_proyek" value="{{ old('judul_proyek', $proyek->judul_proyek) }}" required
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jenis" class="block text-xs font-semibold text-ink">Jenis Proyek <span class="text-red-500">*</span></label>
                        <select id="jenis" name="jenis" required
                                class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                            <option value="penelitian" @selected(old('jenis', $proyek->jenis) === 'penelitian')>Proyek Penelitian</option>
                            <option value="pengabdian" @selected(old('jenis', $proyek->jenis) === 'pengabdian')>Pengabdian Masyarakat</option>
                            <option value="mandiri" @selected(old('jenis', $proyek->jenis) === 'mandiri')>Proyek Mandiri</option>
                        </select>
                    </div>

                    <div>
                        <label for="dosen_id" class="block text-xs font-semibold text-ink">Dosen Pembimbing / Validator</label>
                        <select id="dosen_id" name="dosen_id"
                                class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                            <option value="">— Tanpa Dosen (Proyek Mandiri) —</option>
                            @foreach ($dosenList as $id => $namaDosen)
                                <option value="{{ $id }}" @selected((string) old('dosen_id', $proyek->dosen_id) === (string) $id)>{{ $namaDosen }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="peran" class="block text-xs font-semibold text-ink">Peran dalam Proyek <span class="text-red-500">*</span></label>
                        <input id="peran" type="text" name="peran" value="{{ old('peran', $proyek->peran) }}" required
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>

                    <div>
                        <label for="durasi" class="block text-xs font-semibold text-ink">Durasi / Periode <span class="text-red-500">*</span></label>
                        <input id="durasi" type="text" name="durasi" value="{{ old('durasi', $proyek->durasi) }}" required
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-semibold text-ink">Deskripsi Singkat &amp; Kontribusi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                              class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                </div>

                <div>
                    <label for="file_bukti" class="block text-xs font-semibold text-ink">Ganti Dokumen Bukti (opsional)</label>
                    @if (! empty($proyek->validasi?->file_bukti))
                        <p class="mt-1 text-[11px] text-muted">
                            File saat ini: <a href="{{ asset('storage/'.$proyek->validasi->file_bukti) }}" target="_blank" class="font-semibold text-brand">{{ basename($proyek->validasi->file_bukti) }}</a>
                        </p>
                    @endif
                    <input id="file_bukti" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png"
                           class="mt-1.5 block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                </div>

                <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                    <a href="{{ route('mahasiswa.proyek') }}"
                       class="flex h-10 items-center rounded-xl border border-line px-4 text-xs font-semibold text-muted no-underline hover:text-ink">
                        Batal
                    </a>
                    <button type="submit"
                            class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
