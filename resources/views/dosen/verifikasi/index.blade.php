@extends('layouts.dosen')

@section('title', 'Riwayat & Rekap Mahasiswa Tervalidasi')

@section('content')
@php
    $exportUrl = route('dosen.riwayat.export', array_filter($filters, fn ($v) => $v !== ''));
    $publikUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa')
        : url('publik/profil-mahasiswa');
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Dosen / Riwayat Tervalidasi</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Riwayat &amp; Rekap Mahasiswa Tervalidasi</h1>
        </div>

        <a href="{{ $exportUrl }}"
           class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/>
            </svg>
            Unduh Rekap Bimbingan &amp; Validasi (.CSV)
        </a>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan daftar riwayat kosong.
            </div>
        @endif

        {{-- Ringkasan Rekap Validasi Dosen --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Total Aktivitas Divalidasi</p>
                        <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($stats['total_aktivitas']) }} Aktivitas</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] font-medium text-brand">Seluruh catatan terarsip</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Proyek Penelitian &amp; Pengabdian</p>
                        <p class="mt-2 font-display text-2xl font-bold text-brand">{{ number_format($stats['total_proyek']) }} Proyek</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] text-muted">{{ $stats['penelitian_count'] }} Penelitian • {{ $stats['pengabdian_count'] }} Pengabdian</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Bimbingan Lomba &amp; Prestasi</p>
                        <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($stats['total_lomba']) }} Prestasi</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a3 3 0 0 0 3 3M16 6h3v2a3 3 0 0 1-3 3"/><path d="M12 13v4M8 21h8"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] text-muted">Nasional, Regional &amp; Lokal</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Total Mahasiswa Bimbingan</p>
                        <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($stats['total_mahasiswa']) }} Mahasiswa</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#D9F5EA] text-[#1B7A57]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14a5 5 0 0 1 6 6"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] font-medium text-[#1B7A57]">Aktif di Pendidikan Ilkom</p>
            </article>
        </section>

        {{-- Filter & Pencarian --}}
        <section class="rounded-card border border-line bg-white p-4 shadow-card">
            <form method="GET" action="{{ route('dosen.riwayat') }}" class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <input type="hidden" name="mode" value="{{ $filters['mode'] }}">

                <div class="relative flex-1 lg:max-w-sm">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari NIM, Nama Mahasiswa, atau Judul..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="kategori" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Kategori</option>
                        <option value="proyek" @selected($filters['kategori'] === 'proyek')>Proyek Penelitian &amp; Pengabdian</option>
                        <option value="lomba" @selected($filters['kategori'] === 'lomba')>Lomba &amp; Prestasi</option>
                    </select>

                    <select name="periode" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="2026-ganjil" @selected($filters['periode'] === '2026-ganjil')>Periode: Semester Ganjil 2026/2027</option>
                        <option value="semua" @selected($filters['periode'] === 'semua')>Semua Periode</option>
                    </select>

                    <select name="status" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Status Akhir: Semua Status</option>
                        <option value="terverifikasi" @selected($filters['status'] === 'terverifikasi')>Terverifikasi (Poin Terbit)</option>
                        <option value="menunggu_admin" @selected($filters['status'] === 'menunggu_admin')>Disetujui Dosen • Menunggu Admin</option>
                    </select>
                </div>
            </form>
        </section>

        {{-- Tabel Rekam Jejak Tervalidasi --}}
        <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line px-6 py-4">
                <h2 class="font-display text-base font-bold text-ink">
                    {{ $filters['mode'] === 'mahasiswa' ? 'Rekapitulasi Bimbingan per Mahasiswa' : 'Daftar Rekam Jejak Mahasiswa yang Telah Anda Validasi' }}
                </h2>

                <div class="inline-flex rounded-xl bg-cream p-1 text-xs font-semibold">
                    <a href="{{ route('dosen.riwayat', array_merge($filters, ['mode' => 'aktivitas'])) }}"
                       class="rounded-lg px-3 py-1.5 no-underline transition {{ $filters['mode'] === 'aktivitas' ? 'bg-brand text-white' : 'text-muted hover:text-ink' }}">
                        Tampilan Daftar Aktivitas
                    </a>
                    <a href="{{ route('dosen.riwayat', array_merge($filters, ['mode' => 'mahasiswa'])) }}"
                       class="rounded-lg px-3 py-1.5 no-underline transition {{ $filters['mode'] === 'mahasiswa' ? 'bg-brand text-white' : 'text-muted hover:text-ink' }}">
                        Rekap per Mahasiswa
                    </a>
                </div>
            </div>

            @if ($filters['mode'] === 'mahasiswa')
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left text-xs">
                        <thead>
                            <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                <th class="px-6 py-3.5">Mahasiswa</th>
                                <th class="px-6 py-3.5 text-center">Proyek</th>
                                <th class="px-6 py-3.5 text-center">Lomba &amp; Prestasi</th>
                                <th class="px-6 py-3.5 text-center">Total Aktivitas</th>
                                <th class="px-6 py-3.5">Total Poin</th>
                                <th class="px-6 py-3.5 text-right">Profil</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($rekapMahasiswa as $mhs)
                                <tr class="hover:bg-cream/30">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-ink">{{ $mhs['mahasiswa_nama'] }}</p>
                                        <p class="text-[11px] text-muted">NIM {{ $mhs['mahasiswa_nim'] }} • Angkatan {{ $mhs['mahasiswa_angkatan'] }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-center font-medium text-ink">{{ $mhs['proyek_count'] }}</td>
                                    <td class="px-6 py-4 text-center font-medium text-ink">{{ $mhs['lomba_count'] }}</td>
                                    <td class="px-6 py-4 text-center font-semibold text-brand">{{ $mhs['total_aktivitas'] }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                            {{ $mhs['total_poin'] }} Poin
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ $publikUrl }}?nim={{ urlencode((string) $mhs['mahasiswa_nim']) }}" target="_blank"
                                           class="inline-flex items-center gap-1 rounded-lg border border-line px-3 py-1.5 text-[11px] font-semibold text-brand no-underline hover:border-brand">
                                            Profil Publik
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-muted">Belum ada rekap mahasiswa tervalidasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[920px] border-collapse text-left text-xs">
                        <thead>
                            <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                <th class="px-6 py-3.5">Mahasiswa</th>
                                <th class="px-6 py-3.5">Kategori &amp; Judul Kegiatan</th>
                                <th class="px-6 py-3.5">Peran / Capaian</th>
                                <th class="px-6 py-3.5">Tanggal Validasi</th>
                                <th class="px-6 py-3.5">Status &amp; Poin</th>
                                <th class="px-6 py-3.5 text-right">Bukti &amp; Profil</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($aktivitas as $row)
                                @php
                                    $initial = collect(explode(' ', trim($row['mahasiswa_nama'])))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                        ->implode('');
                                @endphp
                                <tr class="hover:bg-cream/30">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-ice font-display text-xs font-bold text-brand">
                                                {{ $initial ?: 'MH' }}
                                            </span>
                                            <div>
                                                <p class="font-semibold text-ink">{{ $row['mahasiswa_nama'] }}</p>
                                                <p class="text-[11px] text-muted">NIM {{ $row['mahasiswa_nim'] }} • Angkatan {{ $row['mahasiswa_angkatan'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $row['slug'] === 'lomba' ? 'bg-gold/40 text-[#271900]' : 'bg-ice text-brand' }}">
                                            {{ $row['kategori_label'] }}
                                        </span>
                                        <p class="mt-1.5 font-medium text-ink">{{ $row['judul'] }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-ink">
                                        {{ $row['peran'] }}
                                    </td>
                                    <td class="px-6 py-4 text-muted">
                                        {{ $row['tanggal']?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($row['status_akhir'] === 'terverifikasi')
                                            <span class="inline-flex rounded-full bg-gold px-2.5 py-1 text-[11px] font-bold text-[#271900]">
                                                Terverifikasi • +{{ $row['poin'] }} Poin
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-ice px-2.5 py-1 text-[11px] font-semibold text-brand">
                                                Disetujui Dosen • Menunggu Admin
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex flex-col items-end gap-1.5">
                                            @if (! empty($row['file_bukti']))
                                                <a href="{{ asset('storage/'.$row['file_bukti']) }}" target="_blank"
                                                   class="inline-flex items-center gap-1 rounded-lg border border-line bg-white px-2.5 py-1 text-[11px] font-medium text-ink no-underline hover:border-brand">
                                                    Pratinjau Bukti
                                                </a>
                                            @endif
                                            <a href="{{ $publikUrl }}?nim={{ urlencode((string) $row['mahasiswa_nim']) }}" target="_blank"
                                               class="inline-flex items-center gap-1 rounded-lg border border-sky bg-ice/40 px-2.5 py-1 text-[11px] font-semibold text-brand no-underline hover:bg-ice">
                                                Profil Publik
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-muted">
                                        Belum ada riwayat aktivitas tervalidasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($aktivitas instanceof \Illuminate\Pagination\LengthAwarePaginator && $aktivitas->total() > 0)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-6 py-4 text-xs text-muted">
                        <p>
                            Menampilkan {{ $aktivitas->firstItem() }}–{{ $aktivitas->lastItem() }} dari {{ number_format($aktivitas->total()) }} aktivitas tervalidasi
                        </p>
                        <div>
                            {{ $aktivitas->links() }}
                        </div>
                    </div>
                @endif
            @endif
        </section>
    </div>
</div>
@endsection
