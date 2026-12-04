# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Mahasiswa** — mahasiswa aktif Program Studi Pendidikan Ilmu Komputer yang membangun etalase profil profesionalnya sendiri: menginput proyek, organisasi, lomba, prestasi, bukti, dan memilih dosen terkait untuk validasi.
- **Dosen** — validator yang meninjau pengajuan yang menandai namanya, memeriksa bukti, lalu menyetujui atau meminta revisi; tidak perlu membuat master data proyek dari awal.
- **Admin** — staf program studi/pengelola akademik yang mengelola akun dan master data, memvalidasi dokumen administratif, menetapkan poin keaktifan, dan mengunduh laporan prodi.
- **Guest** — masyarakat umum, perekrut, calon mahasiswa, dan mitra tanpa login yang menjelajahi direktori, mencari talenta, dan melihat profil publik beserta lencana terverifikasi.

## Product Purpose

Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa Berbasis Web — platform portofolio akademik dan kemahasiswaan bergaya LinkedIn. Tujuannya menyatukan bukti keikutsertaan kegiatan dan sertifikat yang selama ini terfragmentasi di penyimpanan pribadi menjadi rekam jejak publik yang kredibel dan mudah dicari. Keberhasilan diukur dari: setiap mahasiswa memiliki profil publik berisi ringkasan, keahlian, dan linimasa pengalaman; dosen dapat memverifikasi klaim dengan cepat; publik dapat mengakses profil tervalidasi tanpa login; serta terpenuhinya minimal 20 fungsi pengelolaan data, autentikasi 4 peran, dan integrasi API eksternal.

## Positioning

Portofolio mahasiswa dimiliki dan diisi sendiri oleh mahasiswa, tetapi kredibilitasnya diberikan oleh pihak lain: dosen membubuhkan stempel verifikasi pada klaim yang melibatkan dirinya, adminsah atas dokumenadministratif, dan hanya aktivitas berstatus `Terverifikasi` yang tampil dengan lencana verified di profil publik. Kombinasi "konten oleh pemilik + kepercayaan oleh validator + akses publik tanpa login" menjadi pembeda yang tidak bisa ditawarkan oleh penyimpanan berkas pribadi maupun daftar prestasi statis prodi.

## Operating Context

- Alur inti: mahasiswa mengunggah aktivitas beserta bukti dan menandai dosen → status `Menunggu Validasi` → dosen menyetujui atau meminta revisi → admin mengesahkan dokumen dan menetapkan poin → status `Terverifikasi` tampil di profil publik dengan lencana verified.
- Autentikasi institusi dengan peran Admin, Dosen, Mahasiswa; rute publik terpisah dari rute dasbor internal (RBAC).
- Lingkungan: Program Studi Pendidikan Ilmu Komputer; penggunaan nyata mencakup pendaftaran beasiswa/karier, rekrutmen, dan pelaporan keaktifan prodi.
- Istilah yang dipakai: profil publik, linimasa, keahlian (*skills*), verified badge, poin keaktifan, pengajuan validasi, catatan revisi.

## Capabilities and Constraints

- Tujuh entitas utama dengan 28 fungsi pengelolaan data (Create, Read, Update, Delete): pengguna & hak akses; profil & keahlian mahasiswa; data dosen; pengalaman proyek; aktivitas organisasi & kepanitiaan; lomba & prestasi; dokumen bukti & log validasi.
- Fitur pendukung: login multi-peran, direktori dan pencarian talenta publik berdasarkan nama/angkatan/keahlian/jenis prestasi, lencana terverifikasi, ekspor CV/portofolio PDF untuk mahasiswa dan rekap/laporan prodi PDF untuk admin.
- Integrasi eksternal yang direncanakan: notifikasi Email/WhatsApp Gateway saat dosen ditandai dan saat pengajuan divalidasi; QR code atau tautan profil unik yang dapat dibagikan.
- Keamanan: enkripsi kata sandi (Bcrypt/Argon2), RBAC, validasi format dan ukuran berkas unggahan (PDF/JPG/PNG).
- Antarmuka harus responsif untuk desktop dan seluler; tabel data dibungkus `overflow-x-auto` pada layar kecil.
- **Keputusan terbuka:** integrasi notifikasi dan QR belum diputuskan mana yang akan diimplementasikan (PRD menyebut keduanya sebagai opsi nilai tambah).

## Brand Commitments

- Nama produk: Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa Berbasis Web (Platform Portofolio & Rekam Jejak Akademik Ala LinkedIn).
- Konsep referensi yang disebut secara eksplisit: jejaring portofolio akademik dan profesional ala LinkedIn.
- Lokasi/identitas institusional: Program Studi Pendidikan Ilmu Komputer; penulis dokumen: Mohamad Thareq Hanne, NIM 2506663, kelas 3C.

## Evidence on Hand

- `PRD.md` v1.1 (1 Desember 2026) — ringkasan produk, latar belakang, 4 peran, 28 fungsi CRUD, alur validasi, KPI, dan milestone pengembangan.
- `DESIGN.md` — panduan gaya antarmuka, palet warna, tipografi Inter, grid, dan spesifikasi komponen untuk Tailwind CSS.
- Aplikasi Laravel yang sudah berjalan: model `Pengguna`, `Mahasiswa`, `Dosen`, `Proyek`, `Organisasi`, `Lomba`, `Validasi`; view untuk login, dashboard per peran, master data, modul proyek/organisasi/lomba, verifikasi dosen, dan halaman publik (`publik/beranda`, `publik/etalase`, `publik/profil-mahasiswa`); rute di `routes/web.php` dan `routes/api.php`.
- Tidak ada testimoni, klien, data nyata, atau sertifikat contoh yang disediakan; konten semacam itu tidak boleh dibuat-buat.

## Product Principles

- **Konten dimiliki mahasiswa, kepercayaan diberikan validator.** Mahasiswa mengisi sendiri; tanda tangan kepercayaan datang dari dosen/admin, bukan dari klaim diri.
- **Verified-first:** status validasi menentukan apa yang boleh tampil publik, sehingga publik hanya melihat rekam jejak yang bisa dipertanggungjawabkan.
- **Satu pintu untuk rekam jejak:** proyek, organisasi, lomba, dan prestasi hidup di satu profil yang sama, bukan tersebar di berkas pribadi.
- **Antarmuka mengikuti peran:** publik dioptimalkan untuk menjelajah dan mencari; internal dioptimalkan untuk mengelola data dan memvalidasi dengan cepat.
- **Akses publik tanpa hambatan:** profil dan direktori dapat dibuka tanpa login agar perekrut dan mitra bisa langsung menilai capaian mahasiswa.

## Accessibility & Inclusion

- Antarmuka wajib dapat dipakai pada perangkat desktop maupun seluler (mobile-first, grid menjadi satu kolom di bawah 768px).
- Kontras teks mengikuti standar keterbacaan WCAG AA sebagaimana dinyatakan dalam DESIGN.md.
