# Product Requirements Document (PRD)

**Nama Produk:** Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa Berbasis Web (Platform Portofolio & Rekam Jejak Akademik Ala LinkedIn)

**Versi Dokumen:** 1.1

**Tanggal:** 1 Desember 2026

**Penyusun:** Mohamad Thareq Hanne (NIM: 2506663 — Kelas 3C)

**Target Lingkungan:** Program Studi Pendidikan Ilmu Komputer

## 1. Ringkasan Produk (Product Overview)

Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa adalah platform portofolio akademik dan kemahasiswaan berbasis web yang mengadopsi konsep **LinkedIn**. Dalam ekosistem ini, **Mahasiswa** membangun etalase profil profesional dan mengunggah seluruh riwayat proyek, lomba, prestasi, serta pengalaman organisasi secara mandiri; **Dosen** berperan sebagai validator yang memverifikasi kebenaran keterlibatan mahasiswa pada proyek/kegiatan yang diklaim; **Admin** mengelola master data dan validasi administratif; serta **Masyarakat Umum (Guest)** dapat menjelajahi profil, portofolio, dan rekam jejak terverifikasi setiap mahasiswa secara terbuka.

## 2. Latar Belakang & Pernyataan Masalah (Problem Statement)

### Permasalahan Saat Ini

* **Arsip Mahasiswa Terfragmentasi:** Bukti keikutsertaan kegiatan dan sertifikat penghargaan disimpan secara terpisah di penyimpanan pribadi masing-masing mahasiswa, sehingga menyulitkan penyusunan portofolio publik atau pendaftaran beasiswa/karier secara cepat.

* **Minimnya Pemetaan Potensi & Rekam Jejak Terverifikasi:** Dosen, program studi, maupun mitra eksternal kesulitan menelusuri profil keahlian, pengalaman proyek, dan rekam jejak mahasiswa yang telah tervalidasi keabsahannya.

* **Keterbatasan Visibilitas Aktivitas Kelembagaan:** Berdasarkan hasil wawancara dengan dosen program studi (Dr. Harsa Wara Prabawa, S.Si., M.Pd.), program studi belum memiliki basis data terpadu yang merekam aktivitas kemahasiswaan secara menyeluruh—baik di himpunan (Kemakom), Unit Kegiatan Mahasiswa (UKM), maupun organisasi di luar kampus.

### Solusi yang Diusulkan

Menghadirkan platform jejaring portofolio mahasiswa satu pintu bergaya LinkedIn:

1. **Mahasiswa** menjadi kreator konten portofolionya sendiri (menginput proyek, organisasi, lomba, dan sertifikat).
2. **Dosen** memberikan stempel kepercayaan (*verified badge*) melalui fitur validasi atas kegiatan/proyek yang melibatkan dirinya.
3. **Masyarakat Umum (Guest)** dapat mengakses halaman profil publik mahasiswa, mencari talenta berdasarkan keahlian, dan melihat riwayat kegiatan yang sudah terverifikasi.

## 3. Tujuan & Kriteria Keberhasilan (Goals & Success Metrics)

| Tujuan Utama | Indikator Keberhasilan (KPI) | 
| ----- | ----- | 
| **Profil Portofolio Publik Ala LinkedIn** | Setiap mahasiswa memiliki halaman profil publik yang menampilkan ringkasan diri, keahlian (*skills*), serta linimasa pengalaman proyek, organisasi, dan prestasi. | 
| **Validasi Kredibel oleh Dosen** | Dosen dapat memverifikasi klaim keterlibatan proyek/bimbingan mahasiswa dengan cepat tanpa dibebani tugas menginput data proyek dari awal. | 
| **Aksesibilitas Publik (Guest)** | Masyarakat umum, perekrut, dan mitra dapat mencari serta melihat profil dan capaian mahasiswa secara terbuka tanpa perlu login. | 
| **Kepatuhan Spesifikasi Sistem** | Sistem mengimplementasikan minimal 20 fungsi CRUD, autentikasi multi-peran (4 peran dengan antarmuka berbeda), serta dukungan integrasi API eksternal. | 

## 4. Peran Pengguna & Hak Akses (User Roles & Permissions)

