@extends('layouts.admin')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="min-h-screen bg-cream">
    <header class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 lg:px-10">
        <div>
            <p class="text-[11px] font-medium text-muted">SIPKPM / Master Data / Mahasiswa / Tambah</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Tambah Data Mahasiswa</h1>
        </div>
        <a href="{{ route('admin.mahasiswa') }}"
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

            <form method="POST" action="{{ route('admin.mahasiswa.store') }}" class="space-y-5">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nim" class="block text-xs font-semibold text-ink">NIM <span class="text-red-500">*</span></label>
                        <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required
                               placeholder="Contoh: 2506663"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                    <div>
                        <label for="angkatan" class="block text-xs font-semibold text-ink">Angkatan <span class="text-red-500">*</span></label>
                        <input id="angkatan" type="number" name="angkatan" value="{{ old('angkatan', date('Y')) }}" min="2000" max="2100" required
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <div>
                    <label for="nama" class="block text-xs font-semibold text-ink">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                           placeholder="Nama lengkap mahasiswa"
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
                        <label for="kontak" class="block text-xs font-semibold text-ink">Kontak (No. HP / Email Alternatif)</label>
                        <input id="kontak" type="text" name="kontak" value="{{ old('kontak') }}"
                               placeholder="0812xxxx atau email"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </div>

                <div>
                    <label for="bio_headline" class="block text-xs font-semibold text-ink">Headline Portofolio</label>
                    <input id="bio_headline" type="text" name="bio_headline" value="{{ old('bio_headline') }}"
                           placeholder="Contoh: UI/UX & Web Developer"
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <div>
                    <label for="keahlian" class="block text-xs font-semibold text-ink">Daftar Keahlian (pisahkan dengan koma)</label>
                    <input id="keahlian" type="text" name="keahlian" value="{{ old('keahlian') }}"
                           placeholder="Contoh: React, UI/UX, Laravel, Python"
                           class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-medium text-ink">
                    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', true))
                           class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                    Akun mahasiswa aktif
                </label>

                <div class="flex justify-end gap-2.5 border-t border-line pt-4">
                    <a href="{{ route('admin.mahasiswa') }}"
                       class="flex h-10 items-center rounded-xl border border-line px-4 text-xs font-semibold text-muted no-underline hover:text-ink">
                        Batal
                    </a>
                    <button type="submit"
                            class="h-10 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                        Simpan Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
