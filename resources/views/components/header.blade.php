{{--
    Head bersama SIPKPM — dipakai di semua halaman.

    Cara pakai, di dalam tag <head>:
        @include('components.header')

    Berisi: meta, font, Tailwind CSS via CDN, dan design token dari DESIGN.md.
    Style khusus per halaman bisa ditaruh di @push('styles') / @stack('styles').
--}}

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#22668D">
<meta name="description" content="SIPKPM — Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa">
<link rel="icon" type="image/webp" href="{{ asset('storage/image/logo-sipkpm.webp') }}">
<link rel="apple-touch-icon" href="{{ asset('storage/image/logo-sipkpm.webp') }}">

{{-- Tipografi: Inter (body), Poppins (display), Plus Jakarta Sans (brand) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    // Palet utama DESIGN.md
                    brand: {
                        DEFAULT: '#22668D', // Deep Ocean Blue
                        dark: '#1A5273',
                        deep: '#00344D',
                    },
                    navy: '#00344D',
                    aqua: '#8ECDDD',        // Sky Aqua
                    sky: '#8ECDDD',
                    cream: '#FFFADD',       // Warm Cream
                    gold: '#FFCC70',        // Golden Sun
                    surface: '#FFFFFF',     // Pure White
                    ink: '#163A50',         // Dark Navy Slate
                    muted: '#5C7685',       // Muted Steel
                    slate: '#5C7685',
                    line: '#D8E6ED',
                    ice: '#D7F6FF',
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    display: ['Poppins', 'sans-serif'],
                    jakarta: ['Plus Jakarta Sans', 'sans-serif'],
                },
                borderRadius: {
                    card: '16px',
                },
                boxShadow: {
                    card: '0 10px 30px rgba(34, 102, 141, 0.08)',
                    soft: '0 8px 10px -6px rgba(0, 0, 0, 0.10), 0 20px 25px -5px rgba(0, 0, 0, 0.10)',
                },
                keyframes: {
                    'swipe-up': {
                        '0%':   { opacity: '0', transform: 'translateY(32px)' },
                        '100%': { opacity: '1', transform: 'translateY(0)' },
                    },
                    'slide-in-left': {
                        '0%':   { opacity: '0', transform: 'translateX(-48px)' },
                        '100%': { opacity: '1', transform: 'translateX(0)' },
                    },
                    'slide-in-right': {
                        '0%':   { opacity: '0', transform: 'translateX(48px)' },
                        '100%': { opacity: '1', transform: 'translateX(0)' },
                    },
                },
                animation: {
                    'swipe-up': 'swipe-up 600ms cubic-bezier(.22, 1, .36, 1) both',
                    'slide-in-left': 'slide-in-left 700ms cubic-bezier(.22, 1, .36, 1) both',
                    'slide-in-right': 'slide-in-right 700ms cubic-bezier(.22, 1, .36, 1) both',
                },
            },
        },
        plugins: [
            function ({ addVariant }) {
                addVariant('js', 'html.js &');
            },
        ],
    };
</script>
<style>
    .nav-link {
    position: relative;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px;              
        left: 0;
        right: 0;
        height: 2px;
        background-color: #22668D;
        transform: scaleX(0);
        transform-origin: center;
        transition: transform .28s ease-out;
    }
    .nav-link:hover::after,
    .nav-link.is-active::after {
        transform: scaleX(1);
    }
    @media (prefers-reduced-motion: reduce) {
        .nav-link::after { transition: none; }
    }
</style>

@stack('styles')