| Peran | Deskripsi Pengguna | Hak Akses & Tanggung Jawab Utama | 
| ----- | ----- | ----- | 
| **Mahasiswa** | Mahasiswa aktif program studi | Mengelola profil portofolio (bio, keahlian, foto), mengunggah seluruh riwayat kegiatan (proyek bersama dosen/mandiri, lomba, prestasi, organisasi), melampirkan bukti, memilih dosen terkait untuk validasi, dan mengunduh CV/portofolio. | 
| **Dosen** | Dosen program studi | **Berfokus pada validasi:** Meninjau daftar pengajuan kegiatan/proyek yang menandai namanya (*tag*), memverifikasi atau meminta revisi atas klaim keterlibatan mahasiswa, serta melihat rekap mahasiswa yang telah divalidasi. *(Dosen tidak perlu membuat master data proyek).* | 
| **Admin** | Staf program studi / pengelola akademik | Mengelola akun pengguna, master data mahasiswa & dosen, memvalidasi dokumen administratif (organisasi/lomba eksternal), menetapkan poin keaktifan, dan mengunduh laporan prodi. | 
| **Guest** | Masyarakat umum, perekrut, calon mahasiswa (tanpa login) | Menjelajahi direktori mahasiswa, mencari mahasiswa berdasarkan nama/keahlian, membuka halaman profil publik lengkap beserta lencana validasi (*verified*), dan melihat statistik prodi. | 

## 5. Kebutuhan Fungsional (Functional Requirements)

### 5.1 Autentikasi & Manajemen Sesi

* **FR-01 Login Multi-Peran:** Pengguna (Admin, Dosen, Mahasiswa) masuk menggunakan kredensial institusi dan diarahkan ke dasbor sesuai perannya.

* **FR-02 Pembatasan Akses Halaman (RBAC):** Memisahkan rute publik (Guest) dengan rute dasbor internal (Admin, Dosen, Mahasiswa).

