<!DOCTYPE html>
<html lang="id">
<head>
    @include('components.header')

    <title>Masuk ke Akun SIPKPM</title>
    <style>
        .login-card-shadow {
            box-shadow: 0 8px 10px -6px rgba(0, 0, 0, 0.10), 0 20px 25px -5px rgba(0, 0, 0, 0.10);
        }
        .glass-card {
            background: rgba(0, 52, 77, 0.55);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(142, 205, 221, 0.35);
        }
        .accent-card {
            background: #00344D;
            border: 1px solid rgba(142, 205, 221, 0.20);
        }
        @keyframes loginFloatSlow {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-10px) translateX(6px); }
        }
        @keyframes loginDashFlow {
            0% { stroke-dashoffset: 0; }
            100% { stroke-dashoffset: -120; }
        }
        @keyframes loginPulseNode {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.3); }
        }
        .login-vector-float {
            animation: loginFloatSlow 9s ease-in-out infinite;
        }
        .login-vector-dash {
            stroke-dasharray: 12 10;
            animation: loginDashFlow 14s linear infinite;
        }
        .login-node-pulse {
            transform-box: fill-box;
            transform-origin: center;
            animation: loginPulseNode 4s ease-in-out infinite;
        }
        .login-node-pulse-delay {
            transform-box: fill-box;
            transform-origin: center;
            animation: loginPulseNode 4s ease-in-out 1.8s infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .login-vector-float,
            .login-vector-dash,
            .login-node-pulse,
            .login-node-pulse-delay {
                animation: none;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[55%_45%]">
        {{-- Panel kiri: branding & showcase --}}
        <aside class="relative hidden overflow-hidden bg-brand px-10 py-7 text-white lg:flex lg:h-screen lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute inset-0 opacity-[0.22]" aria-hidden="true">
                <svg class="login-vector-float h-full w-full" viewBox="0 0 704 1025" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path class="login-vector-dash" d="M-40 136 L280 250 L520 120 L760 240" stroke="#8ECDDD" stroke-width="2"/>
                    <path class="login-vector-dash" d="M-40 352 L220 470 L500 330 L760 460" stroke="#8ECDDD" stroke-width="2"/>
                    <path class="login-vector-dash" d="M-40 670 L260 800 L540 660 L760 780" stroke="#8ECDDD" stroke-width="2"/>
                    <path d="M80 -20 L80 1040 M300 -20 L300 1040 M520 -20 L520 1040" stroke="#8ECDDD" stroke-width="1.5" stroke-opacity="0.5"/>
                    <circle class="login-node-pulse" cx="80" cy="250" r="7" fill="#8ECDDD"/>
                    <circle class="login-node-pulse-delay" cx="300" cy="470" r="8" fill="#FFCC70"/>
                    <circle class="login-node-pulse" cx="520" cy="330" r="6" fill="#8ECDDD"/>
                    <circle class="login-node-pulse-delay" cx="220" cy="800" r="8" fill="#FFCC70"/>
                    <circle class="login-node-pulse" cx="540" cy="660" r="7" fill="#8ECDDD"/>
                </svg>
            </div>

            <header class="relative z-10 flex items-center gap-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-sky/30 bg-white/10 backdrop-blur">
                    <svg class="h-6 w-6 text-sky" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 3 7.5l9 4.5 9-4.5L12 3Z"/>
                        <path d="M3 12l9 4.5 9-4.5"/>
                        <path d="M3 16.5 12 21l9-4.5"/>
                        <circle cx="12" cy="7.5" r="1.3" fill="currentColor" stroke="none"/>
                    </svg>
                </div>
                <div>
                    <p class="font-jakarta text-xl font-semibold leading-7 tracking-tight">SIPKPM</p>
                    <p class="text-[11px] font-medium leading-4 tracking-wide text-ice">Pendidikan Ilmu Komputer</p>
                </div>
            </header>

            <div class="relative z-10 my-auto w-full max-w-[576px] space-y-5 py-4">
                <div class="space-y-3">
                    <h1 class="font-display text-[34px] font-bold leading-[38px] tracking-tight text-white xl:text-[38px] xl:leading-[42px]">
                        Etalase Portofolio &amp; Rekam<br>Jejak Akademik Terverifikasi.
                    </h1>
                    <p class="max-w-[576px] font-display text-base leading-6 text-ice">
                        Platform pemantauan keaktifan organisasi, proyek, dan prestasi mahasiswa Program Studi Pendidikan Ilmu Komputer.
                    </p>
                </div>

                <div class="glass-card rounded-2xl p-3">
                    @include('components.login-hero-showcase')
                </div>
            </div>

            <footer class="relative z-10 text-xs leading-[18px] text-ice">
                Program Studi Pendidikan Ilmu Komputer Universitas Pendidikan Indonesia
            </footer>
        </aside>

        {{-- Panel kanan: kartu login --}}
        <main class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8">
            <section class="login-card-shadow w-full max-w-[448px] rounded-2xl border border-line/70 bg-white p-8">
                <h2 class="mb-8 text-2xl font-bold leading-8 tracking-[-0.25px] text-brand">Masuk ke Akun SIPKPM</h2>

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label for="email_institusi" class="mb-1 block text-xs font-semibold leading-4 tracking-[0.2px] text-ink">Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-brand">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="2.5" y="4" width="15" height="12" rx="2"/>
                                        <path d="m3 5 7 5 7-5"/>
                                    </svg>
                                </span>
                                <input
                                    type="email"
                                    id="email_institusi"
                                    name="email_institusi"
                                    value="{{ old('email_institusi') }}"
                                    autocomplete="username"
                                    placeholder="Masukan email Anda"
                                    class="h-[38px] w-full rounded-xl border border-sky bg-white pl-10 pr-3 text-sm leading-[17px] text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-sky/50 @error('email_institusi') border-red-400 @enderror"
                                    required
                                >
                            </div>
                            @error('email_institusi')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1 block text-xs font-semibold leading-4 tracking-[0.2px] text-ink">Kata Sandi (Password)</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-brand">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="4" y="8.5" width="12" height="8" rx="2"/>
                                        <path d="M7 8.5V6a3 3 0 0 1 6 0v2.5"/>
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="h-[38px] w-full rounded-xl border border-sky bg-white pl-10 pr-11 text-sm leading-[17px] text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-sky/50 @error('password') border-red-400 @enderror"
                                    required
                                >
                                <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi" class="absolute right-2 top-1/2 flex h-6 w-6 -translate-y-1/2 items-center justify-center rounded-lg text-muted hover:bg-sky/20 hover:text-brand focus:outline-none focus:ring-2 focus:ring-sky">
                                    <svg id="eye" class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/>
                                        <circle cx="10" cy="10" r="2.5"/>
                                    </svg>
                                    <svg id="eye-off" class="hidden h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 3l14 14"/>
                                        <path d="M10.6 5.1A8.8 8.8 0 0 1 12 5c5 0 8 5 8 5a13 13 0 0 1-2.5 3.1M6.3 6.4A13 13 0 0 0 2 10s3 5 8 5a8.4 8.4 0 0 0 3-.6"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-1">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 rounded-md border-sky text-brand focus:ring-sky">
                                <span class="text-sm leading-5 text-muted">Ingat saya</span>
                            </label>
                            <a href="#" class="rounded-md text-xs font-semibold leading-4 tracking-[0.2px] text-brand hover:underline focus:outline-none focus:ring-2 focus:ring-sky">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="h-[52px] w-full rounded-xl bg-brand px-6 text-sm font-semibold leading-5 text-white shadow-sm transition hover:bg-navy focus:outline-none focus:ring-2 focus:ring-sky focus:ring-offset-2">
                            Masuk ke Dashboard
                        </button>
                    </div>
                </form>

                <div class="my-6 flex items-center gap-4">
                    <span class="h-px flex-1 bg-line"></span>
                    <span class="px-4 py-1 text-xs leading-[18px] text-muted">atau</span>
                    <span class="h-px flex-1 bg-line"></span>
                </div>

                <a href="{{ route('publik.beranda') }}" class="flex h-[54px] w-full items-center justify-center gap-2 rounded-xl border border-sky bg-ice/60 px-4 text-sm font-semibold leading-5 text-navy transition hover:bg-ice focus:outline-none focus:ring-2 focus:ring-sky">
                    <svg class="h-4 w-4 text-brand" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 3.5 3 7l7 3.5L17 7l-7-3.5Z"/>
                        <path d="M3 11l7 3.5L17 11"/>
                        <path d="M3 14.5 10 18l7-3.5"/>
                    </svg>
                    Jelajahi Direktori Portofolio (Akses Guest)
                </a>
                <p class="mt-3 text-center text-xs leading-[18px] text-muted">
                    Masyarakat umum &amp; mitra dapat melihat rekam jejak mahasiswa<br>tanpa login.
                </p>
            </section>
        </main>
    </div>

    <script>
        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const eye = document.getElementById('eye');
        const eyeOff = document.getElementById('eye-off');

        toggle.addEventListener('click', function () {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            eye.classList.toggle('hidden', show);
            eyeOff.classList.toggle('hidden', !show);
            toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>
