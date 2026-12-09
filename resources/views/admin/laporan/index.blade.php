@extends('layouts.admin')

@section('title', 'Rekapitulasi & Laporan Program Studi')

@section('content')
@php
    $exportUrl = route('admin.rekap-laporan.export', array_filter($filters, fn ($v) => $v !== ''));
    $publikProfilUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa')
        : url('publik/profil-mahasiswa');

    $maxBar = max(1, (int) $chartAngkatan->map(fn ($r) => max($r['proyek'], $r['organisasi'], $r['lomba']))->max());
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Laporan / Rekap Prodi</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Rekapitulasi &amp; Laporan Program Studi</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 print:hidden">
            <a href="{{ $exportUrl }}"
               class="flex h-10 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand no-underline transition hover:bg-ice/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h8"/>
                </svg>
                Unduh Rekap Excel (.CSV)
            </a>

            <button type="button" onclick="window.print()"
                    class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak Laporan Resmi (.PDF)
            </button>
        </div>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan rekap kosong.
            </div>
        @endif

        {{-- Parameter Filter Laporan --}}
        <section class="rounded-card border border-line bg-white p-4 shadow-card print:hidden">
            <form method="GET" action="{{ route('admin.laporan') }}" class="grid gap-3 md:grid-cols-2 xl:grid-cols-[1fr_1fr_1fr_1fr_auto] xl:items-end">
                <input type="hidden" name="mode" value="{{ $filters['mode'] }}">

                <div>
                    <label class="block text-[11px] font-medium text-muted">Periode Akademik</label>
                    <select name="periode" class="mt-1 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="2026-ganjil" @selected($filters['periode'] === '2026-ganjil')>Semester Ganjil 2026/2027</option>
                        <option value="2025-genap" @selected($filters['periode'] === '2025-genap')>Semester Genap 2025/2026</option>
                        <option value="semua" @selected($filters['periode'] === 'semua')>Semua Periode</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-muted">Angkatan</label>
                    <select name="angkatan" class="mt-1 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatanList as $thn)
                            <option value="{{ $thn }}" @selected((string) $filters['angkatan'] === (string) $thn)>Angkatan {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-muted">Kategori Aktivitas</label>
                    <select name="kategori" class="mt-1 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Kategori</option>
                        <option value="proyek" @selected($filters['kategori'] === 'proyek')>Proyek</option>
                        <option value="organisasi" @selected($filters['kategori'] === 'organisasi')>Organisasi</option>
                        <option value="lomba" @selected($filters['kategori'] === 'lomba')>Lomba &amp; Prestasi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-muted">Tingkat Capaian</label>
                    <select name="tingkat" class="mt-1 h-10 w-full rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Tingkat</option>
                        <option value="nasional_internasional" @selected($filters['tingkat'] === 'nasional_internasional')>Nasional &amp; Internasional</option>
                        <option value="internasional" @selected($filters['tingkat'] === 'internasional')>Internasional</option>
                        <option value="nasional" @selected($filters['tingkat'] === 'nasional')>Nasional</option>
                    </select>
                </div>

                <button type="submit" class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                    Terapkan Filter
                </button>
            </form>
        </section>

        {{-- Ringkasan Eksekutif Program Studi --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Partisipasi Keaktifan Mahasiswa</p>
                        <p class="mt-2 font-display text-3xl font-bold text-ink">{{ number_format($ringkasan['partisipasi_persen'], 1) }}%</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M12 3v9l6.5 3.5"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] text-muted">{{ $ringkasan['mahasiswa_berpartisipasi'] }} dari {{ $ringkasan['mahasiswa_aktif'] }} mahasiswa aktif</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Total Capaian Terverifikasi</p>
                        <p class="mt-2 font-display text-3xl font-bold text-ink">{{ number_format($ringkasan['total_capaian']) }} Aktivitas</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] text-muted">{{ $ringkasan['total_proyek'] }} Proyek • {{ $ringkasan['total_org'] }} Org • {{ $ringkasan['total_lomba'] }} Lomba</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Prestasi Nasional / Internasional</p>
                        <p class="mt-2 font-display text-3xl font-bold text-brand">{{ number_format($ringkasan['prestasi_nas_int']) }} Prestasi</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a3 3 0 0 0 3 3M16 6h3v2a3 3 0 0 1-3 3"/><path d="M12 13v4M8 21h8"/>
                        </svg>
                    </span>
                </div>
                <span class="mt-3 inline-flex rounded-full bg-ice px-2.5 py-0.5 text-[11px] font-semibold text-brand">Tervalidasi Resmi</span>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Total Akumulasi Poin Prodi</p>
                        <p class="mt-2 font-display text-3xl font-bold text-ink">{{ number_format($ringkasan['total_poin']) }} Poin</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="m12 3 2.5 5.5L20 9l-4 4 1 6-5-3-5 3 1-6-4-4 5.5-.5L12 3Z"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] text-muted">Rata-rata {{ number_format($ringkasan['rata_rata_poin'], 1) }} poin/mahasiswa</p>
            </article>
        </section>

        {{-- Analitik Capaian & Peringkat Mahasiswa --}}
        <section class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
            {{-- Left: Grouped Bar Chart --}}
            <article class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-base font-bold text-ink">Perbandingan Capaian Mahasiswa per Angkatan &amp; Kategori</h2>
                <p class="mt-1 text-xs text-muted">Rekapitulasi aktivitas terverifikasi untuk evaluasi akreditasi LAM INFOKOM</p>

                @if ($chartAngkatan->isEmpty())
                    <p class="py-12 text-center text-sm text-muted">Belum ada data capaian per angkatan.</p>
                @else
                    <div class="mt-6 flex h-56 items-end justify-around gap-4 border-b border-line pb-3">
                        @foreach ($chartAngkatan as $bar)
                            @php
                                $hProyek = max(8, (int) round(($bar['proyek'] / $maxBar) * 160));
                                $hOrg = max(8, (int) round(($bar['organisasi'] / $maxBar) * 160));
                                $hLomba = max(8, (int) round(($bar['lomba'] / $maxBar) * 160));
                            @endphp
                            <div class="flex flex-col items-center gap-2">
                                <div class="flex items-end gap-1.5">
                                    <div class="w-4 rounded-t bg-brand" style="height: {{ $hProyek }}px" title="Proyek: {{ $bar['proyek'] }}"></div>
                                    <div class="w-4 rounded-t bg-sky" style="height: {{ $hOrg }}px" title="Organisasi: {{ $bar['organisasi'] }}"></div>
                                    <div class="w-4 rounded-t bg-gold" style="height: {{ $hLomba }}px" title="Lomba: {{ $bar['lomba'] }}"></div>
                                </div>
                                <span class="text-[11px] font-medium text-muted">{{ $bar['angkatan'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-5 text-xs text-ink">
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-brand"></span> Proyek</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-sky"></span> Organisasi (Kemakom/UKM)</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-gold"></span> Lomba &amp; Prestasi</span>
                    </div>
                @endif
            </article>

            {{-- Right: Top 5 Leaderboard --}}
            <article class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-base font-bold text-ink">Top 5 Mahasiswa Paling Aktif &amp; Berprestasi</h2>

                <div class="mt-4 divide-y divide-line">
                    @forelse ($topMahasiswa as $idx => $top)
                        <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full text-xs font-bold {{ $idx === 0 ? 'bg-gold text-[#271900]' : 'bg-ice text-brand' }}">
                                {{ $idx + 1 }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-ink">{{ $top['nama'] }}</p>
                                <p class="text-[11px] text-muted">{{ $top['nim'] }} • {{ $top['terverifikasi_count'] }} Terverifikasi</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-gold px-2.5 py-1 text-[11px] font-bold text-[#271900]">
                                {{ $top['total_poin'] }} Poin
                            </span>
                        </div>
                    @empty
                        <p class="py-10 text-center text-sm text-muted">Belum ada data peringkat mahasiswa.</p>
                    @endforelse
                </div>
            </article>
        </section>

        {{-- Tabel Rekapitulasi Keaktifan & Prestasi --}}
        <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line px-6 py-4">
                <h2 class="font-display text-base font-bold text-ink">
                    {{ $filters['mode'] === 'lomba' ? 'Tabel Rekapitulasi per Kategori Tingkat Lomba' : 'Tabel Rekapitulasi Keaktifan & Prestasi per Mahasiswa' }}
                </h2>

                <div class="flex flex-wrap items-center gap-3 print:hidden">
                    <form method="GET" action="{{ route('admin.laporan') }}" class="relative">
                        <input type="hidden" name="periode" value="{{ $filters['periode'] }}">
                        <input type="hidden" name="angkatan" value="{{ $filters['angkatan'] }}">
                        <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                        <input type="hidden" name="tingkat" value="{{ $filters['tingkat'] }}">
                        <input type="hidden" name="mode" value="{{ $filters['mode'] }}">

                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                        </svg>
                        <input type="search" name="q" value="{{ $filters['q'] }}"
                               placeholder="Cari NIM atau Nama..."
                               class="h-9 w-56 rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none focus:border-brand">
                    </form>

                    <div class="inline-flex rounded-xl bg-cream p-1 text-xs font-semibold">
                        <a href="{{ route('admin.laporan', array_merge($filters, ['mode' => 'mahasiswa'])) }}"
                           class="rounded-lg px-3 py-1.5 no-underline transition {{ $filters['mode'] === 'mahasiswa' ? 'bg-brand text-white' : 'text-muted hover:text-ink' }}">
                            Rekap per Mahasiswa
                        </a>
                        <a href="{{ route('admin.laporan', array_merge($filters, ['mode' => 'lomba'])) }}"
                           class="rounded-lg px-3 py-1.5 no-underline transition {{ $filters['mode'] === 'lomba' ? 'bg-brand text-white' : 'text-muted hover:text-ink' }}">
                            Rekap per Kategori Lomba
                        </a>
                    </div>
                </div>
            </div>

            @if ($filters['mode'] === 'lomba')
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-xs">
                        <thead>
                            <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                <th class="px-6 py-3.5">No</th>
                                <th class="px-6 py-3.5">Tingkat Kompetisi / Lomba</th>
                                <th class="px-6 py-3.5">Jumlah Prestasi Terverifikasi</th>
                                <th class="px-6 py-3.5">Total Akumulasi Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($rekapLomba as $idx => $item)
                                <tr class="hover:bg-cream/30">
                                    <td class="px-6 py-4 text-muted">{{ $idx + 1 }}</td>
                                    <td class="px-6 py-4 font-semibold text-ink">{{ $item['tingkat'] }}</td>
                                    <td class="px-6 py-4 text-ink">{{ $item['jumlah'] }} Prestasi</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                            {{ $item['total_poin'] }} Poin
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-muted">Belum ada data prestasi lomba terverifikasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[840px] border-collapse text-left text-xs">
                        <thead>
                            <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                <th class="px-6 py-3.5">No</th>
                                <th class="px-6 py-3.5">NIM &amp; Nama Mahasiswa</th>
                                <th class="px-6 py-3.5 text-center">Proyek</th>
                                <th class="px-6 py-3.5 text-center">Organisasi</th>
                                <th class="px-6 py-3.5 text-center">Lomba &amp; Prestasi</th>
                                <th class="px-6 py-3.5">Status Validasi</th>
                                <th class="px-6 py-3.5">Total Poin</th>
                                <th class="px-6 py-3.5 text-right print:hidden">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($rekapRows as $idx => $row)
                                @php
                                    $nomor = ($rekapRows instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                        ? ($rekapRows->firstItem() + $idx)
                                        : ($idx + 1);
                                @endphp
                                <tr class="hover:bg-cream/30">
                                    <td class="px-6 py-4 text-muted">{{ $nomor }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-ink">{{ $row['nama'] }}</p>
                                        <p class="text-[11px] text-muted">{{ $row['nim'] }} • Angkatan {{ $row['angkatan'] }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-center font-medium text-ink">{{ $row['proyek_count'] }}</td>
                                    <td class="px-6 py-4 text-center font-medium text-ink">{{ $row['organisasi_count'] }}</td>
                                    <td class="px-6 py-4 text-center font-medium text-ink">{{ $row['lomba_count'] }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-ice px-2.5 py-1 text-[11px] font-semibold text-brand">
                                            {{ $row['persen_validasi'] }}% Terverifikasi
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                            {{ $row['total_poin'] }} Poin
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right print:hidden">
                                        <a href="{{ $publikProfilUrl }}?nim={{ urlencode($row['nim']) }}"
                                           class="inline-flex items-center gap-1 rounded-full border border-brand px-3 py-1 text-[11px] font-semibold text-brand no-underline transition hover:bg-ice/50">
                                            Detail Portofolio
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-sm text-muted">
                                        Belum ada data rekapitulasi mahasiswa yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($rekapRows instanceof \Illuminate\Pagination\LengthAwarePaginator && $rekapRows->total() > 0)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-6 py-4 text-xs text-muted print:hidden">
                        <p>
                            Menampilkan {{ $rekapRows->firstItem() }}–{{ $rekapRows->lastItem() }} dari {{ number_format($rekapRows->total()) }} mahasiswa
                        </p>
                        <div>
                            {{ $rekapRows->links() }}
                        </div>
                    </div>
                @endif
            @endif
        </section>
    </div>
</div>
@endsection