* **FR-03 Manajemen Profil Publik Mahasiswa:** Mahasiswa dapat mengatur informasi ala profil profesional (headline/minat, deskripsi singkat, daftar keahlian/*skills*, tautan media sosial/GitHub) yang tampil ke publik.

### 5.2 Matriks Pengelolaan Data (28 Fungsi CRUD)

Untuk melampaui syarat minimal **20 fungsi pengelolaan data**, sistem mencakup operasi **Create (Tambah), Read (Lihat), Update (Ubah), dan Delete (Hapus)** pada 7 entitas utama berikut:

| No | Entitas Data | Atribut Utama | Create (Tambah) | Read (Lihat) | Update (Ubah) | Delete (Hapus) | Aktor Utama | 
| ----- | ----- | ----- | ----- | ----- | ----- | ----- | ----- | 
| 1 | **Pengguna & Hak Akses** | Username, password, email institusi, peran, status aktif | Tambah akun | Daftar & detail akun | Ubah peran / reset status | Nonaktifkan / hapus akun | Admin | 
| 2 | **Profil & Keahlian Mahasiswa** | NIM, nama, angkatan, bio/headline, kontak | Tambah profil mhs | Profil publik & direktori | Ubah bio, keahlian & kontak | Hapus data mhs | Admin, Mahasiswa (Update) | 
| 3 | **Data Dosen** | NIP, nama lengkap,no telpon, jabatan | Tambah profil dosen | Daftar dosen | Ubah data dosen | Hapus data dosen | Admin | 
| 4 | **Pengalaman Proyek** | Judul proyek, jenis (penelitian/pengabdian/mandiri), ID dosen terkait, peran, deskripsi, durasi | Unggah pengalaman proyek | Linimasa proyek di profil | Ubah detail proyek | Hapus proyek | Mahasiswa | 
| 5 | **Aktivitas Organisasi & Kepanitiaan** | Nama organisasi (Kemakom/UKM/eksternal), jabatan, rincian kontribusi, periode | Tambah pengalaman organisasi | Linimasa organisasi | Ubah detail organisasi | Hapus aktivitas | Mahasiswa | 
| 6 | **Lomba & Prestasi** | Nama kompetisi, penyelenggara, tingkat, peringkat/juara, tahun, ID dosen pembimbing (opsional) | Tambah catatan prestasi | Etalase prestasi profil | Ubah detail prestasi | Hapus catatan | Mahasiswa | 
| 7 | **Dokumen Bukti & Log Validasi** | File sertifikat/surat tugas, status validasi dosen, status admin, catatan revisi, poin | Unggah bukti & ajukan validasi | Pratinjau bukti & status *verified* | Verifikasi / beri catatan revisi / ganti file | Hapus lampiran / reset validasi | Mahasiswa (Upload), Dosen & Admin (Validasi) | 

*(Total: 7 entitas × 4 operasi dasar = **28 fungsi pengelolaan data**).*

### 5.3 Fitur Pendukung Utama

* **FR-04 Direktori & Pencarian Talenta Publik (Guest, Dosen, Admin):** Pengunjung umum dan dosen dapat mencari profil mahasiswa berdasarkan kata kunci nama, angkatan, bidang keahlian (*skills*), atau jenis prestasi.

* **FR-05 Lencana Terverifikasi (*Verified Badge*):** Setiap item proyek, lomba, atau aktivitas pada profil publik mahasiswa menampilkan indikator status (misalnya: *Terverifikasi oleh Dosen [Nama Dosen]* atau *Disahkan Prodi*) untuk menjamin kredibilitas portofolio di mata publik/perekrut.

* **FR-06 Ekspor CV / Rekap Portofolio & Laporan Prodi:**

  * **Mahasiswa:** Mengunduh rangkuman profil dan aktivitas tervalidasi dalam format PDF siap pakai untuk melamar kerja/magang atau beasiswa.

  * **Admin:** Mengunduh rekapitulasi keaktifan dan prestasi mahasiswa program studi per periode.

## 6. Alur Kerja Unggah & Validasi (Core Workflow)

1. **Unggah Aktivitas (Mahasiswa):** Mahasiswa menambahkan pengalaman proyek, organisasi, atau prestasi ke profilnya, mengunggah berkas bukti (sertifikat/dokumentasi), dan memilih **Dosen terkait** (jika proyek/lomba melibatkan bimbingan dosen). Status awal: `Menunggu Validasi`.
2. **Validasi Dosen (Dosen):** Dosen membuka dasbor validasi yang berisi daftar pengajuan mahasiswa yang menandai namanya, memeriksa bukti, lalu menekan tombol **Setujui (Valid)** atau **Tolak / Minta Revisi** (disertai catatan singkat).
3. **Pengesahan Administratif & Poin (Admin):** Untuk kegiatan organisasi/lomba mandiri atau pengesahan akhir poin keaktifan prodi, Admin memverifikasi kelengkapan dokumen dan menetapkan bobot poin. Status berubah menjadi `Terverifikasi`.
4. **Tampil di Profil Publik (Guest):** Semua aktivitas berstatus `Terverifikasi` otomatis mendapatkan lencana *Verified* dan dapat dilihat oleh seluruh masyarakat pada halaman profil publik mahasiswa.

## 7. Kebutuhan Non-Fungsional & Integrasi Tambahan

* **Keamanan Data:** Enkripsi kata sandi (Bcrypt/Argon2), pembatasan hak akses berbasis peran (RBAC), serta validasi format dan ukuran berkas unggahan (PDF/JPG/PNG).

* **Antarmuka Pengguna (UI/UX):** Desain modern menyerupai halaman profil profesional (seperti LinkedIn) dengan tata letak bersih, responsif di perangkat desktop maupun seluler, serta navigasi publik yang mudah diakses.

* **Integrasi API Eksternal (Nilai Tambah):**

  * Integrasi API notifikasi (Email / WhatsApp Gateway) otomatis kepada dosen saat ditandai (*tag*) dalam pengajuan proyek baru, dan kepada mahasiswa saat pengajuannya telah divalidasi.

  * Atau integrasi QR Code / tautan unik (*shareable profile link*) pada halaman profil publik mahasiswa agar mudah dibagikan ke perekrut.

## 8. Tahapan Pengembangan (Milestones)

1. **Fase 1 — Perancangan Basis Data & UI:** Pembuatan ERD untuk 7 entitas data dan desain antarmuka profil publik ala LinkedIn serta dasbor validasi.

2. **Fase 2 — Pengembangan Inti & Autentikasi:** Implementasi login multi-peran (Admin, Dosen, Mahasiswa), akses terbuka Guest, dan CRUD master pengguna/profil.

3. **Fase 3 — Modul Portofolio Mahasiswa & Validasi Dosen:** Implementasi unggah proyek, organisasi, prestasi, berkas bukti oleh mahasiswa, serta fitur validasi satu klik oleh dosen dan admin.

4. **Fase 4 — Direktori Publik, Pencarian Talenta & Ekspor:** Penyelesaian fitur pencarian profil publik oleh masyarakat, lencana *verified*, ekspor CV/portofolio PDF, dan pengujian sistem.