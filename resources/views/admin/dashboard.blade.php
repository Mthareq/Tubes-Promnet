@extends('layouts.admin')

@section('title', 'Dashboard Administrator')

@section('content')
@php
    $labelPoin = 'Poin';
    $warnaGrafik = [
        'proyek' => 'bg-brand',
        'organisasi' => 'bg-sky',
        'lomba' => 'bg-gold',
    ];
    $maxGrafik = max(1, (int) ($chart->max('total') ?? 0));

    $totalDist = max(1, $totalAktivitas);
    $pctProyek = ($distribusi->get('proyek', 0) / $totalDist) * 100;
    $pctOrganisasi = ($distribusi->get('organisasi', 0) / $totalDist) * 100;
    $pctLomba = ($distribusi->get('lomba', 0) / $totalDist) * 100;
    $akhirOrganisasi = $pctProyek + $pctOrganisasi;

    $kategoriFilter = [
        '' => 'Semua',
        'organisasi' => 'Organisasi',
        'lomba' => 'Lomba',
        'proyek' => 'Proyek',
    ];
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Overview</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Dashboard Administrator</h1>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="relative">
            @if ($filters['kategori'] !== '')
                <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
            @endif
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
            </svg>
            <input type="search" name="q" value="{{ $filters['q'] }}"
                   placeholder="Cari NIM, Nama Mahasiswa, atau Keg..."
                   class="h-10 w-72 rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/50">
        </form>

        <button type="button" aria-label="Notifikasi"
                class="relative grid h-10 w-10 place-items-center rounded-xl border border-line text-brand transition hover:bg-sky/20">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>
            </svg>
            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-gold"></span>
        </button>

        <a href="{{ route('admin.laporan.export') }}"
           class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/>
            </svg>
            Ekspor Laporan Prodi (PDF/Excel)
        </a>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-cream px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan keterangan &ldquo;Belum ada data&rdquo;.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        {{-- Ringkasan statistik prodi --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Total Mahasiswa Aktif</p>
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-sky/30 text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0Z"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold leading-none text-ink">{{ number_format($totalMahasiswa) }}</p>
                <p class="mt-3 text-[11px] text-muted">Mahasiswa dengan akun aktif</p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Total Dosen Validator</p>
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-brand text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="m16 11 2 2 4-4"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold leading-none text-ink">{{ number_format($totalDosen) }}</p>
                <p class="mt-3 text-[11px] text-muted">Aktif memvalidasi {{ $angkatanAktif }} angkatan</p>
            </div>

            <div class="rounded-card border border-gold bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Menunggu Pengesahan Admin</p>
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-gold text-[#271900]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold leading-none text-ink">{{ number_format($menungguAdmin) }}</p>
                <p class="mt-3">
                    <span class="inline-flex rounded-full bg-gold/25 px-3 py-1 text-[11px] font-semibold text-[#271900]">Perlu Tinjauan</span>
                </p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Aktivitas &amp; Prestasi Terverifikasi</p>
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-sky/30 text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold leading-none text-ink">{{ number_format($terverifikasi) }}</p>
                <p class="mt-3">
                    <span class="inline-flex rounded-full bg-sky/30 px-3 py-1 text-[11px] font-semibold text-brand">Tervalidasi &amp; Sah</span>
                </p>
            </div>
        </section>

        {{-- Analitik --}}
        <section class="grid gap-4 xl:grid-cols-[2fr_1fr]">
            <div class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-base font-bold text-ink">Tren Keaktifan &amp; Prestasi Mahasiswa per Angkatan</h2>
                <p class="mt-1 text-xs text-muted">Perbandingan aktivitas tervalidasi berdasarkan kategori tiap angkatan</p>

                @if ($chart->isEmpty())
                    <p class="mt-10 text-center text-sm text-muted">Belum ada data.</p>
                @else
                    <div class="mt-6 flex h-56 items-end gap-4 overflow-x-auto pb-2">
                        @foreach ($chart as $row)
                            <div class="flex min-w-[72px] flex-1 flex-col items-center gap-2">
                                <div class="flex h-44 w-full items-end justify-center gap-1.5">
                                    @foreach (['proyek' => 'Proyek & Riset', 'organisasi' => 'Keaktifan Organisasi', 'lomba' => 'Lomba & Prestasi'] as $slug => $nama)
                                        <div title="{{ $nama }}: {{ $row[$slug] }}"
                                             class="w-4 rounded-t {{ $warnaGrafik[$slug] }}"
                                             @style(['height: ' . max(2, round(($row[$slug] / $maxGrafik) * 100)) . '%'])></div>
                                    @endforeach
                                </div>
                                <span class="whitespace-nowrap text-[11px] text-muted">Angkatan {{ $row['tahun'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-4 border-t border-line pt-4 text-[11px] text-muted">
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-brand"></span> Proyek &amp; Riset</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-sky"></span> Keaktifan Organisasi</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-gold"></span> Lomba &amp; Prestasi</span>
                    </div>
                @endif
            </div>

            <div class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-base font-bold text-ink">Distribusi Kategori Aktivitas</h2>
                <p class="mt-1 text-xs text-muted">Komposisi seluruh aktivitas yang tercatat</p>

                @if ($totalAktivitas === 0)
                    <p class="mt-10 text-center text-sm text-muted">Belum ada data.</p>
                @else
                    <div class="mt-6 grid place-items-center">
                        <div class="grid h-40 w-40 place-items-center rounded-full"
                                @style(["background: conic-gradient(#22668D 0% {$pctProyek}%, #8ECDDD {$pctProyek}% {$akhirOrganisasi}%, #FFCC70 {$akhirOrganisasi}% 100%)"])>
                            <div class="grid h-28 w-28 place-items-center rounded-full bg-white text-center">
                                <div>
                                    <p class="font-display text-xl font-bold text-brand">{{ number_format($totalAktivitas) }}</p>
                                    <p class="text-[10px] text-muted">Total</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="mt-6 space-y-2 text-xs text-muted">
                        <li class="flex items-center justify-between gap-3"><span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-brand"></span> Proyek Penelitian/Mandiri</span><strong class="text-ink">{{ number_format($pctProyek, 0) }}%</strong></li>
                        <li class="flex items-center justify-between gap-3"><span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-sky"></span> Organisasi (Kemakom/UKM)</span><strong class="text-ink">{{ number_format($pctOrganisasi, 0) }}%</strong></li>
                        <li class="flex items-center justify-between gap-3"><span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-gold"></span> Lomba &amp; Prestasi</span><strong class="text-ink">{{ number_format($pctLomba, 0) }}%</strong></li>
                    </ul>
                @endif
            </div>
        </section>

        {{-- Antrean pengesahan --}}
        <section class="rounded-card border border-line bg-white p-6 shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-base font-bold text-ink">Antrean Pengesahan Administratif &amp; Penetapan Poin</h2>
                    <p class="mt-1 text-xs text-muted">Kajian Aktivitas &amp; Prestasi Mahasiswa</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($kategoriFilter as $slug => $nama)
                        <a href="{{ route('admin.dashboard', array_filter(['kategori' => $slug, 'q' => $filters['q']])) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-semibold no-underline transition{{ $filters['kategori'] === $slug ? ' bg-brand text-white' : ' bg-cream text-brand hover:bg-sky/30' }}">
                            {{ $nama }}
                        </a>
                    @endforeach

                    <form method="GET" action="{{ route('admin.dashboard') }}" class="relative ml-2">
                        @if ($filters['kategori'] !== '')
                            <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                        @endif
                        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari pengajuan..."
                               class="h-9 w-48 rounded-lg border border-line pl-8 pr-2 text-xs outline-none focus:border-brand focus:ring-2 focus:ring-sky/50">
                        <svg class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    </form>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-line bg-cream/70 text-[11px] uppercase tracking-wide text-muted">
                            <th class="px-3 py-3 font-semibold">Mahasiswa (NIM &amp; Nama)</th>
                            <th class="px-3 py-3 font-semibold">Jenis &amp; Judul Aktivitas</th>
                            <th class="px-3 py-3 font-semibold">Status Validasi Dosen</th>
                            <th class="px-3 py-3 font-semibold">Dokumen Bukti</th>
                            <th class="px-3 py-3 font-semibold">Bobot Poin</th>
                            <th class="px-3 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antrean as $row)
                            <tr class="border-b border-line/70 align-top">
                                <td class="px-3 py-4">
                                    <p class="font-semibold text-ink">{{ $row['nama'] }}</p>
                                    <p class="mt-1 text-[11px] text-muted">{{ $row['nim'] }} </p>
                                </td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex rounded-full bg-sky/30 px-2 py-0.5 text-[10px] font-semibold text-brand">{{ $row['label'] }}</span>
                                    <p class="mt-2 max-w-xs font-semibold text-ink">{{ $row['judul'] }}</p>
                                    <p class="mt-1 text-[11px] text-muted">{{ $row['jenis'] }}</p>
                                </td>
                                <td class="px-3 py-4">
                                    @if (($row['status_dosen'] ?? '') === 'tidak_perlu')
                                        <span class="inline-flex rounded-full bg-cream px-2 py-1 text-[10px] font-semibold text-ink">Mandiri / Organisasi</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-sky/30 px-2 py-1 text-[10px] font-semibold text-brand">Disetujui Dosen</span>
                                    @endif
                                </td>
                                <td class="px-3 py-4">
                                    @if ($row['file_bukti'] !== '')
                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($row['file_bukti']) }}" target="_blank" rel="noopener"
                                           class="text-brand underline decoration-sky">{{ $row['file_bukti'] }}</a>
                                    @else
                                        <span class="text-muted">Belum ada data</span>
                                    @endif
                                </td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex rounded-full bg-gold/30 px-2 py-1 text-[11px] font-semibold text-[#271900]">+{{ $row['poin'] }} Poin</span>
                                </td>
                                <td class="px-3 py-4">
                                    <div class="flex flex-col gap-2">
                                        <form method="POST" action="{{ route('admin.validasi.sahkan', $row['id']) }}">
                                            @csrf
                                            <input type="hidden" name="poin" value="{{ $row['poin'] }}">
                                            <button type="submit" class="w-full rounded-lg bg-brand px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-brand-dark">Sahkan</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.validasi.revisi', $row['id']) }}" class="flex gap-1.5">
                                            @csrf
                                            <input type="text" name="catatan_revisi" placeholder="Catatan revisi" required
                                                    class="h-8 min-w-0 flex-1 rounded-lg border border-line px-2 text-[11px] outline-none focus:border-brand">
                                            <button type="submit" class="rounded-lg border border-line px-3 text-[11px] font-semibold text-muted transition hover:border-brand hover:text-brand">Revisi</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-10 text-center text-sm text-muted">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($antrean->hasPages())
                <div class="mt-5">{{ $antrean->onEachSide(1)->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection
