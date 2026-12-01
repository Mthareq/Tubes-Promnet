# Product Requirements Document (PRD)
**Nama Produk:** Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa Berbasis Web  
**Versi Dokumen:** 1.0  
**Tanggal:** 1 Desember 2026  
**Penyusun:** Mohamad Thareq Hanne (NIM: 2506663 — Kelas 3C)  
**Target Lingkungan:** Program Studi Pendidikan Ilmu Komputer  

---

## 1. Ringkasan Produk (Product Overview)
Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa adalah aplikasi berbasis web terpusat untuk mencatat, memverifikasi, mengarsipkan, dan memantau riwayat aktivitas maupun prestasi mahasiswa di tingkat program studi. Platform ini menggantikan pengumpulan data manual berbasis formulir terpisah dengan sistem terintegrasi yang melayani empat peran pengguna (**Admin**, **Dosen**, **Mahasiswa**, dan **Guest**) serta memenuhi standar minimal 20 fungsi pengelolaan data (CRUD).

---

## 2. Latar Belakang & Pernyataan Masalah (Problem Statement)

### Permasalahan Saat Ini
* **Arsip Mahasiswa Terfragmentasi:** Bukti keikutsertaan kegiatan dan sertifikat penghargaan disimpan secara terpisah di penyimpanan pribadi masing-masing mahasiswa, sehingga menyulitkan penyusunan portofolio atau pendaftaran beasiswa secara cepat.
* **Minimnya Pemetaan Potensi Mahasiswa:** Dosen kesulitan menelusuri rekam jejak, minat, dan keahlian mahasiswa secara akurat saat merekrut asisten proyek penelitian/pengabdian atau delegasi kompetisi.
* **Keterbatasan Visibilitas Aktivitas Kelembagaan:** Berdasarkan hasil wawancara dengan dosen program studi (Dr. Harsa Wara Prabawa, S.Si., M.Pd.), program studi belum memiliki basis data terpadu yang merekam aktivitas kemahasiswaan secara menyeluruh—baik di himpunan (Kemakom), Unit Kegiatan Mahasiswa (UKM), maupun organisasi di luar kampus—padahal data tersebut krusial untuk pembinaan akademik dan pemetaan prodi.

### Solusi yang Diusulkan
Menyediakan platform web satu pintu di mana mahasiswa dapat mendokumentasikan proyek dosen, kompetisi, prestasi, serta aktivitas organisasi; dosen dan admin memvalidasi keabsahan data; dan pihak program studi maupun publik dapat melihat rekapitulasi capaian secara terstruktur.

---

## 3. Tujuan & Kriteria Keberhasilan (Goals & Success Metrics)

| Tujuan Utama | Indikator Keberhasilan (KPI) |
| :--- | :--- |
| **Sentralisasi Arsip Mahasiswa** | 100% bukti aktivitas (proyek, lomba, sertifikat, organisasi) tersimpan dalam satu profil terstruktur dan dapat diunduh sebagai rekap portofolio. |
| **Validasi Data Terpercaya** | Seluruh klaim keterlibatan proyek diverifikasi oleh Dosen terkait dan disahkan oleh Admin sebelum masuk ke rekap resmi prodi. |
| **Efisiensi Pencarian Talenta** | Dosen/Admin dapat menemukan kandidat asisten proyek atau delegasi lomba berdasarkan bidang keahlian dan riwayat aktivitas dalam hitungan detik. |
| **Kepatuhan Spesifikasi Sistem** | Sistem mengimplementasikan minimal 20 fungsi CRUD, autentikasi multi-peran (4 peran dengan antarmuka berbeda), serta dukungan integrasi API eksternal. |

---

## 4. Peran Pengguna & Hak Akses (User Roles & Permissions)

