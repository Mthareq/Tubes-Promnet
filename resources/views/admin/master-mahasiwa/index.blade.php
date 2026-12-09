@extends('layouts.admin')

@section('title', 'Data Master Mahasiswa')

@section('content')
@php
    $exportUrl = route('admin.mahasiswa.export', array_filter($filters, fn ($v) => $v !== ''));
    $publikProfilUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa')
        : url('publik/profil-mahasiswa');
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Master Data / Mahasiswa</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Data Master Mahasiswa</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('modal-impor-mahasiswa').classList.remove('hidden')"
                    class="flex h-10 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand transition hover:bg-ice/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="m9 15 3-3 3 3"/>
                </svg>
                Impor Data (CSV/Excel)
            </button>

            <a href="{{ route('admin.mahasiswa.create') }}"
               class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Mahasiswa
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

        {{-- Ringkasan Data Mahasiswa --}}
        <section class="grid gap-4 md:grid-cols-3">
            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Total Mahasiswa Terdaftar</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($totalMahasiswa) }} Mahasiswa</p>
                </div>
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14a5 5 0 0 1 6 6"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Profil Portofolio Lengkap</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($profilLengkapCount) }} Mahasiswa</p>
                </div>
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-[#D9F5EA] text-[#1B7A57]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2 14.8 4.8 18.8 5.2 19.2 9.2 22 12 19.2 14.8 18.8 18.8 14.8 19.2 12 22 9.2 19.2 5.2 18.8 4.8 14.8 2 12 4.8 9.2 5.2 5.2 9.2 4.8Z"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Rata-rata Poin Keaktifan</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand">{{ number_format($rataRataPoin, 1) }} Poin</p>
                </div>
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="9" r="6"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/>
                    </svg>
                </span>
            </article>
        </section>

        {{-- Pencarian & Filter Mahasiswa --}}
        <section class="rounded-card border border-line bg-white p-4 shadow-card">
            <form method="GET" action="{{ route('admin.mahasiswa') }}" class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari berdasarkan NIM, Nama Lengkap, atau Keahlian..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="angkatan" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatanList as $thn)
                            <option value="{{ $thn }}" @selected((string) $filters['angkatan'] === (string) $thn)>Angkatan {{ $thn }}</option>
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
                        <option value="nim_asc" @selected($filters['sort'] === 'nim_asc')>Urutkan: NIM (A-Z)</option>
                        <option value="nim_desc" @selected($filters['sort'] === 'nim_desc')>Urutkan: NIM (Z-A)</option>
                        <option value="nama_asc" @selected($filters['sort'] === 'nama_asc')>Urutkan: Nama (A-Z)</option>
                        <option value="angkatan_desc" @selected($filters['sort'] === 'angkatan_desc')>Urutkan: Angkatan Terbaru</option>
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

        {{-- Tabel Data Master Mahasiswa --}}
        <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                            <th class="w-10 px-4 py-3.5">
                                <input type="checkbox" aria-label="Pilih semua mahasiswa" class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                            </th>
                            <th class="px-4 py-3.5">Mahasiswa</th>
                            <th class="px-4 py-3.5">Angkatan</th>
                            <th class="px-4 py-3.5">Headline &amp; Keahlian</th>
                            <th class="px-4 py-3.5">Kontak &amp; Portofolio</th>
                            <th class="px-4 py-3.5">Total Poin</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($mahasiswa as $mhs)
                            @php
                                $skills = is_array($mhs->daftar_keahlian) ? $mhs->daftar_keahlian : [];
                                $tampilSkills = array_slice($skills, 0, 3);
                                $sisaSkills = max(0, count($skills) - 3);
                                $initial = collect(explode(' ', trim($mhs->nama)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('');
                                $aktif = (bool) ($mhs->pengguna?->status_aktif ?? false);
                            @endphp
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-4">
                                    <input type="checkbox" aria-label="Pilih {{ $mhs->nama }}" class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-ice font-display text-xs font-bold text-brand">
                                            {{ $initial ?: 'MH' }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-ink">{{ $mhs->nama }}</p>
                                            <p class="text-[11px] text-muted">{{ $mhs->nim }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full bg-ice px-2.5 py-1 text-[11px] font-semibold text-brand">
                                        {{ $mhs->angkatan }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-ink">{{ $mhs->bio_headline ?: 'Belum ada headline' }}</p>
                                    @if (count($tampilSkills) > 0)
                                        <div class="mt-1.5 flex flex-wrap items-center gap-1">
                                            @foreach ($tampilSkills as $skill)
                                                <span class="rounded-md bg-ice/70 px-2 py-0.5 text-[10px] font-medium text-brand">{{ $skill }}</span>
                                            @endforeach
                                            @if ($sisaSkills > 0)
                                                <span class="text-[10px] font-semibold text-muted">+{{ $sisaSkills }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <p class="text-ink">{{ $mhs->pengguna?->email_institusi ?? ($mhs->kontak ?: '-') }}</p>
                                    <a href="{{ $publikProfilUrl }}?nim={{ urlencode($mhs->nim) }}"
                                       class="mt-1 inline-flex items-center gap-1 text-[11px] font-semibold text-brand no-underline hover:underline">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/>
                                        </svg>
                                        Portofolio Publik
                                    </a>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                        {{ $mhs->total_poin ?? 0 }} Poin
                                    </span>
                                    <p class="mt-1 text-[11px] text-muted">{{ $mhs->terverifikasi_count ?? 0 }} Terverifikasi</p>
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
                                        <a href="{{ $publikProfilUrl }}?nim={{ urlencode($mhs->nim) }}" title="Lihat Profil Publik"
                                           class="grid h-8 w-8 place-items-center rounded-lg text-ink transition hover:bg-ice/60 hover:text-brand">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.mahasiswa.edit', $mhs) }}" title="Edit Data {{ $mhs->nama }}"
                                           class="grid h-8 w-8 place-items-center rounded-lg text-brand transition hover:bg-ice/60">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.mahasiswa.destroy', $mhs) }}"
                                              onsubmit="return confirm('Hapus data mahasiswa {{ addslashes($mhs->nama) }} beserta akunnya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus {{ $mhs->nama }}"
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
                                <td colspan="8" class="px-4 py-12 text-center text-sm text-muted">
                                    Belum ada data mahasiswa yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($mahasiswa instanceof \Illuminate\Pagination\LengthAwarePaginator && $mahasiswa->total() > 0)
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-6 py-4 text-xs text-muted">
                    <p>
                        Menampilkan {{ $mahasiswa->firstItem() }}–{{ $mahasiswa->lastItem() }} dari {{ number_format($mahasiswa->total()) }} mahasiswa
                    </p>
                    <div>
                        {{ $mahasiswa->links() }}
                    </div>
                </div>
            @endif
        </section>
    </div>
</div>

{{-- Modal Impor CSV --}}
<div id="modal-impor-mahasiswa" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-navy/50 p-4">
    <div class="w-full max-w-md rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-lg font-bold text-ink">Impor Data Mahasiswa (CSV)</h2>
            <button type="button" onclick="document.getElementById('modal-impor-mahasiswa').classList.add('hidden')"
                    class="rounded-lg p-1 text-muted hover:bg-cream hover:text-ink">&times;</button>
        </div>
        <p class="mt-2 text-xs text-muted">
            Urutan kolom CSV: <code class="rounded bg-cream px-1 py-0.5 text-[11px] text-ink">nim,nama,angkatan,email_institusi,username,password,bio_headline,keahlian,kontak</code>
        </p>

        <form method="POST" action="{{ route('admin.mahasiswa.import') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <input type="file" name="file_csv" accept=".csv,.txt" required
                   class="block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-impor-mahasiswa').classList.add('hidden')"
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
