@extends('layouts.dosen')

@section('title', 'Profil Dosen Validator')

@section('content')
@php
    $initial = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Dosen / Profil Dosen</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Pengaturan Profil Dosen Validator</h1>
        </div>

        <button type="submit" form="form-profil-dosen"
                class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5 12 4 4L19 6"/>
            </svg>
            Simpan Perubahan
        </button>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Perubahan profil tidak dapat disimpan saat ini.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            {{-- Left Column: Editable Dosen Profile Form --}}
            <form id="form-profil-dosen" method="POST" action="{{ route('dosen.profil.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Section 1: Identitas & Informasi Akademik --}}
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Identitas &amp; Informasi Akademik</h2>

                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <div class="grid h-20 w-20 shrink-0 place-items-center rounded-full border-4 border-gold bg-ice font-display text-xl font-bold text-brand">
                            {{ $initial ?: 'DS' }}
                        </div>
                        <div class="text-xs text-muted">
                            <p class="font-semibold text-ink">{{ $nama }}</p>
                            <p class="mt-0.5">Identitas dosen validator Program Studi Pendidikan Ilmu Komputer.</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Username: {{ '@' . $username }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">NIP: {{ $nip }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Prodi: Pendidikan Ilmu Komputer</span>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama_lengkap" class="block text-xs font-semibold text-ink">Nama Lengkap &amp; Gelar <span class="text-red-500">*</span></label>
                            <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $nama) }}" required
                                   oninput="document.getElementById('preview-nama-dosen').textContent = this.value || 'Dosen Validator'"
                                   placeholder="Contoh: Dr. Harsa Wara Prabawa, S.Si., M.Pd."
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>

                        <div>
                            <label for="nip" class="block text-xs font-semibold text-ink">NIP <span class="text-red-500">*</span></label>
                            <input id="nip" type="text" name="nip" value="{{ old('nip', $nip === '-' ? '' : $nip) }}" required
                                   oninput="document.getElementById('preview-nip-dosen').textContent = 'NIP. ' + (this.value || '-')"
                                   placeholder="Contoh: 198204152008011012"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="jabatan" class="block text-xs font-semibold text-ink">Jabatan Akademik / Fungsional</label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $jabatan) }}"
                               oninput="document.getElementById('preview-jabatan-dosen').textContent = this.value || 'Dosen Validator'"
                               placeholder="Contoh: Lektor Kepala • Pendidikan Ilmu Komputer"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </section>

                {{-- Section 2: Kontak & Email Institusi --}}
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Kontak &amp; Notifikasi Validasi</h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email_institusi" class="block text-xs font-semibold text-ink">Email Institusi <span class="text-red-500">*</span></label>
                            <input id="email_institusi" type="email" name="email_institusi" value="{{ old('email_institusi', $email === '-' ? '' : $email) }}" required
                                   placeholder="nama@upi.edu"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>

                        <div>
                            <label for="no_telepon" class="block text-xs font-semibold text-ink">Nomor WhatsApp / Telepon</label>
                            <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon', $no_telepon) }}"
                                   placeholder="Contoh: +62 812-3456-7890"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>
                    </div>
                </section>
            </form>

            {{-- Right Column: Sticky Live Preview Card --}}
            <aside class="space-y-6 lg:sticky lg:top-6 mt-6">
                <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
                    <div class="relative h-24 bg-gradient-to-r from-brand to-sky p-4">
                        <span class="inline-flex rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-brand">
                            Kartu Dosen Validator
                        </span>
                    </div>

                    <div class="relative z-10 -mt-10 px-5 pb-5 text-center">
                        <div class="mx-auto grid h-20 w-20 place-items-center rounded-full border-4 border-gold bg-white font-display text-xl font-bold text-brand shadow-card">
                            {{ $initial ?: 'DS' }}
                        </div>

                        <h3 id="preview-nama-dosen" class="mt-3 font-display text-base font-bold text-ink">{{ $nama }}</h3>
                        <p id="preview-nip-dosen" class="mt-0.5 text-[11px] font-medium text-brand">NIP. {{ $nip }}</p>

                        <p id="preview-jabatan-dosen" class="mt-2.5 text-xs text-muted">
                            {{ $jabatan ?: 'Dosen Validator • Pendidikan Ilmu Komputer' }}
                        </p>

                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 border-t border-line pt-4">
                            <span class="rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                {{ $tervalidasi }} Tervalidasi
                            </span>
                            <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                                {{ $menunggu }} Menunggu
                            </span>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</div>
@endsection
