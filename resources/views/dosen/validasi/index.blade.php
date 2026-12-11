@extends('layouts.dosen')

@section('title', 'Validasi Administratif & Poin Keaktifan')

@section('content')
@php
    $tabs = [
        'menunggu' => 'Menunggu Pengesahan ('.number_format($counts['menunggu_admin']).')',
        'revisi' => 'Perlu Revisi ('.number_format($counts['revisi']).')',
        'terverifikasi' => 'Terverifikasi ('.number_format($counts['terverifikasi_total']).')',
        'semua' => 'Semua Riwayat',
    ];
    $kategoriBadge = [
        'lomba' => 'bg-ice text-brand',
        'organisasi' => 'bg-sky/30 text-brand',
        'proyek' => 'bg-ice/80 text-ink',
    ];
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Validasi &amp; Poin</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Validasi Administratif &amp; Poin Keaktifan</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('modal-pedoman-poin').classList.remove('hidden')"
                    class="flex h-10 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand transition hover:bg-ice/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>
                </svg>
                Atur Pedoman Bobot Poin
            </button>

            <a href="{{ route('dosen.validasi-poin.export') }}"
               class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/>
                </svg>
                Ekspor Log Validasi
            </a>
        </div>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan antrean kosong.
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

        {{-- Status Antrean Validasi --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="flex items-center justify-between gap-4 rounded-card border-2 border-gold bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Menunggu Pengesahan Admin</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand">{{ number_format($counts['menunggu_admin']) }} Pengajuan</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="4" width="16" height="16" rx="2"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Sudah Divalidasi Dosen</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($counts['disetujui_dosen']) }} Pengajuan</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Mandiri / Organisasi (Non-Dosen)</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($counts['mandiri_organisasi']) }} Pengajuan</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Total Terverifikasi Bulan Ini</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($counts['terverifikasi_bulan_ini']) }} Aktivitas</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#D9F5EA] text-[#1B7A57]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
            </article>
        </section>

        {{-- Tab Status & Filter --}}
        <section class="rounded-card border border-line bg-white p-5 shadow-card">
            <div class="flex flex-wrap gap-6 border-b border-line">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('dosen.validasi-poin', array_merge(request()->except('selected', 'tab'), ['tab' => $key])) }}"
                       class="border-b-2 pb-3 text-xs font-semibold no-underline transition {{ $filters['tab'] === $key ? 'border-brand text-brand' : 'border-transparent text-muted hover:text-ink' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('dosen.validasi-poin') }}" class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center">
                <input type="hidden" name="tab" value="{{ $filters['tab'] }}">

                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari NIM, Nama Mahasiswa, atau Judul Kegiatan..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="kategori" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Semua Kategori</option>
                        <option value="lomba" @selected($filters['kategori'] === 'lomba')>Lomba &amp; Prestasi</option>
                        <option value="proyek" @selected($filters['kategori'] === 'proyek')>Proyek Riset / Karya</option>
                        <option value="organisasi" @selected($filters['kategori'] === 'organisasi')>Organisasi</option>
                    </select>

                    <select name="status_dosen" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Status Dosen</option>
                        <option value="disetujui" @selected($filters['status_dosen'] === 'disetujui')>Valid (Disetujui Dosen)</option>
                        <option value="menunggu" @selected($filters['status_dosen'] === 'menunggu')>Menunggu Dosen</option>
                        <option value="tidak_perlu" @selected($filters['status_dosen'] === 'tidak_perlu')>Mandiri / Organisasi</option>
                        <option value="revisi" @selected($filters['status_dosen'] === 'revisi')>Perlu Revisi</option>
                    </select>
                </div>
            </form>
        </section>

        {{-- Split View: Tabel Antrean (65%) + Panel Pemeriksaan (35%) --}}
        <section class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
            {{-- Left: Verification Queue Table --}}
            <div class="overflow-hidden rounded-card border border-line bg-white shadow-card">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left text-xs">
                        <thead>
                            <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                <th class="px-4 py-3.5">Mahasiswa</th>
                                <th class="px-4 py-3.5">Aktivitas &amp; Kategori</th>
                                <th class="px-4 py-3.5">Validasi Dosen</th>
                                <th class="px-4 py-3.5">Bukti</th>
                                <th class="px-4 py-3.5 text-right">Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($items as $row)
                                @php
                                    $isSelected = $selectedItem && $selectedItem['id'] === $row['id'];
                                    $selectUrl = route('dosen.validasi-poin', array_merge($filters, ['selected' => $row['id']]));
                                @endphp
                                <tr onclick="window.location='{{ $selectUrl }}'"
                                    class="cursor-pointer transition {{ $isSelected ? 'bg-ice/40' : 'hover:bg-cream/30' }}">
                                    <td class="px-4 py-4 align-top">
                                        <p class="font-semibold text-ink">{{ $row['mahasiswa_nama'] }}</p>
                                        <p class="mt-0.5 text-[11px] text-muted">{{ $row['mahasiswa_nim'] }}</p>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $kategoriBadge[$row['kategori_slug']] ?? 'bg-ice text-brand' }}">
                                            {{ $row['kategori_label'] }}
                                        </span>
                                        <p class="mt-1.5 font-medium text-ink">{{ $row['judul'] }}</p>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        @if ($row['status_dosen'] === 'disetujui')
                                            <span class="inline-flex rounded-full bg-[#D9F5EA] px-2.5 py-1 text-[11px] font-medium text-[#1B7A57]">
                                                Valid{{ $row['dosen_nama'] ? ': '.$row['dosen_nama'] : '' }}
                                            </span>
                                        @elseif ($row['status_dosen'] === 'tidak_perlu' || $row['kategori_slug'] === 'organisasi')
                                            <span class="inline-flex rounded-full bg-slate/15 px-2.5 py-1 text-[11px] font-medium text-muted">
                                                Mandiri / Organisasi
                                            </span>
                                        @elseif ($row['status_dosen'] === 'revisi')
                                            <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-medium text-red-700">
                                                Perlu Revisi
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gold/40 px-2.5 py-1 text-[11px] font-medium text-[#271900]">
                                                Menunggu Dosen
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        @if (! empty($row['file_bukti']))
                                            <a href="{{ asset('storage/'.$row['file_bukti']) }}" target="_blank" onclick="event.stopPropagation()"
                                               class="inline-flex items-center gap-1 rounded-lg border border-line bg-white px-2.5 py-1 text-[11px] font-medium text-brand no-underline hover:border-brand">
                                                Pratinjau
                                            </a>
                                        @else
                                            <span class="text-[11px] text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-right align-top">
                                        <span class="inline-flex rounded-full bg-gold px-2.5 py-0.5 text-[11px] font-bold text-[#271900]">
                                            +{{ $row['poin'] }} Poin
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center text-sm text-muted">
                                        Tidak ada pengajuan pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Right: Quick Document & Point Verification Inspector Card --}}
            <aside class="rounded-card border-2 border-brand/40 bg-white p-5 shadow-card">
                @if ($selectedItem)
                    @php
                        $statusBadge = match ($selectedItem['status_admin']) {
                            'terverifikasi' => ['bg-[#D9F5EA] text-[#1B7A57]', 'Terverifikasi'],
                            'revisi' => ['bg-red-100 text-red-700', 'Perlu Revisi'],
                            default => ['bg-gold text-[#271900]', 'Menunggu Pengesahan'],
                        };
                        $buktiNama = $selectedItem['file_bukti'] ? basename($selectedItem['file_bukti']) : 'Belum ada file bukti';
                        $defaultPoin = $selectedItem['poin'] > 0 ? $selectedItem['poin'] : 20;
                    @endphp

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-display text-sm font-bold text-brand">Panel Pemeriksaan &amp; Penetapan Poin</h2>
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $statusBadge[0] }}">
                            {{ $statusBadge[1] }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-xl bg-cream/70 p-3.5 text-xs">
                        <p class="font-bold text-ink">{{ $selectedItem['mahasiswa_nama'] }} — {{ $selectedItem['mahasiswa_nim'] }}</p>
                        <p class="mt-1 font-medium text-brand">Kategori: {{ $selectedItem['kategori_label'] }}</p>
                        <p class="mt-1 text-ink">{{ $selectedItem['judul'] }}</p>
                        @if (! empty($selectedItem['catatan_revisi']))
                            <p class="mt-2 border-t border-line pt-2 text-[11px] text-muted">
                                Catatan: {{ $selectedItem['catatan_revisi'] }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-4">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="truncate font-medium text-ink" title="{{ $buktiNama }}">{{ $buktiNama }}</span>
                            @if (! empty($selectedItem['file_bukti']))
                                <a href="{{ asset('storage/'.$selectedItem['file_bukti']) }}" target="_blank"
                                   class="shrink-0 font-semibold text-brand no-underline hover:underline">Perbesar</a>
                            @endif
                        </div>

                        <div class="mt-2 grid h-28 place-items-center rounded-xl border border-dashed border-line bg-cream/40 px-4 text-center text-[11px] text-muted">
                            @if (! empty($selectedItem['file_bukti']))
                                <a href="{{ asset('storage/'.$selectedItem['file_bukti']) }}" target="_blank"
                                   class="font-semibold text-brand no-underline hover:underline">
                                    Klik untuk membuka dokumen bukti
                                </a>
                            @else
                                Tidak ada dokumen bukti terlampir
                            @endif
                        </div>
                    </div>

                    <form method="POST" action="{{ route('dosen.validasi-poin.sahkan', $selectedItem['id']) }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="tab" value="{{ $filters['tab'] }}">
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                        <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                        <input type="hidden" name="status_dosen" value="{{ $filters['status_dosen'] }}">

                        <div>
                            <label for="input-poin-keaktifan" class="block text-xs font-semibold text-ink">Tetapkan Bobot Poin Keaktifan</label>
                            <input id="input-poin-keaktifan" type="number" name="poin" min="1" max="500"
                                   value="{{ old('poin', $defaultPoin) }}" required
                                   class="mt-1.5 h-10 w-28 rounded-xl border border-sky px-3 text-sm font-bold text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">

                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ([10, 15, 20, 25] as $preset)
                                    <button type="button"
                                            onclick="document.getElementById('input-poin-keaktifan').value = {{ $preset }}"
                                            class="rounded-full bg-gold/60 px-2.5 py-1 text-[11px] font-bold text-[#271900] transition hover:bg-gold">
                                        +{{ $preset }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label for="catatan-validasi" class="block text-xs font-semibold text-ink">Catatan Validasi / Alasan Revisi (Opsional)</label>
                            <textarea id="catatan-validasi" name="catatan_revisi" rows="3"
                                      placeholder="Tuliskan catatan jika dokumen perlu diperbaiki mahasiswa..."
                                      class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">{{ old('catatan_revisi') }}</textarea>
                        </div>

                        <div class="space-y-2">
                            <button type="submit"
                                    class="flex h-10 w-full items-center justify-center gap-2 rounded-xl bg-brand text-xs font-semibold text-white transition hover:bg-brand-dark">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/>
                                </svg>
                                Sahkan &amp; Terbitkan Lencana
                            </button>

                            <button type="submit"
                                    formaction="{{ route('dosen.validasi-poin.revisi', $selectedItem['id']) }}"
                                    class="flex h-10 w-full items-center justify-center rounded-xl border border-red-400 bg-white text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                Minta Revisi
                            </button>
                        </div>
                    </form>
                @else
                    <div class="py-12 text-center text-xs text-muted">
                        Pilih salah satu pengajuan dari tabel di sebelah kiri untuk memeriksa dokumen dan menetapkan poin keaktifan.
                    </div>
                @endif
            </aside>
        </section>
    </div>
</div>

{{-- Modal Pedoman Bobot Poin --}}
<div id="modal-pedoman-poin" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-navy/50 p-4">
    <div class="w-full max-w-lg rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-lg font-bold text-ink">Pedoman Bobot Poin Keaktifan</h2>
            <button type="button" onclick="document.getElementById('modal-pedoman-poin').classList.add('hidden')"
                    class="rounded-lg p-1 text-muted hover:bg-cream hover:text-ink">&times;</button>
        </div>
        <p class="mt-1 text-xs text-muted">Acuan penetapan bobot poin untuk pengesahan portofolio mahasiswa.</p>

        <div class="mt-4 divide-y divide-line rounded-xl border border-line">
            @foreach ($pedoman as $item)
                <div class="flex items-center justify-between px-4 py-3 text-xs">
                    <span class="font-medium text-ink">{{ $item['kategori'] }}</span>
                    <span class="rounded-full bg-gold px-2.5 py-0.5 font-bold text-[#271900]">+{{ $item['poin'] }} Poin</span>
                </div>
            @endforeach
        </div>

        <div class="mt-4 flex justify-end">
            <button type="button" onclick="document.getElementById('modal-pedoman-poin').classList.add('hidden')"
                    class="h-9 rounded-xl bg-brand px-4 text-xs font-semibold text-white hover:bg-brand-dark">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection
