@extends('layouts.admin')

@section('title', 'Tambah Dosen')

@section('content')
<div class="min-h-screen bg-cream">
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Master Data / Dosen / Tambah</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Tambah Data Dosen</h1>
        </div>
        <a href="{{ route('admin.dosen') }}"
           class="flex h-10 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink no-underline transition hover:border-brand">
            Kembali ke Daftar
        </a>
    </header>

    <div class="mx-auto max-w-3xl px-6 py-6 lg:px-10">
        <div class="rounded-card border border-line bg-white p-6 shadow-card">
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.dosen.store') }}" class="space-y-5">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nip" class="block text-xs font-semibold text-ink">NIP <span class="text-red-500">*</span></label>
                        <input id="nip" type="text" name="nip" value="{{ old('nip') }}" required
                               placeholder="Contoh: 198204152008011012"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                    <div>
                        <label for="jabatan" class="block text-xs font-semibold text-ink">Jabatan Akademik</label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan') }}"
                               placeholder="Contoh: Lektor Kepala / Lektor / Guru Besar"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <div>
                    <label for="nama_lengkap" class="block text-xs font-semibold text-ink">Nama Lengkap &amp; Gelar <span class="text-red-500">*</span></label>
                    <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                           placeholder="Contoh: Dr. Harsa Wara Prabawa, S.Si., M.Pd."
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="username" class="block text-xs font-semibold text-ink">Username <span class="text-red-500">*</span></label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required
                               placeholder="Username login"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                    <div>
                        <label for="email_institusi" class="block text-xs font-semibold text-ink">Email Institusi <span class="text-red-500">*</span></label>
                        <input id="email_institusi" type="email" name="email_institusi" value="{{ old('email_institusi') }}" required
                               placeholder="nama@upi.edu"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-ink">Kata Sandi <span class="text-red-500">*</span></label>
                        <input id="password" type="text" name="password" value="{{ old('password') }}" required
                               placeholder="Minimal 4 karakter"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                    <div>
                        <label for="no_telepon" class="block text-xs font-semibold text-ink">No. Telepon / WhatsApp</label>
                        <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                               placeholder="Contoh: +62 812-3456-7890"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-medium text-ink">
                    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', true))
                           class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                    Akun dosen aktif
                </label>

                <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                    <a href="{{ route('admin.dosen') }}"
                       class="flex h-10 items-center rounded-xl border border-line px-4 text-xs font-semibold text-muted no-underline hover:text-ink">
                        Batal
                    </a>
                    <button type="submit"
                            class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                        Simpan Dosen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
