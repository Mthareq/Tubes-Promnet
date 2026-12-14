<!DOCTYPE html>
<html lang="id">
<head>
    @include('components.header')
    <title>CV ATS — {{ $nama }} | SIPKPM</title>
    <style>
        @page {
            size: A4;
            margin: 14mm 16mm;
        }
        @media print {
            body {
                background: #ffffff !important;
            }
            .cv-sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-neutral-100 font-sans text-neutral-900 antialiased">
    {{-- Toolbar (disembunyikan saat cetak PDF) --}}
    <div class="print:hidden sticky top-0 z-30 border-b border-line bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-3 px-5 py-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-line bg-white px-3.5 text-xs font-semibold text-ink no-underline transition hover:border-brand">
                    &larr; Kembali ke Dashboard
                </a>
                @if ($aiUsed)
                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                        <span class="h-2 w-2 rounded-full bg-gold"></span>
                        CV ATS
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-cream px-3 py-1 text-[11px] font-medium text-muted" title="{{ $aiNote }}">
                        Mode Template ATS
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('mahasiswa.ekspor-cv', ['refresh' => 1]) }}"
                   class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-sky bg-white px-3.5 text-xs font-semibold text-brand no-underline transition hover:bg-ice/60">
                    Susun Ulang 
                </a>
                <button type="button" onclick="window.print()"
                        class="inline-flex h-9 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-dark">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
                    </svg>
                    Simpan / Cetak PDF
                </button>
            </div>
        </div>
    </div>

    {{-- Lembar CV ATS A4 (1 Kolom, Hitam Putih, Tanpa Foto/Dekorasi) --}}
    <main class="mx-auto max-w-[820px] px-4 py-8 print:p-0">
        <article class="cv-sheet border border-neutral-300 bg-white px-10 py-10 shadow-sm">
            {{-- Header Identitas --}}
            <header class="border-b-2 border-neutral-900 pb-4 {{ $fotoProfilUrl ? 'flex items-center gap-5 text-left' : 'text-center' }}">
                @if ($fotoProfilUrl)
                    <img src="{{ $fotoProfilUrl }}"
                         alt="Foto {{ $nama }}"
                         class="max-h-28 w-auto max-w-[130px] shrink-0 border border-neutral-300 object-contain">
                @endif

                <div class="min-w-0 flex-1">
                    <h1 class="text-2xl font-bold uppercase tracking-wide text-neutral-950">{{ $nama }}</h1>
                    <p class="mt-1 text-xs font-medium text-neutral-700">{{ $headline }}</p>
                    <p class="mt-1.5 text-[11px] text-neutral-700">
                        {{ $email }}
                        @if ($kontak && $kontak !== '-')
                            &nbsp;|&nbsp; {{ $kontak }}
                        @endif
                        &nbsp;|&nbsp; NIM: {{ $nim }}
                        &nbsp;|&nbsp; Bandung, Indonesia
                    </p>
                </div>
            </header>

            <div class="mt-5 space-y-5 text-[12px] leading-relaxed text-neutral-900">
                {{-- Ringkasan Profesional --}}
                <section>
                    <h2 class="border-b border-neutral-800 pb-0.5 text-xs font-bold uppercase tracking-wider text-neutral-950">
                        Ringkasan Profesional
                    </h2>
                    <p class="mt-2 text-justify">{{ $summary }}</p>
                    @if (! empty($highlights))
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($highlights as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Pendidikan --}}
                <section>
                    <h2 class="border-b border-neutral-800 pb-0.5 text-xs font-bold uppercase tracking-wider text-neutral-950">
                        Pendidikan
                    </h2>
                    <div class="mt-2 flex items-baseline justify-between gap-4">
                        <div>
                            <p class="font-bold text-neutral-950">Universitas Pendidikan Indonesia (UPI)</p>
                            <p class="text-[11px] text-neutral-800">
                                S1 Program Studi Pendidikan Ilmu Komputer &mdash; NIM {{ $nim }}
                                @if ($totalPoin > 0)
                                    | Poin Keaktifan Terverifikasi: {{ number_format($totalPoin) }} Poin
                                @endif
                            </p>
                        </div>
                        <span class="shrink-0 text-[11px] font-medium text-neutral-700">Angkatan {{ $angkatan }} &ndash; Sekarang</span>
                    </div>
                </section>

                {{-- Pengalaman Proyek --}}
                <section>
                    <h2 class="border-b border-neutral-800 pb-0.5 text-xs font-bold uppercase tracking-wider text-neutral-950">
                        Pengalaman Proyek
                    </h2>
                    <div class="mt-2 space-y-3">
                        @forelse ($proyek as $p)
                            <div>
                                <div class="flex items-baseline justify-between gap-4">
                                    <p class="font-bold text-neutral-950">
                                        {{ $p->judul_proyek }} <span class="font-normal text-neutral-700">&mdash; {{ $p->peran }} ({{ ucfirst($p->jenis) }})</span>
                                    </p>
                                    <span class="shrink-0 text-[11px] font-medium text-neutral-700">{{ $p->durasi }}</span>
                                </div>
                                @if ($p->deskripsi)
                                    <ul class="mt-1 list-disc pl-5 text-[11px] text-neutral-800">
                                        <li>{{ $p->deskripsi }}</li>
                                    </ul>
                                @endif
                            </div>
                        @empty
                            <p class="text-[11px] text-neutral-600">Belum ada data pengalaman proyek.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Pengalaman Organisasi & Kepanitiaan --}}
                <section>
                    <h2 class="border-b border-neutral-800 pb-0.5 text-xs font-bold uppercase tracking-wider text-neutral-950">
                        Pengalaman Organisasi &amp; Kepanitiaan
                    </h2>
                    <div class="mt-2 space-y-3">
                        @forelse ($organisasi as $o)
                            <div>
                                <div class="flex items-baseline justify-between gap-4">
                                    <p class="font-bold text-neutral-950">
                                        {{ $o->jabatan }} <span class="font-normal text-neutral-700">&mdash; {{ $o->nama_organisasi }}</span>
                                    </p>
                                    <span class="shrink-0 text-[11px] font-medium text-neutral-700">{{ $o->periode }}</span>
                                </div>
                                @if ($o->rincian_kontribusi)
                                    <ul class="mt-1 list-disc pl-5 text-[11px] text-neutral-800">
                                        <li>{{ $o->rincian_kontribusi }}</li>
                                    </ul>
                                @endif
                            </div>
                        @empty
                            <p class="text-[11px] text-neutral-600">Belum ada data organisasi &amp; kepanitiaan.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Prestasi & Kompetisi --}}
                <section>
                    <h2 class="border-b border-neutral-800 pb-0.5 text-xs font-bold uppercase tracking-wider text-neutral-950">
                        Prestasi &amp; Kompetisi
                    </h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5 text-[11px]">
                        @forelse ($lomba as $l)
                            <li>
                                <div class="flex items-baseline justify-between gap-4">
                                    <span>
                                        <strong class="text-neutral-950">{{ $l->peringkat_juara ? $l->peringkat_juara . ' — ' : '' }}{{ $l->nama_kompetisi }}</strong>,
                                        {{ $l->penyelenggara }} (Tingkat {{ ucfirst($l->tingkat) }})
                                    </span>
                                    <span class="shrink-0 font-medium text-neutral-700">{{ $l->tahun }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="list-none -ml-5 text-neutral-600">Belum ada data prestasi &amp; lomba.</li>
                        @endforelse
                    </ul>
                </section>

                {{-- Keahlian --}}
                <section>
                    <h2 class="border-b border-neutral-800 pb-0.5 text-xs font-bold uppercase tracking-wider text-neutral-950">
                        Keahlian (Skills)
                    </h2>
                    @php
                        $skillsPlain = collect($keahlian)
                            ->map(fn ($s) => is_array($s) ? ($s['nama'] ?? '') : (string) $s)
                            ->filter()
                            ->implode(', ');
                    @endphp
                    <p class="mt-2 text-[11px] text-neutral-800">
                        {{ $skillsPlain !== '' ? $skillsPlain : 'Belum ada data keahlian.' }}
                    </p>
                </section>
            </div>
        </article>
    </main>
</body>
</html>
