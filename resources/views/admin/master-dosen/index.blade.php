@extends('layouts.admin')

@section('title', 'Data Master Dosen')

@section('content')
@php
    $exportUrl = route('admin.dosen.export', array_filter($filters, fn ($v) => $v !== ''));
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Master Data / Dosen</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Data Master Dosen</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('modal-impor-dosen').classList.remove('hidden')"
                    class="flex h-10 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand transition hover:bg-ice/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="m9 15 3-3 3 3"/>
                </svg>
                Impor Data Dosen (CSV)
            </button>

            <a href="{{ route('admin.dosen.create') }}"
               class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Dosen
            </a>
        </div>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan daftar kosong.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Ringkasan Data Dosen --}}
        <section class="grid gap-4 md:grid-cols-3">
            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Total Dosen Validator</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($totalDosen) }} Dosen</p>
                </div>
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="m16 11 2 2 4-4"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Total Klaim Divalidasi</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($totalDivalidasi) }} Aktivitas</p>
                </div>
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Antrean Validasi Dosen</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand">{{ number_format($totalMenunggu) }} Menunggu</p>
                </div>
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                    </svg>
                </span>
            </article>
        </section>

        {{-- Pencarian & Filter Dosen --}}
        <section class="rounded-card border border-line bg-white p-4 shadow-card">
            <form method="GET" action="{{ route('admin.dosen') }}" class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari berdasarkan NIP, Nama Dosen, atau Jabatan..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="jabatan" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Jabatan</option>
                        @foreach ($jabatanList as $jab)
                            <option value="{{ $jab }}" @selected($filters['jabatan'] === $jab)>{{ $jab }}</option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Status Akun</option>
                        <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="nama_asc" @selected($filters['sort'] === 'nama_asc')>Urutkan: Nama (A-Z)</option>
                        <option value="nama_desc" @selected($filters['sort'] === 'nama_desc')>Urutkan: Nama (Z-A)</option>
                        <option value="nip_asc" @selected($filters['sort'] === 'nip_asc')>Urutkan: NIP (A-Z)</option>
                    </select>

                    <a href="{{ $exportUrl }}"
                       class="flex h-10 items-center gap-2 rounded-xl border border-sky bg-ice/50 px-3.5 text-xs font-semibold text-brand no-underline transition hover:bg-ice">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/>
                        </svg>
                        Ekspor
                    </a>
                </div>
            </form>
        </section>

        {{-- Tabel Data Master Dosen --}}
        <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                            <th class="w-10 px-4 py-3.5">
                                <input type="checkbox" aria-label="Pilih semua dosen" class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                            </th>
                            <th class="px-4 py-3.5">Dosen</th>
                            <th class="px-4 py-3.5">Jabatan Akademik</th>
                            <th class="px-4 py-3.5">Kontak &amp; Notifikasi</th>
                            <th class="px-4 py-3.5">Rekap Validasi</th>
                            <th class="px-4 py-3.5">Status Akun</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($dosen as $d)
                            @php
                                $initial = collect(explode(' ', trim($d->nama_lengkap)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('');
                                $aktif = (bool) ($d->pengguna?->status_aktif ?? false);
                            @endphp
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-4">
                                    <input type="checkbox" aria-label="Pilih {{ $d->nama_lengkap }}" class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-ice font-display text-xs font-bold text-brand">
                                            {{ $initial ?: 'DS' }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-ink">{{ $d->nama_lengkap }}</p>
                                            <p class="text-[11px] text-muted">NIP. {{ $d->nip }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                                        {{ $d->jabatan ?: 'Dosen' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="flex items-center gap-1.5 text-ink">
                                        <svg class="h-3.5 w-3.5 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7A2 2 0 0 1 22 16.9Z"/>
                                        </svg>
                                        {{ $d->no_telepon ?: '-' }}
                                    </p>
                                    <p class="mt-1 flex items-center gap-1.5 text-[11px] text-muted">
                                        <svg class="h-3.5 w-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
                                        </svg>
                                        {{ $d->pengguna?->email_institusi ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                        {{ $d->tervalidasi_count ?? 0 }} Tervalidasi
                                    </span>
                                    <p class="mt-1 text-[11px] text-muted">{{ $d->menunggu_count ?? 0 }} Menunggu</p>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($aktif)
                                        <span class="inline-flex rounded-full bg-[#D9F5EA] px-2.5 py-1 text-[11px] font-semibold text-[#1B7A57]">Aktif</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate/15 px-2.5 py-1 text-[11px] font-semibold text-muted">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.dosen.edit', $d) }}" title="Edit Data {{ $d->nama_lengkap }}"
                                           class="grid h-8 w-8 place-items-center rounded-lg text-brand transition hover:bg-ice/60">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.dosen.destroy', $d) }}"
                                              onsubmit="return confirm('Hapus data dosen {{ addslashes($d->nama_lengkap) }} beserta akunnya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus {{ $d->nama_lengkap }}"
                                                    class="grid h-8 w-8 place-items-center rounded-lg text-red-600 transition hover:bg-red-50">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-sm text-muted">
                                    Belum ada data dosen yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($dosen instanceof \Illuminate\Pagination\LengthAwarePaginator && $dosen->total() > 0)
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-6 py-4 text-xs text-muted">
                    <p>
                        Menampilkan {{ $dosen->firstItem() }}–{{ $dosen->lastItem() }} dari {{ number_format($dosen->total()) }} dosen
                    </p>
                    <div>
                        {{ $dosen->links() }}
                    </div>
                </div>
            @endif
        </section>
    </div>
</div>

{{-- Modal Impor CSV --}}
<div id="modal-impor-dosen" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-navy/50 p-4">
    <div class="w-full max-w-md rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-lg font-bold text-ink">Impor Data Dosen (CSV)</h2>
            <button type="button" onclick="document.getElementById('modal-impor-dosen').classList.add('hidden')"
                    class="rounded-lg p-1 text-muted hover:bg-cream hover:text-ink">&times;</button>
        </div>
        <p class="mt-2 text-xs text-muted">
            Urutan kolom CSV: <code class="rounded bg-cream px-1 py-0.5 text-[11px] text-ink">nip,nama_lengkap,email_institusi,jabatan,no_telepon,username,password</code>
        </p>

        <form method="POST" action="{{ route('admin.dosen.import') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <input type="file" name="file_csv" accept=".csv,.txt" required
                   class="block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-impor-dosen').classList.add('hidden')"
                        class="h-9 rounded-xl border border-line px-4 text-xs font-semibold text-muted hover:text-ink">
                    Batal
                </button>
                <button type="submit" class="h-9 rounded-xl bg-brand px-4 text-xs font-semibold text-white hover:bg-brand-dark">
                    Unggah &amp; Impor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