| Peran | Deskripsi Pengguna | Hak Akses & Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **Admin** | Staf program studi / pengelola akademik | Mengelola akun pengguna, master data mahasiswa & dosen, melakukan validasi akhir dokumen bukti, menetapkan poin keaktifan, dan mengunduh laporan rekapitulasi prodi. |
| **Dosen** | Dosen pembimbing proyek penelitian/pengabdian & lomba | Mengelola data proyek dosen, memverifikasi keterlibatan mahasiswa pada proyek/lomba bimbingannya, memantau keaktifan mahasiswa bimbingan, dan mencari kandidat mahasiswa. |
| **Mahasiswa** | Mahasiswa aktif program studi | Mencatat riwayat keterlibatan proyek dosen, lomba, prestasi, serta aktivitas organisasi; mengunggah berkas bukti; memantau status validasi; dan mengunduh rekap portofolio. |
| **Guest** | Pengunjung umum tanpa login (calon mahasiswa, mitra, masyarakat) | Mengakses halaman beranda publik, melihat informasi umum sistem, etalase prestasi unggulan mahasiswa, serta statistik agregat keaktifan program studi. |

---

## 5. Kebutuhan Fungsional (Functional Requirements)

### 5.1 Autentikasi & Manajemen Sesi
* **FR-01 Login Multi-Peran:** Pengguna (Admin, Dosen, Mahasiswa) masuk menggunakan kredensial (username/email institusi dan kata sandi terenkripsi) dan diarahkan otomatis ke dasbor sesuai perannya.
* **FR-02 Pembatasan Akses Halaman (RBAC):** Halaman Admin, Dosen, Mahasiswa, dan Guest memiliki tata letak serta menu yang berbeda; pengguna tanpa otorisasi ditolak saat mengakses rute peran lain.
* **FR-03 Logout & Manajemen Profil:** Pengguna dapat memperbarui informasi kontak/profil dasar dan mengakhiri sesi dengan aman.

### 5.2 Matriks Pengelolaan Data (32 Fungsi CRUD)
Untuk melampaui syarat minimal **20 fungsi pengelolaan data**, sistem mencakup operasi **Create (Tambah), Read (Lihat), Update (Ubah), dan Delete (Hapus)** pada 8 entitas utama berikut:

| No | Entitas Data | Atribut Utama | Create (Tambah) | Read (Lihat) | Update (Ubah) | Delete (Hapus) | Aktor Utama |
| :-: | :--- | :--- | :---: | :---: | :---: | :---: | :--- |
| 1 | **Pengguna & Hak Akses** | Username, password hash, email institusi, peran, status aktif | Tambah akun | Daftar & detail akun | Ubah peran / reset status | Nonaktifkan / hapus akun | Admin |
| 2 | **Data Mahasiswa** | NIM, nama lengkap, angkatan, no. kontak, minat/keahlian | Tambah profil mhs | Direktori & profil mhs | Ubah biodata / kontak | Hapus data mhs | Admin, Mahasiswa (Update) |
| 3 | **Data Dosen** | NIP, nama lengkap, bidang keahlian | Tambah profil dosen | Direktori & profil dosen | Ubah bidang keahlian | Hapus data dosen | Admin, Dosen (Update) |
| 4 | **Proyek Dosen** | Judul penelitian/pengabdian, skema kegiatan, tahun, deskripsi | Buat data proyek | Daftar proyek aktif/arsip | Ubah detail proyek | Hapus proyek | Dosen, Admin |
| 5 | **Keterlibatan Proyek & Organisasi** | ID proyek/organisasi (Kemakom/UKM/eksternal), peran, rincian kontribusi, durasi | Ajukan riwayat keterlibatan | Riwayat keaktifan mhs | Ubah rincian sebelum validasi | Batalkan / hapus ajuan | Mahasiswa |
| 6 | **Lomba & Prestasi** | Nama kompetisi, penyelenggara, tingkat (lokal/nasional/internasional), gelar juara, tanggal | Tambah catatan lomba/juara | Daftar prestasi & filter | Ubah detail lomba | Hapus catatan belum sah | Mahasiswa |
| 7 | **Dokumen Bukti** | Jenis berkas (sertifikat, surat tugas, foto/tautan karya), file path/URL | Unggah berkas bukti | Pratinjau & unduh berkas | Ganti / revisi berkas | Hapus lampiran | Mahasiswa |
| 8 | **Validasi & Poin Keaktifan** | Status verifikasi dosen, status validasi akhir admin, bobot poin, catatan revisi | Buat log verifikasi | Riwayat status & poin | Ubah status / beri catatan revisi | Reset status validasi | Dosen, Admin |

