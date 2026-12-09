@extends('layouts.admin')

@section('title', 'Buat Laporan Prodi')

@section('content')
<div class="min-h-screen bg-cream">
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Laporan / Buat Laporan</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Buat &amp; Kustomisasi Laporan Prodi</h1>
        </div>
        <a href="{{ route('admin.laporan') }}"
           class="flex h-10 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink no-underline transition hover:border-brand">
            Kembali ke Rekap Laporan
        </a>
    </header>

    <div class="mx-auto max-w-2xl px-6 py-6 lg:px-10">
        <div class="rounded-card border border-line bg-white p-6 shadow-card">
            <form method="GET" action="{{ route('admin.laporan') }}" class="space-y-5">
                <div>
                    <label for="periode" class="block text-xs font-semibold text-ink">Periode Akademik</label>
                    <select id="periode" name="periode" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                        <option value="2026-ganjil">Semester Ganjil 2026/2027</option>
                        <option value="2025-genap">Semester Genap 2025/2026</option>
                        <option value="semua">Semua Periode</option>
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="angkatan" class="block text-xs font-semibold text-ink">Angkatan (Opsional)</label>
                        <input id="angkatan" type="number" name="angkatan" min="2000" max="2100" placeholder="Semua Angkatan"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand">
                    </div>

                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-ink">Kategori Aktivitas</label>
                        <select id="kategori" name="kategori" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                            <option value="">Semua Kategori</option>
                            <option value="proyek">Proyek</option>
                            <option value="organisasi">Organisasi</option>
                            <option value="lomba">Lomba &amp; Prestasi</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="tingkat" class="block text-xs font-semibold text-ink">Tingkat Capaian</label>
                    <select id="tingkat" name="tingkat" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs text-ink outline-none focus:border-brand">
                        <option value="">Semua Tingkat</option>
                        <option value="nasional_internasional">Nasional &amp; Internasional</option>
                        <option value="internasional">Internasional</option>
                        <option value="nasional">Nasional</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                    <a href="{{ route('admin.laporan') }}"
                       class="flex h-10 items-center rounded-xl border border-line px-4 text-xs font-semibold text-muted no-underline hover:text-ink">
                        Batal
                    </a>
                    <button type="submit"
                            class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                        Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
