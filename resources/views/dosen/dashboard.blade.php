@extends('layouts.dosen')

@section('title', 'Dashboard Validasi Dosen')

@section('content')
@php
    $tabs = [
        'menunggu' => 'Perlu Validasi',
        'revisi' => 'Diminta Revisi',
        'disetujui' => 'Sudah Divalidasi',
    ];
    $statusBadge = [
        'menunggu' => 'bg-gold/45 text-[#271900]',
        'revisi' => 'bg-red-50 text-red-700',
        'disetujui' => 'bg-[#D9F5EA] text-[#1B7A57]',
    ];
    $selectedId = $selected['validasi_id'] ?? $selected['aktivitas_id'] ?? null;
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Dosen / Antrean Validasi</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Dashboard Validasi Keterlibatan Mahasiswa</h1>
        </div>
        <div class="flex max-w-xl items-start gap-3 rounded-full bg-ice/60 px-5 py-3">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/><path d="M12 11v5M12 8h.01"/>
            </svg>
            <p class="text-xs leading-5 text-brand">Menampilkan pengajuan proyek &amp; lomba mahasiswa yang menandai nama Anda sebagai validator.</p>
        </div>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan angka <strong>0</strong> dan keterangan &ldquo;Belum ada data&rdquo;.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">{{ $errors->first() }}</div>
        @endif

        {{-- Ringkasan validasi dosen --}}
        <section class="grid gap-4 md:grid-cols-3">
            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Menunggu Validasi Anda</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($menunggu) }} Pengajuan</p>
                <p class="mt-2"><span class="inline-flex rounded-full bg-gold/35 px-3 py-1 text-[11px] font-semibold text-[#271900]">Perlu Tinjauan</span></p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Telah Anda Validasi</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($divalidasi) }} Aktivitas</p>
                <p class="mt-2 text-[11px] text-muted">Semester Ganjil 2026/2027</p>
            </div>

            <div class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-medium text-muted">Mahasiswa Bimbingan / Terlibat</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3 3 0 0 1 0 5.5"/><path d="M16 15a5 5 0 0 1 5 5"/></svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-bold text-ink">{{ number_format($mahasiswaCount) }} Mahasiswa</p>
                <p class="mt-2 text-[11px] text-muted">Proyek, Lomba &amp; Pengabdian</p>
            </div>
        </section>

        {{-- Ruang kerja validasi --}}
        <section class="grid gap-4 xl:grid-cols-[7fr_4fr]">
            {{-- Daftar pengajuan --}}
            <div class="rounded-card border border-line bg-white p-6 shadow-card">
                <h2 class="font-display text-base font-bold text-ink">Daftar Pengajuan Menandai Anda (Tagged)</h2>

                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach ($tabs as $key => $label)
                        <a href="{{ route('dosen.dashboard', array_filter(['status' => $key, 'q' => $q, 'jenis' => $jenis])) }}"
                           class="rounded-full px-3 py-1.5 text-[11px] font-semibold no-underline transition{{ $status === $key ? ' bg-brand text-white' : ' bg-cream text-muted hover:text-brand' }}">
                            {{ $label }} ({{ $tabCounts[$key] }})
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('dosen.dashboard') }}" class="mt-4 flex flex-wrap gap-2">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <div class="relative flex-1">
                        <input type="search" name="q" value="{{ $q }}" placeholder="Cari NIM atau Nama Mahasiswa..."
                               class="h-9 w-full rounded-xl border border-line pl-8 pr-3 text-xs outline-none focus:border-brand focus:ring-2 focus:ring-sky/50">
                        <svg class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    </div>
                    <select name="jenis" class="h-9 rounded-xl border border-line bg-white px-3 text-xs text-muted outline-none focus:border-brand">
                        <option value="">Semua Jenis</option>
                        <option value="proyek" @selected($jenis === 'proyek')>Proyek</option>
                        <option value="lomba" @selected($jenis === 'lomba')>Lomba</option>
                    </select>
                    <button type="submit" class="h-9 rounded-xl bg-brand px-4 text-xs font-semibold text-white">Cari</button>
                </form>

                <div class="mt-5 space-y-3">
                    @forelse ($daftar as $item)
                        @php($aktif = $selected && (($selected['validasi_id'] && $selected['validasi_id'] == $item['validasi_id']) || ($selected['aktivitas_id'] ?? null) === $item['aktivitas_id']))
                        <article class="rounded-xl border p-4 transition{{ $aktif ? ' border-brand bg-ice/25' : ' border-line bg-white' }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">{{ $item['kategori'] }}</span>
                                <span class="text-[11px] text-muted">{{ $item['status_teks'] }}</span>
                            </div>
                            <div class="mt-3 flex items-center gap-3">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-sky/30 text-[11px] font-semibold text-brand">{{ mb_strtoupper(mb_substr($item['nama'], 0, 1)) }}</span>
                                <div>
                                    <p class="text-xs font-semibold text-ink">{{ $item['nama'] }} (NIM {{ $item['nim'] }})</p>
                                    <p class="text-[11px] text-muted">{{ $item['peran'] }}</p>
                                </div>
                            </div>
                            <h3 class="mt-3 font-display text-sm font-bold text-ink">{{ $item['judul'] }}</h3>
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-line/70 pt-3">
                                <span class="inline-flex items-center gap-2 text-[11px] text-muted">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Z"/><path d="M14 3v6h6"/></svg>
                                    {{ $item['file_bukti'] !== '' ? $item['file_bukti'] : 'Belum ada data bukti' }}
                                </span>
                                <a href="{{ route('dosen.dashboard', array_filter(['status' => $status, 'q' => $q, 'jenis' => $jenis, 'id' => $item['validasi_id'] ?? $item['aktivitas_id']])) }}"
                                   class="rounded-lg px-3 py-1.5 text-[11px] font-semibold text-brand no-underline transition hover:bg-sky/20">{{ $aktif ? 'Sedang Ditinjau' : 'Tinjau' }}</a>
                            </div>
                        </article>
                    @empty
                        <p class="py-10 text-center text-sm text-muted">Belum ada data.</p>
                    @endforelse
                </div>
            </div>

            {{-- Panel validasi cepat --}}
            <div class="rounded-card border border-line bg-white p-6 shadow-card">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-display text-base font-bold text-ink">Panel Validasi Cepat</h2>
                    @if ($selected)
                        <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $statusBadge[$selected['status']] }}">
                            {{ $selected['status'] === 'menunggu' ? 'Menunggu Validasi' : ($selected['status'] === 'revisi' ? 'Diminta Revisi' : 'Sudah Divalidasi') }}
                        </span>
                    @endif
                </div>

                @if (! $selected)
                    <p class="py-10 text-center text-sm text-muted">Belum ada data.</p>
                @else
                    <div class="mt-4 rounded-xl bg-cream/60 p-4">
                        <p class="whitespace-pre-line text-xs font-semibold text-brand">{{ $selected['nama'] }} • NIM {{ $selected['nim'] }} (Angkatan {{ $selected['angkatan'] }})</p>
                        <h3 class="mt-2 whitespace-pre-line font-display text-sm font-bold text-ink">{{ $selected['judul'] }}</h3>
                        <p class="mt-2 text-[11px] text-muted">{{ $selected['periode'] }} • {{ $selected['peran'] }}</p>
                        <p class="mt-3 whitespace-pre-line text-xs leading-5 text-muted">{{ $selected['deskripsi'] }}</p>
                    </div>

                    <div class="mt-4 rounded-xl border border-line bg-cream/40 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-medium text-ink">{{ $selected['file_bukti'] !== '' ? $selected['file_bukti'] : 'Belum ada data bukti' }}</p>
                            @if ($selected['file_bukti'] !== '')
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($selected['file_bukti']) }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand no-underline">Perbesar Bukti
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                                </a>
                            @endif
                        </div>
                        <div class="mt-3 h-32 overflow-hidden rounded-lg bg-[repeating-linear-gradient(45deg,#E5EAF0,#E5EAF0_8px,#F5F7FA_8px,#F5F7FA_16px)]"></div>
                    </div>

                    <form method="POST" action="{{ route('dosen.validasi.revisi', [$selected['slug'], $selected['aktivitas_id']]) }}" class="mt-4">
                        @csrf
                        <label for="catatan_revisi" class="text-xs font-medium text-ink">Catatan Validasi / Arahan Revisi <span class="text-muted">(Wajib diisi jika meminta revisi)</span></label>
                        <textarea id="catatan_revisi" name="catatan_revisi" rows="3"
                                  placeholder="Contoh: Ketersediaan sesuai, atau mohon unggah surat tugas bertanda tangan..."
                                  class="mt-2 w-full rounded-xl border border-line bg-white px-3 py-2 text-xs outline-none focus:border-brand focus:ring-2 focus:ring-sky/50">{{ old('catatan_revisi', $selected['catatan']) }}</textarea>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <button type="submit"
                                    class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-red-300 px-3 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                                Minta Revisi
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('dosen.validasi.setujui', [$selected['slug'], $selected['aktivitas_id']]) }}" class="mt-2">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                            Setujui (Valid)
                        </button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