*(Total: 8 entitas × 4 operasi dasar = **32 fungsi pengelolaan data**).*

### 5.3 Fitur Pendukung Utama
* **FR-04 Pencarian & Filter Kandidat Mahasiswa (Dosen & Admin):** Pencarian mahasiswa berdasarkan kata kunci keahlian, angkatan, riwayat proyek, atau rekam prestasi untuk kebutuhan rekrutmen asisten penelitian atau delegasi lomba.
* **FR-05 Ekspor Rekap Portofolio & Laporan:**
  * **Mahasiswa:** Mengunduh ringkasan aktivitas dan prestasi tervalidasi dalam format siap cetak/PDF untuk keperluan beasiswa atau karier.
  * **Admin:** Mengunduh rekapitulasi kinerja kemahasiswaan program studi berdasarkan periode/angkatan.
* **FR-06 Etalase Prestasi & Statistik Publik (Guest & Semua Peran):** Menampilkan daftar prestasi mahasiswa yang telah disahkan (status *Validated*) beserta grafik statistik ringkas keaktifan mahasiswa di halaman publik.

---

## 6. Alur Kerja Validasi Bertingkat (Core Workflow)
1. **Pengajuan (Mahasiswa):** Mahasiswa menginput data keterlibatan proyek dosen, organisasi, atau lomba beserta dokumen bukti (sertifikat/surat tugas). Status awal: `Menunggu Verifikasi`.
2. **Verifikasi Substansi (Dosen — khusus Proyek/Bimbingan Lomba):** Dosen pembimbing memeriksa kesesuaian keterlibatan mahasiswa dan mengubah status menjadi `Terverifikasi Dosen` atau `Perlu Revisi` (disertai catatan).
3. **Validasi Akhir & Penilaian (Admin):** Admin memeriksa kelengkapan dan keaslian dokumen bukti, menetapkan bobot poin keaktifan, serta mengubah status menjadi `Disahkan`.
4. **Publikasi & Rekap (Sistem):** Data berstatus `Disahkan` otomatis terakumulasi ke dalam portofolio mahasiswa, laporan prodi, dan etalase prestasi publik.

---

## 7. Kebutuhan Non-Fungsional & Integrasi Tambahan
* **Keamanan Data:** Kata sandi wajib disimpan menggunakan algoritma hashing yang aman (misalnya Bcrypt/Argon2); validasi tipe dan ukuran berkas unggahan (PDF/JPG/PNG) untuk mencegah unggahan berbahaya.
* **Antarmuka Pengguna (UI/UX):** Desain antarmuka bersih, responsif, dan konsisten dengan pemisahan navigasi yang jelas antara halaman publik (Guest) dan dasbor internal (Admin, Dosen, Mahasiswa).
* **Integrasi API Eksternal (Nilai Tambah):**
  * Integrasi layanan notifikasi email/WhatsApp gateway untuk memberi tahu mahasiswa ketika status pengajuan divalidasi atau memerlukan revisi.
  * Atau integrasi API generator dokumen/QR Code untuk verifikasi keaslian lembar rekap portofolio mahasiswa.

---

## 8. Tahapan Pengembangan (Milestones)
1. **Fase 1 — Perancangan Basis Data & UI:** Pembuatan ERD untuk 8 entitas data dan wireframe untuk 4 peran pengguna.
2. **Fase 2 — Pengembangan Inti & Autentikasi:** Implementasi sistem login, pembatasan hak akses (RBAC), serta CRUD master data (Pengguna, Mahasiswa, Dosen).
3. **Fase 3 — Modul Aktivitas, Unggah Bukti & Validasi:** Implementasi pencatatan proyek, lomba, organisasi, unggah berkas, serta alur verifikasi bertingkat Dosen dan Admin.
4. **Fase 4 — Pencarian Talenta, Etalase Publik & Ekspor Laporan:** Penyelesaian fitur filter kandidat, halaman statistik Guest, ekspor portofolio, dan pengujian fungsional.