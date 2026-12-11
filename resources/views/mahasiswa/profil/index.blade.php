@extends('layouts.mahasiswa')

@section('title', 'Profil & Keahlian Mahasiswa')

@section('content')
@php
    $initial = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $publikUrl = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa')
        ? route('publik.profil-mahasiswa', ['nim' => $nim])
        : url('publik/profil-mahasiswa?nim='.urlencode((string) $nim));
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Mahasiswa / Profil &amp; Keahlian</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Pengaturan Profil Publik &amp; Keahlian</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ $publikUrl }}" target="_blank"
               class="flex h-10 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-xs font-semibold text-brand no-underline transition hover:bg-ice/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                </svg>
                Pratinjau Halaman Publik
            </a>

            <button type="submit" form="form-profil-mahasiswa"
                    class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
                Simpan Perubahan
            </button>
        </div>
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
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            {{-- Left Column: Editable Profile & Skills Form --}}
            
            {{-- Section 1: Identitas & Informasi Profesional --}}
            <form id="form-profil-mahasiswa" method="POST" action="{{ route('mahasiswa.profil.update') }}" class="space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" id="keahlian-csv-input" name="keahlian_csv" value="{{ implode(', ', $skills) }}">
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Identitas &amp; Informasi Profesional</h2>

                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <div class="grid h-20 w-20 shrink-0 place-items-center rounded-full border-4 border-gold bg-ice font-display text-xl font-bold text-brand">
                            {{ $initial ?: 'MH' }}
                        </div>
                        <div class="text-xs text-muted">
                            <p class="font-semibold text-ink">{{ $nama }}</p>
                            <p class="mt-0.5">Identitas akademik disinkronkan dari Data Master Mahasiswa.</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">NIM: {{ $nim }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Nama Lengkap: {{ $nama }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Angkatan: {{ $angkatan }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Prodi: Pendidikan Ilmu Komputer</span>
                    </div>

                    <div class="mt-5">
                        <label for="bio_headline" class="block text-xs font-semibold text-ink">Headline Profesional / Bidang Minat</label>
                        <input id="bio_headline" type="text" name="bio_headline" value="{{ old('bio_headline', $headline) }}"
                               maxlength="255"
                               oninput="document.getElementById('preview-headline').textContent = this.value || 'Belum ada headline profesional.'"
                               placeholder="Contoh: UI/UX Designer & Full-Stack Web Developer | Enthusiast Pendidikan Teknologi"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </section>

                {{-- Section 2: Manajemen Keahlian (Skills) --}}
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Manajemen Keahlian (Skills)</h2>
                    <p class="mt-1 text-xs text-muted">Tambahkan keahlian teknis maupun non-teknis agar profil Anda mudah ditemukan di direktori publik.</p>

                    <div class="mt-4 flex gap-2">
                        <input id="skill-input" type="text"
                               placeholder="Ketik keahlian (misal: React.js, UI/UX Design, Python, Public Speaking)..."
                               onkeydown="if (event.key === 'Enter') { event.preventDefault(); tambahSkillDariInput(); }"
                               class="h-10 flex-1 rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        <button type="button" onclick="tambahSkillDariInput()"
                                class="flex h-10 items-center gap-1.5 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
                            <span>+ Tambah</span>
                        </button>
                    </div>

                    <div class="mt-4">
                        <p class="text-[11px] font-medium text-muted">Keahlian Aktif di Profil</p>
                        <div id="skills-container" class="mt-2 flex flex-wrap gap-2"></div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4">
                        <span class="text-[11px] text-muted">Rekomendasi populer:</span>
                        @foreach ($rekomendasiSkills as $rek)
                            <button type="button" onclick="tambahSkill('{{ addslashes($rek) }}')"
                                    class="rounded-full border border-line bg-cream/40 px-3 py-1 text-[11px] font-medium text-ink transition hover:border-brand hover:text-brand">
                                + {{ $rek }}
                            </button>
                        @endforeach
                    </div>
                </section>

                {{-- Section 3: Kontak & Tautan Portofolio Eksternal --}}
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Kontak &amp; Tautan Portofolio Eksternal</h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-ink">Email Institusi</label>
                            <input type="text" value="{{ $email }}" readonly
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line bg-cream/40 px-3 text-xs text-muted outline-none">
                        </div>
                        <div>
                            <label for="kontak" class="block text-xs font-semibold text-ink">Nomor WhatsApp / Telepon / Kontak Publik</label>
                            <input id="kontak" type="text" name="kontak" value="{{ old('kontak', $kontak) }}"
                                   maxlength="50"
                                   placeholder="Contoh: +62 812-3456-7890"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>
                    </div>
                </section>
            </form>

            {{-- Right Column: Sticky Live Preview & Public Sharing Card --}}
            <aside class="space-y-6 lg:sticky lg:top-6 mt-6">
                {{-- Pratinjau Kartu Direktori Publik --}}
                <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
                    <div class="relative h-24 bg-gradient-to-r from-brand to-sky p-4">
                        <span class="inline-flex rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-brand">
                            Tampilan di Pencarian Guest
                        </span>
                    </div>

                    <div class="relative z-10 -mt-10 px-5 pb-5 text-center">
                        <div class="mx-auto grid h-20 w-20 place-items-center rounded-full border-4 border-gold bg-white font-display text-xl font-bold text-brand shadow-card">
                            {{ $initial ?: 'MH' }}
                        </div>

                        <h3 class="mt-3 font-display text-base font-bold text-ink">{{ $nama }}</h3>
                        <p class="text-[11px] font-medium text-brand">{{ $angkatan }} • Pendidikan Ilmu Komputer</p>

                        <p id="preview-headline" class="mt-2.5 text-xs text-muted">
                            {{ $headline ?: 'Belum ada headline profesional.' }}
                        </p>

                        <div id="preview-skills" class="mt-3 flex flex-wrap justify-center gap-1.5"></div>

                        <div class="mt-4 flex items-center justify-center border-t border-line pt-4">
                            <span class="rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                {{ $terverifikasi }} Terverifikasi • {{ number_format($totalPoin) }} Poin
                            </span>
                        </div>
                    </div>
                </section>

                {{-- Tautan Unik & QR Code Portofolio --}}
                <section class="rounded-card border border-line bg-white p-5 shadow-card">
                    <h2 class="font-display text-sm font-bold text-ink">Tautan Unik Portofolio Publik</h2>
                    <div class="mt-3 flex items-center gap-2">
                        <input id="public-profile-url" type="text" value="{{ $publikUrl }}" readonly
                               class="h-9 min-w-0 flex-1 rounded-xl border border-line bg-cream/40 px-3 text-[11px] text-ink outline-none">
                        <button type="button" onclick="salinTautanProfil(this)"
                                class="h-9 shrink-0 rounded-xl bg-brand px-3 text-[11px] font-semibold text-white transition hover:bg-brand-dark">
                            Salin Link
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</div>

