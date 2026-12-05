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
            },
        },
    };
</script>

@stack('styles')
