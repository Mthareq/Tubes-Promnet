@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Hak Akses')

@section('content')
@php
    $tabs = [
        'semua' => 'Semua Pengguna ('.number_format($counts['semua']).')',
        'mahasiswa' => 'Mahasiswa ('.number_format($counts['mahasiswa']).')',
        'dosen' => 'Dosen ('.number_format($counts['dosen']).')',
        'admin' => 'Admin ('.number_format($counts['admin']).')',
    ];
    $roleBadge = [
        'mahasiswa' => 'bg-ice text-brand',
        'dosen' => 'bg-gold text-[#271900]',
        'admin' => 'bg-brand text-white',
    ];
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Pengaturan Sistem / Pengguna</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Manajemen Pengguna &amp; Hak Akses</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('modal-generate-massal').classList.remove('hidden')"
                    class="flex h-10 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand transition hover:bg-ice/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>
                </svg>
                Generate Akun Massal (CSV)
            </button>

            <a href="{{ route('admin.pengguna.create') }}"
               class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white no-underline transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/>
                </svg>
                Tambah Akun Pengguna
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

        {{-- Distribusi Peran Pengguna --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Total Seluruh Akun</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($counts['semua']) }} Akun</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14a5 5 0 0 1 6 6"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Peran Mahasiswa</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($counts['mahasiswa']) }} Akun</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-sky/40 text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Peran Dosen Validator</p>
                    <p class="mt-2 font-display text-2xl font-bold text-ink">{{ number_format($counts['dosen']) }} Akun</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold text-[#271900]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
            </article>

            <article class="flex items-center justify-between gap-4 rounded-card border border-line bg-white p-5 shadow-card">
                <div>
                    <p class="text-xs font-medium text-muted">Peran Administrator</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand">{{ number_format($counts['admin']) }} Akun</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-ice text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><circle cx="12" cy="11" r="2.5"/>
                    </svg>
                </span>
            </article>
        </section>

        {{-- Filter Peran & Pencarian Akun --}}
        <section class="rounded-card border border-line bg-white p-5 shadow-card">
            <div class="flex flex-wrap gap-6 border-b border-line">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('admin.pengguna', array_merge(request()->except('peran', 'page'), $key === 'semua' ? [] : ['peran' => $key])) }}"
                       class="border-b-2 pb-3 text-xs font-semibold no-underline transition {{ $filters['peran'] === $key ? 'border-brand text-brand' : 'border-transparent text-muted hover:text-ink' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.pengguna') }}" class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                @if ($filters['peran'] !== 'semua')
                    <input type="hidden" name="peran" value="{{ $filters['peran'] }}">
                @endif

                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}"
                           placeholder="Cari Username, NIM/NIP, Nama, atau Email Institusi..."
                           class="h-10 w-full rounded-xl border border-line bg-white pl-9 pr-3 text-xs text-ink outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="status" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="">Status Akun</option>
                        <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()"
                            class="h-10 rounded-xl border border-line bg-white px-3 text-xs font-medium text-ink outline-none focus:border-brand">
                        <option value="terbaru" @selected($filters['sort'] === 'terbaru')>Urutkan: Login / Update Terakhir</option>
                        <option value="username_asc" @selected($filters['sort'] === 'username_asc')>Urutkan: Username (A-Z)</option>
                        <option value="peran" @selected($filters['sort'] === 'peran')>Urutkan: Peran RBAC</option>
                    </select>
                </div>
            </form>
        </section>

        {{-- Tabel Akun Pengguna dan Hak Akses --}}
        <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-line bg-cream/40 text-[11px] font-semibold uppercase tracking-wide text-muted">
                            <th class="w-10 px-4 py-3.5">
                                <input type="checkbox" aria-label="Pilih semua pengguna" class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                            </th>
                            <th class="px-4 py-3.5">Pengguna &amp; Kredensial</th>
                            <th class="px-4 py-3.5">Email Institusi</th>
                            <th class="px-4 py-3.5">Peran (Role RBAC)</th>
                            <th class="px-4 py-3.5">Diperbarui</th>
                            <th class="px-4 py-3.5">Status Akun</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($pengguna as $user)
                            @php
                                $nama = $user->namaTampilan();
                                $initial = collect(explode(' ', trim($nama)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('');
                                $isSelf = auth()->id() === $user->id;
                            @endphp
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-4">
                                    <input type="checkbox" aria-label="Pilih {{ $nama }}" class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full font-display text-xs font-bold {{ $user->peran === 'admin' ? 'bg-brand text-white' : 'bg-ice text-brand' }}">
                                            {{ $initial ?: 'US' }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-ink">{{ $nama }}</p>
                                            <p class="text-[11px] text-muted">{{ '@' . $user->username }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-ink">
                                    {{ $user->email_institusi }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-semibold capitalize {{ $roleBadge[$user->peran] ?? 'bg-ice text-brand' }}">
                                        {{ $user->peran }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-muted">
                                    {{ $isSelf ? 'Sedang Aktif' : ($user->updated_at?->diffForHumans() ?? '-') }}
                                </td>
                                <td class="px-4 py-4">
                                    @if ($user->status_aktif)
                                        <span class="inline-flex rounded-full bg-[#D9F5EA] px-2.5 py-1 text-[11px] font-semibold text-[#1B7A57]">Aktif</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate/15 px-2.5 py-1 text-[11px] font-semibold text-muted">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        {{-- Reset Password --}}
                                        <form method="POST" action="{{ route('admin.pengguna.reset-password', $user) }}"
                                              onsubmit="return confirm('Reset kata sandi {{ '@' . addslashes($user->username) }} menjadi sipkpm123?');">
                                            @csrf
                                            <button type="submit" title="Reset Kata Sandi"
                                                    class="grid h-8 w-8 place-items-center rounded-lg bg-gold/40 text-[#271900] transition hover:bg-gold">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="7.5" cy="15.5" r="4.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>
                                                </svg>
                                            </button>
                                        </form>

                                        {{-- Edit Akun & Role --}}
                                        <a href="{{ route('admin.pengguna.edit', $user) }}"
                                           title="Edit Akun &amp; Hak Akses"
                                           class="grid h-8 w-8 place-items-center rounded-lg text-brand transition hover:bg-ice/60">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                            </svg>
                                        </a>

                                        {{-- Toggle Status Aktif / Nonaktif --}}
                                        <form method="POST" action="{{ route('admin.pengguna.toggle-status', $user) }}">
                                            @csrf
                                            <button type="submit"
                                                    title="{{ $user->status_aktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                                    class="grid h-8 w-8 place-items-center rounded-lg {{ $user->status_aktif ? 'text-red-600 hover:bg-red-50' : 'text-[#1B7A57] hover:bg-[#D9F5EA]' }} transition">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="9"/><path d="m4.9 4.9 14.2 14.2"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-sm text-muted">
                                    Belum ada akun pengguna yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pengguna instanceof \Illuminate\Pagination\LengthAwarePaginator && $pengguna->total() > 0)
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-6 py-4 text-xs text-muted">
                    <p>
                        Menampilkan {{ $pengguna->firstItem() }}–{{ $pengguna->lastItem() }} dari {{ number_format($pengguna->total()) }} akun pengguna
                    </p>
                    <div>
                        {{ $pengguna->links() }}
                    </div>
                </div>
            @endif
        </section>
    </div>
</div>

{{-- Modal Generate Akun Massal CSV --}}
<div id="modal-generate-massal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-navy/50 p-4">
    <div class="w-full max-w-md rounded-card border border-line bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-lg font-bold text-ink">Generate Akun Massal (CSV)</h2>
            <button type="button" onclick="document.getElementById('modal-generate-massal').classList.add('hidden')"
                    class="rounded-lg p-1 text-muted hover:bg-cream hover:text-ink">&times;</button>
        </div>
        <p class="mt-2 text-xs text-muted">
            Urutan kolom CSV: <code class="rounded bg-cream px-1 py-0.5 text-[11px] text-ink">username,email_institusi,password,peran,status_aktif</code>
        </p>

        <form method="POST" action="{{ route('admin.pengguna.import') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <input type="file" name="file_csv" accept=".csv,.txt" required
                   class="block w-full rounded-xl border border-line bg-cream/40 px-3 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-generate-massal').classList.add('hidden')"
                        class="h-9 rounded-xl border border-line px-4 text-xs font-semibold text-muted hover:text-ink">
                    Batal
                </button>
                <button type="submit" class="h-9 rounded-xl bg-brand px-4 text-xs font-semibold text-white hover:bg-brand-dark">
                    Unggah &amp; Generate
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