<script>
    let daftarSkills = @json(array_values($skills));

    function renderSkills() {
        const container = document.getElementById('skills-container');
        const preview = document.getElementById('preview-skills');
        const hidden = document.getElementById('keahlian-csv-input');

        hidden.value = daftarSkills.join(', ');
        container.innerHTML = '';
        preview.innerHTML = '';

        if (daftarSkills.length === 0) {
            container.innerHTML = '<span class="text-xs text-muted">Belum ada keahlian ditambahkan.</span>';
            preview.innerHTML = '<span class="text-[11px] text-muted">Belum ada keahlian</span>';
            return;
        }

        daftarSkills.forEach((skill, idx) => {
            const pill = document.createElement('span');
            pill.className = 'inline-flex items-center gap-1.5 rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand';
            pill.innerHTML = `<span>${escapeHtml(skill)}</span><button type="button" onclick="hapusSkill(${idx})" class="text-brand/70 hover:text-red-600" aria-label="Hapus ${escapeHtml(skill)}">&times;</button>`;
            container.appendChild(pill);

            if (idx < 4) {
                const prevPill = document.createElement('span');
                prevPill.className = 'rounded-full bg-ice/80 px-2.5 py-0.5 text-[10px] font-medium text-brand';
                prevPill.textContent = skill;
                preview.appendChild(prevPill);
            }
        });
    }

    function tambahSkill(nama) {
        const bersih = nama.trim();
        if (!bersih) return;
        if (!daftarSkills.some((s) => s.toLowerCase() === bersih.toLowerCase())) {
            daftarSkills.push(bersih);
            renderSkills();
        }
    }

    function tambahSkillDariInput() {
        const input = document.getElementById('skill-input');
        input.value.split(',').forEach((part) => tambahSkill(part));
        input.value = '';
    }

    function hapusSkill(idx) {
        daftarSkills.splice(idx, 1);
        renderSkills();
    }

    function salinTautanProfil(btn) {
        const url = document.getElementById('public-profile-url').value;
        navigator.clipboard?.writeText(url);
        const asli = btn.textContent;
        btn.textContent = 'Tersalin!';
        setTimeout(() => { btn.textContent = asli; }, 1500);
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    renderSkills();
</script>
@endsection
