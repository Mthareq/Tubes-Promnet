{{--
    Footer Publik SIPKPM
    Dipakai di halaman-halaman publik (Direktori Talenta, Statistik & Capaian Prodi, Tentang SIPKPM, Profil Publik).

    Cara pakai:
        <x-footer />
        atau
        @include('components.footer')
--}}
@php
    $urlBeranda = \Illuminate\Support\Facades\Route::has('publik.beranda') ? route('publik.beranda') : url('/direktori-talenta');
    $urlStatistik = \Illuminate\Support\Facades\Route::has('publik.statistik') ? route('publik.statistik') : url('/statistik-prodi');
    $urlTentang = \Illuminate\Support\Facades\Route::has('publik.tentang') ? route('publik.tentang') : url('/tentang-sipkpm');
    $urlProfil = \Illuminate\Support\Facades\Route::has('publik.profil-mahasiswa') ? route('publik.profil-mahasiswa') : url('/publik/profil-mahasiswa');
    $urlLogin = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
@endphp

<footer class="mt-14 border-t-2 border-gold bg-brand-dark font-display text-white">
    <div class="mx-auto max-w-7xl px-5 pb-8 pt-12 lg:px-8">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.15fr]">
            {{-- Kolom 1: Brand, Deskripsi & Alamat --}}
            <div>
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-gold">
                        <img src="{{ asset('storage/image/logo-sipkpm.webp') }}"
                        alt="Logo SIPKPM"
                        class="h-10 w-10 shrink-0 rounded-xl bg-white object-cover">
                    </div>
                    <div>
                        <p class="font-display text-lg font-bold leading-tight tracking-tight text-white">SIPKPM</p>
                        <p class="text-xs text-ice/80">Pendidikan Ilmu Komputer — UPI</p>
                    </div>
                </div>

                <p class="mt-4 max-w-sm text-xs leading-relaxed text-ice/85">
                    Platform portofolio akademik dan pemantauan rekam jejak prestasi mahasiswa terverifikasi. Menghubungkan potensi talenta digital dengan akademisi, industri, dan masyarakat luas.
                </p>

                <div class="mt-5 flex items-start gap-2.5 text-xs leading-relaxed text-ice/80">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>Gedung FPMIPA, Jl. Dr. Setiabudhi No. 229, Isola, Kec. Sukasari, Kota Bandung, Jawa Barat 40154</span>
                </div>
            </div>

            {{-- Kolom 2: Eksplorasi Publik --}}
            <div>
                <h3 class="font-display text-sm font-bold text-white">Eksplorasi Publik</h3>
                <div class="mt-2 h-0.5 w-14 rounded-full bg-white/40"></div>

                <ul class="mt-4 space-y-2.5 text-xs text-ice/85">
                    <li>
                        <a href="{{ $urlBeranda }}" class="no-underline transition hover:text-gold">Beranda Utama</a>
                    </li>
                    <li>
                        <a href="{{ $urlBeranda }}#direktori" class="no-underline transition hover:text-gold">Direktori Talenta Mahasiswa</a>
                    </li>
                    <li>
                        <a href="{{ $urlStatistik }}" class="no-underline transition hover:text-gold">Statistik &amp; Capaian Prodi</a>
                    </li>
                    <li>
                        <a href="{{ $urlTentang }}" class="no-underline transition hover:text-gold">Tentang Ekosistem SIPKPM</a>
                    </li>
                    
                </ul>
            </div>

            {{-- Kolom 3: Portal Pengguna --}}
            <div>
                <h3 class="font-display text-sm font-bold text-white">Portal Pengguna</h3>
                <div class="mt-2 h-0.5 w-14 rounded-full bg-white/40"></div>

                <ul class="mt-4 space-y-2.5 text-xs text-ice/85">
                    <li>
                        <a href="{{ $urlLogin }}" class="no-underline transition hover:text-gold">Masuk Mahasiswa (NIM)</a>
                    </li>
                    <li>
                        <a href="{{ $urlLogin }}" class="no-underline transition hover:text-gold">Masuk Dosen Validator (NIP)</a>
                    </li>
                    <li>
                        <a href="{{ $urlLogin }}" class="no-underline transition hover:text-gold">Masuk Administrator Prodi</a>
                    </li>
                    <li>
                        <a href="{{ $urlTentang }}" class="no-underline transition hover:text-gold">Panduan Unggah Portofolio</a>
                    </li>
                </ul>

                <a href="{{ $urlLogin }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-full bg-gold px-5 py-2.5 text-xs font-bold text-[#271900] no-underline shadow-sm transition hover:brightness-95">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Masuk ke Portal &rarr;
                </a>
            </div>

            {{-- Kolom 4: Kontak & Tautan --}}
            <div>
                <h3 class="font-display text-sm font-bold text-white">Kontak &amp; Tautan</h3>
                <div class="mt-2 h-0.5 w-14 rounded-full bg-white/40"></div>

                <ul class="mt-4 space-y-2.5 text-xs text-ice/85">
                    <li>
                        <a href="mailto:dikom@upi.edu" class="inline-flex items-center gap-2.5 no-underline transition hover:text-gold">
                            <svg class="h-4 w-4 shrink-0 text-sky" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>dikom@upi.edu</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://cs.upi.edu" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 no-underline transition hover:text-gold">
                            <svg class="h-4 w-4 shrink-0 text-sky" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                            <span>cs.upi.edu (Website Resmi Prodi)</span>
                        </a>
                    </li>
                    <li class="inline-flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-sky" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Kemakom — Himpunan Mahasiswa</span>
                    </li>
                </ul>

                <div class="mt-5 flex items-center gap-2.5">
                    <a href="https://cs.upi.edu" target="_blank" rel="noopener noreferrer" aria-label="Website Prodi"
                       class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/10 text-ice no-underline transition hover:bg-white/20 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Instagram Prodi"
                       class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/10 text-ice no-underline transition hover:bg-white/20 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="YouTube Prodi"
                       class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/10 text-ice no-underline transition hover:bg-white/20 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polygon points="10 8 16 12 10 16 10 8"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Karier & Alumni"
                       class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/10 text-ice no-underline transition hover:bg-white/20 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Baris Bawah: Copyright & Status --}}
        <div class="mt-10 flex flex-col gap-3 border-t border-white/15 pt-6 text-[11px] text-ice/75 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} SIPKPM — Program Studi Pendidikan Ilmu Komputer, Universitas Pendidikan Indonesia. Hak Cipta Dilindungi.</p>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $urlTentang }}" class="no-underline transition hover:text-white">Kebijakan Privasi Data Mahasiswa</a>
                <span class="inline-flex items-center gap-1.5 text-ice/90">
                    <span class="h-2 w-2 rounded-full bg-gold"></span>
                    Status Sistem: Online
                </span>
            </div>
        </div>
    </div>
</footer>
