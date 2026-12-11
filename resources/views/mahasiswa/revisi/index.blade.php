@extends('layouts.mahasiswa')

@section('title', 'Pemantauan Status Validasi & Revisi')

@section('content')
@php
    $tabs = [
        'semua' => 'Semua Pengajuan ('.$counts['semua'].')',
        'revisi' => 'Perlu Revisi ('.$counts['revisi'].')',
        'proses' => 'Dalam Proses Validasi ('.$counts['proses'].')',
        'terverifikasi' => 'Terverifikasi ('.$counts['terverifikasi'].')',
    ];
    $publikUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa')
        : url('publik/profil-mahasiswa');
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Status Validasi</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Pemantauan Status Validasi &amp; Revisi</h1>
        </div>

        <div class="flex max-w-md items-center gap-2.5 rounded-xl border border-sky/60 bg-ice/40 px-4 py-2.5 text-[11px] font-medium text-brand">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/><path d="M12 16v-4M12 8h.01"/>
            </svg>
            <span>Aktivitas berstatus Terverifikasi otomatis tampil dengan lencana Verified di profil publik.</span>
        </div>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Menampilkan daftar status validasi kosong.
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

        {{-- Ringkasan Status Validasi --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-card border-2 border-red-300 bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Perlu Revisi Segera</p>
                        <p class="mt-2 font-display text-2xl font-bold text-red-600">{{ $counts['revisi'] }} Pengajuan</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-50 text-red-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] font-medium text-red-600">Periksa catatan dosen validator</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Menunggu Validasi Dosen</p>
                        <p class="mt-2 font-display text-2xl font-bold text-ink">{{ $counts['menunggu_dosen'] }} Pengajuan</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] text-muted">Tahap pemeriksaan pembimbing</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Menunggu Pengesahan Admin</p>
                        <p class="mt-2 font-display text-2xl font-bold text-ink">{{ $counts['menunggu_admin'] }} Pengajuan</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] font-medium text-brand">Menunggu penetapan poin Prodi</p>
            </article>

            <article class="rounded-card border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted">Terverifikasi &amp; Tayang</p>
                        <p class="mt-2 font-display text-2xl font-bold text-brand">{{ $counts['terverifikasi'] }} Pengajuan</p>
                    </div>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2 14.8 4.8 18.8 5.2 19.2 9.2 22 12 19.2 14.8 18.8 18.8 14.8 19.2 12 22 9.2 19.2 5.2 18.8 4.8 14.8 2 12 4.8 9.2 5.2 5.2 9.2 4.8Z"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-[11px] font-medium text-[#1B7A57]">Aktif di portofolio publik</p>
            </article>
        </section>

        {{-- Filter & Pencarian Status Validasi --}}
        <section class="rounded-card border border-line bg-white p-5 shadow-card">
            <div class="flex flex-wrap gap-2">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('mahasiswa.validasi', array_merge(request()->except('tab'), ['tab' => $key])) }}"
                       class="rounded-full px-3.5 py-1.5 text-xs font-semibold no-underline transition {{ $filters['tab'] === $key ? 'bg-brand text-white' : 'bg-cream text-muted hover:text-ink' }}">
                        @if ($key === 'revisi')
                            <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full {{ $filters['tab'] === $key ? 'bg-white' : 'bg-red-500' }}"></span>
                        @endif
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('mahasiswa.validasi') }}" class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <input type="hidden" name="tab" value="{{ $filters['tab'] }}">

                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari judul kegiatan atau nama validator..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <select name="kategori" onchange="this.form.submit()"
                        class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                    <option value="">Semua Kategori</option>
                    <option value="proyek" @selected($filters['kategori'] === 'proyek')>Pengalaman Proyek</option>
                    <option value="organisasi" @selected($filters['kategori'] === 'organisasi')>Organisasi &amp; Kepanitiaan</option>
                    <option value="lomba" @selected($filters['kategori'] === 'lomba')>Lomba &amp; Prestasi</option>
                </select>
            </form>
        </section>

        {{-- Daftar Status Pengajuan dan Revisi --}}
        <section class="space-y-4">
            @forelse ($items as $item)
                @php
                    $p = $item['pipeline'];
                    $borderClass = $p === 'revisi' ? 'border-2 border-red-300' : 'border border-line';
                    $buktiNama = $item['file_bukti'] ? basename($item['file_bukti']) : 'Belum ada berkas bukti';
                @endphp

                <article class="rounded-card {{ $borderClass }} bg-white p-6 shadow-card">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                                {{ $item['kategori_label'] }}
                            </span>
                            <span class="text-[11px] text-muted">
                                {{ $p === 'terverifikasi' ? 'Disahkan pada' : 'Diajukan pada' }}
                                {{ $item['updated_at']?->translatedFormat('d M Y') ?? '-' }}
                            </span>
                        </div>

                        @if ($p === 'revisi')
                            <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-3 py-1 text-[11px] font-semibold text-red-600">
                                ! Perlu Revisi
                            </span>
                        @elseif ($p === 'terverifikasi')
                            <span class="inline-flex items-center gap-1 rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                Terverifikasi • +{{ $item['poin'] }} Poin
                            </span>
                        @elseif ($p === 'menunggu_admin')
                            <span class="inline-flex rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                                Menunggu Pengesahan Admin
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-gold/50 px-3 py-1 text-[11px] font-semibold text-[#271900]">
                                Menunggu Validasi Dosen
                            </span>
                        @endif
                    </div>

                    <h2 class="mt-3 font-display text-lg font-bold text-ink">{{ $item['judul'] }}</h2>

                    {{-- 3-Step Pipeline --}}
                    <div class="mt-4 grid gap-3 rounded-xl px-4 py-3 text-xs sm:grid-cols-3 {{ $p === 'terverifikasi' ? 'bg-[#D9F5EA]/50' : 'bg-cream/60' }}">
                        <div class="flex items-center gap-2 font-medium text-ink">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand text-[10px] font-bold text-white">&#10003;</span>
                            <span>1. Diunggah Mahasiswa</span>
                        </div>

                        <div class="flex items-center gap-2 font-medium {{ $p === 'revisi' ? 'text-red-600' : 'text-brand' }}">
                            @if ($p === 'revisi')
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-red-600 text-[10px] font-bold text-white">!</span>
                                <span>2. Revisi Diperlukan{{ $item['dosen_nama'] ? ' ('.$item['dosen_nama'].')' : '' }}</span>
                            @elseif (in_array($p, ['menunggu_admin', 'terverifikasi'], true))
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand text-[10px] font-bold text-white">&#10003;</span>
                                <span>
                                    {{ $item['status_dosen'] === 'tidak_perlu'
                                        ? '2. Jalur Mandiri / Organisasi'
                                        : '2. Disetujui Dosen'.($item['dosen_nama'] ? ' ('.$item['dosen_nama'].')' : '') }}
                                </span>
                            @else
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold text-[10px] font-bold text-[#271900]">2</span>
                                <span>2. Menunggu Dosen{{ $item['dosen_nama'] ? ' ('.$item['dosen_nama'].')' : '' }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 font-medium {{ $p === 'terverifikasi' ? 'text-ink' : 'text-muted' }}">
                            @if ($p === 'terverifikasi')
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold text-[10px] font-bold text-[#271900]">&#9733;</span>
                                <span>3. Disahkan Admin Prodi (+{{ $item['poin'] }} Poin)</span>
                            @elseif ($p === 'menunggu_admin')
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold text-[10px] font-bold text-[#271900]">3</span>
                                <span>3. Penetapan Poin oleh Admin Prodi</span>
                            @else
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-line text-[10px] font-bold text-muted">3</span>
                                <span>3. Pengesahan &amp; Poin Admin Prodi</span>
                            @endif
                        </div>
                    </div>

                    {{-- Catatan Revisi --}}
                    @if ($p === 'revisi')
                        <div class="mt-4 rounded-xl border border-gold bg-cream/70 p-4 text-xs">
                            <p class="font-semibold text-ink">
                                Catatan Revisi{{ $item['dosen_nama'] ? ' dari '.$item['dosen_nama'] : '' }}:
                            </p>
                            <p class="mt-1 leading-relaxed text-ink">
                                {{ $item['catatan_revisi'] ?: 'Mohon periksa kembali kesesuaian dokumen bukti dan detail aktivitas Anda.' }}
                            </p>
                        </div>
                    @endif

                    {{-- Footer Action Row --}}
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4 text-xs">
                        @if (! empty($item['file_bukti']))
                            <a href="{{ asset('storage/'.$item['file_bukti']) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-[11px] font-medium no-underline {{ $p === 'revisi' ? 'border-red-300 bg-red-50 text-red-700' : 'border-line bg-cream/40 text-brand hover:border-brand' }}">
                                {{ $buktiNama }}
                            </a>
                        @else
                            <span class="text-[11px] text-muted">{{ $buktiNama }}</span>
                        @endif

                        <div class="flex flex-wrap items-center gap-2.5">
                            @if ($p === 'revisi')
                                <a href="{{ $item['edit_url'] }}"
                                   class="flex h-9 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink no-underline transition hover:border-brand">
                                    Ubah Detail
                                </a>
                                <button type="button"
                                        onclick="bukaModalResubmit({{ $item['id'] }}, '{{ addslashes($item['judul']) }}')"
                                        class="flex h-9 items-center gap-1.5 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
                                    Ganti File Bukti &amp; Ajukan Ulang
                                </button>
                            @elseif ($p === 'terverifikasi')
                                <a href="{{ $publikUrl }}" target="_blank"
                                   class="text-xs font-semibold text-brand no-underline hover:underline">
                                    Lihat Lencana di Profil Publik &nearr;
                                </a>
                            @elseif (! empty($item['file_bukti']))
                                <a href="{{ asset('storage/'.$item['file_bukti']) }}" target="_blank"
                                   class="text-xs font-semibold text-brand no-underline hover:underline">
                                    Pratinjau Bukti
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-card border border-line bg-white p-12 text-center shadow-card">
                    <p class="text-sm text-muted">Belum ada pengajuan aktivitas pada filter ini.</p>
                </div>
            @endforelse
        </section>
    </div>
</div>

{{-- Modal Popup Ganti File Bukti & Ajukan Ulang --}}
<div id="modal-resubmit-bukti" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-navy/50 p-4">
    <div class="w-full max-w-md rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between border-b border-line pb-3">
            <h2 class="font-display text-base font-bold text-ink">Unggah Ulang Berkas Bukti</h2>
            <button type="button" onclick="document.getElementById('modal-resubmit-bukti').classList.add('hidden')"
                    class="rounded-lg p-1 text-muted hover:bg-cream hover:text-ink">&times;</button>
        </div>

        <p id="resubmit-judul" class="mt-3 text-xs font-semibold text-brand"></p>

        <form id="form-resubmit-bukti" method="POST" action="" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-ink">Berkas Bukti Baru (PDF / JPG / PNG, maks. 10MB) <span class="text-red-500">*</span></label>
                <input type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png,.webp" required
                       class="mt-1.5 block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-ink">Catatan Perbaikan (Opsional)</label>
                <textarea name="catatan_mahasiswa" rows="3"
                          placeholder="Jelaskan perbaikan yang telah Anda lakukan..."
                          class="mt-1.5 w-full rounded-xl border border-line p-3 text-xs text-ink outline-none focus:border-brand"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-resubmit-bukti').classList.add('hidden')"
                        class="h-9 rounded-xl border border-line px-4 text-xs font-semibold text-muted hover:text-ink">
                    Batal
                </button>
                <button type="submit" class="h-9 rounded-xl bg-brand px-4 text-xs font-semibold text-white hover:bg-brand-dark">
                    Kirim &amp; Ajukan Ulang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalResubmit(validasiId, judul) {
        document.getElementById('form-resubmit-bukti').action = "{{ url('/mahasiswa/validasi') }}/" + validasiId + "/resubmit";
        document.getElementById('resubmit-judul').textContent = judul;
        document.getElementById('modal-resubmit-bukti').classList.remove('hidden');
    }
</script>
@endsection
