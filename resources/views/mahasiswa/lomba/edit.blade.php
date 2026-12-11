@extends('layouts.mahasiswa')

@section('title', 'Edit Catatan Prestasi')

@section('content')
<div class="min-h-screen bg-cream">
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Lomba &amp; Prestasi / Edit</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Edit Catatan Prestasi</h1>
        </div>
        <a href="{{ route('mahasiswa.lomba') }}"
           class="flex h-10 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink no-underline transition hover:border-brand">
            Kembali ke Etalase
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

            <form method="POST" action="{{ route('mahasiswa.lomba.update', $lomba) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_kompetisi" class="block text-xs font-semibold text-ink">Nama Kompetisi / Lomba <span class="text-red-500">*</span></label>
                    <input id="nama_kompetisi" type="text" name="nama_kompetisi" value="{{ old('nama_kompetisi', $lomba->nama_kompetisi) }}" required
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="penyelenggara" class="block text-xs font-semibold text-ink">Penyelenggara <span class="text-red-500">*</span></label>
                        <input id="penyelenggara" type="text" name="penyelenggara" value="{{ old('penyelenggara', $lomba->penyelenggara) }}" required
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>

                    <div>
                        <label for="peringkat_juara" class="block text-xs font-semibold text-ink">Peringkat / Capaian</label>
                        <input id="peringkat_juara" type="text" name="peringkat_juara" value="{{ old('peringkat_juara', $lomba->peringkat_juara) }}"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="tingkat" class="block text-xs font-semibold text-ink">Tingkat <span class="text-red-500">*</span></label>
                        <select id="tingkat" name="tingkat" required
                                class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                            <option value="nasional" @selected(old('tingkat', $lomba->tingkat) === 'nasional')>Nasional</option>
                            <option value="internasional" @selected(old('tingkat', $lomba->tingkat) === 'internasional')>Internasional</option>
                            <option value="regional" @selected(old('tingkat', $lomba->tingkat) === 'regional')>Regional / Wilayah</option>
                            <option value="lokal" @selected(old('tingkat', $lomba->tingkat) === 'lokal')>Lokal / Kampus</option>
                        </select>
                    </div>

                    <div>
                        <label for="tahun" class="block text-xs font-semibold text-ink">Tahun <span class="text-red-500">*</span></label>
                        <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $lomba->tahun) }}" min="2000" max="2100" required
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>

                    <div>
                        <label for="dosen_id" class="block text-xs font-semibold text-ink">Dosen Pembimbing</label>
                        <select id="dosen_id" name="dosen_id"
                                class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                            <option value="">— Mandiri (Tanpa Dosen) —</option>
                            @foreach ($dosenList as $id => $namaDosen)
                                <option value="{{ $id }}" @selected((string) old('dosen_id', $lomba->dosen_id) === (string) $id)>{{ $namaDosen }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="file_bukti" class="block text-xs font-semibold text-ink">Ganti Sertifikat / Piagam (opsional)</label>
                    @if (! empty($lomba->validasi?->file_bukti))
                        <p class="mt-1 text-[11px] text-muted">
                            File saat ini: <a href="{{ asset('storage/'.$lomba->validasi->file_bukti) }}" target="_blank" class="font-semibold text-brand">{{ basename($lomba->validasi->file_bukti) }}</a>
                        </p>
                    @endif
                    <input id="file_bukti" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png,.webp"
                           class="mt-1.5 block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                </div>

                <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                    <a href="{{ route('mahasiswa.lomba') }}"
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
