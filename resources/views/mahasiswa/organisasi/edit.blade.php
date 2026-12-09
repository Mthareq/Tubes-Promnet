@extends('layouts.mahasiswa')

@section('title', 'Edit Pengalaman Organisasi')

@section('content')
<div class="min-h-screen bg-cream">
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Organisasi / Edit</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Edit Pengalaman Organisasi</h1>
        </div>
        <a href="{{ route('mahasiswa.organisasi') }}"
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

            <form method="POST" action="{{ route('mahasiswa.organisasi.update', $organisasi) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_organisasi" class="block text-xs font-semibold text-ink">Nama Organisasi / Kepanitiaan <span class="text-red-500">*</span></label>
                    <input id="nama_organisasi" type="text" name="nama_organisasi" value="{{ old('nama_organisasi', $organisasi->nama_organisasi) }}" required
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jabatan" class="block text-xs font-semibold text-ink">Jabatan / Posisi <span class="text-red-500">*</span></label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $organisasi->jabatan) }}" required
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>

                    <div>
                        <label for="lingkup" class="block text-xs font-semibold text-ink">Lingkup Organisasi</label>
                        @php($curLingkup = old('lingkup', $organisasi->lingkupLabel()))
                        <select id="lingkup" name="lingkup"
                                class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                            <option value="Himpunan Mahasiswa (Kemakom)" @selected($curLingkup === 'Himpunan Mahasiswa (Kemakom)')>Himpunan Mahasiswa (Kemakom)</option>
                            <option value="Kepanitiaan Kampus" @selected($curLingkup === 'Kepanitiaan Kampus')>Kepanitiaan Kampus</option>
                            <option value="UKM Kampus" @selected($curLingkup === 'UKM Kampus')>UKM Kampus</option>
                            <option value="Organisasi Eksternal" @selected($curLingkup === 'Organisasi Eksternal')>Organisasi Eksternal</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="periode" class="block text-xs font-semibold text-ink">Periode Keaktifan <span class="text-red-500">*</span></label>
                    <input id="periode" type="text" name="periode" value="{{ old('periode', $organisasi->periode) }}" required
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div>
                    <label for="rincian_kontribusi" class="block text-xs font-semibold text-ink">Rincian Kontribusi</label>
                    <textarea id="rincian_kontribusi" name="rincian_kontribusi" rows="4"
                              class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">{{ old('rincian_kontribusi', $organisasi->kontribusiBersih()) }}</textarea>
                </div>

                <div>
                    <label for="file_bukti" class="block text-xs font-semibold text-ink">Ganti Dokumen Bukti (opsional)</label>
                    @if (! empty($organisasi->validasi?->file_bukti))
                        <p class="mt-1 text-[11px] text-muted">
                            File saat ini: <a href="{{ asset('storage/'.$organisasi->validasi->file_bukti) }}" target="_blank" class="font-semibold text-brand">{{ basename($organisasi->validasi->file_bukti) }}</a>
                        </p>
                    @endif
                    <input id="file_bukti" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png,.webp"
                           class="mt-1.5 block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                </div>

                <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                    <a href="{{ route('mahasiswa.organisasi') }}"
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
