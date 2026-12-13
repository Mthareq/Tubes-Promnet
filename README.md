# 🎓 SIPKPM — Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa

**SIPKPM** adalah platform portofolio akademik dan rekam jejak kemahasiswaan berbasis web yang mengadopsi konsep jejaring profesional (**LinkedIn**) untuk **Program Studi Pendidikan Ilmu Komputer — Universitas Pendidikan Indonesia (UPI)**.

Platform ini menghubungkan **Mahasiswa**, **Dosen**, **Admin Program Studi**, dan **Masyarakat Umum / Perekrut (Guest)** dalam satu ekosistem terpadu untuk mendokumentasikan, memvalidasi, serta mempublikasikan pengalaman proyek, keaktifan organisasi, dan prestasi lomba mahasiswa secara kredibel.

---

## ✨ Fitur Utama Berdasarkan Peran (Multi-Role RBAC)

### 1. 🌐 Portal Publik / Guest (Tanpa Perlu Login)
Masyarakat umum, perekrut, dan mitra industri dapat mengakses etalase talenta mahasiswa secara terbuka:
* **Beranda Publik (*Landing Page*):** Gerbang informasi utama yang dilengkapi bilah pencarian cepat talenta, ringkasan capaian prodi secara *real-time*, etalase mahasiswa unggulan, serta penjelasan alur validasi kredibel.
* **Direktori Portofolio Mahasiswa:** Pencarian dan penyaringan profil mahasiswa berdasarkan kata kunci nama, angkatan, bidang keahlian (*skills*), maupun kategori capaian (juara lomba, proyek penelitian, pengurus organisasi).
* **Detail Profil Publik Mahasiswa (Ala LinkedIn):** Menampilkan identitas akademik, *headline* profesional, bio singkat, daftar keahlian teknis maupun *soft skills*, linimasa proyek/organisasi/prestasi lengkap dengan lencana **Terverifikasi** (*Verified by Lecturer / Prodi*), tautan GitHub/LinkedIn, serta **QR Code** verifikasi keaslian profil.
* **Statistik & Capaian Prodi:** Visualisasi data agregat pertumbuhan aktivitas mahasiswa per tahun, proporsi tingkat lomba (Lokal, Wilayah, Nasional, Internasional), pemetaan keahlian terpopuler, serta sebaran keaktifan di himpunan (Kemakom), UKM, dan organisasi eksternal.
* **Tentang SIPKPM:** Informasi latar belakang permasalahan, solusi ekosistem 4 peran, dan diagram alur kerja verifikasi berlapis.

### 2. 👨‍🎓 Portal Mahasiswa (Kreator Portofolio)
Mahasiswa berperan aktif membangun etalase portofolio profesionalnya secara mandiri:
* **Dashboard Portofolio Mahasiswa:** Ringkasan kesiapan profil publik, total akumulasi poin keaktifan terverifikasi, linimasa status pengajuan, tombol cepat **+ Tambah Aktivitas** satu pintu, serta fitur **Ekspor CV / Portofolio (PDF)** siap pakai.
* **Profil & Keahlian (*Skills*):** Pengaturan foto profil, *headline* minat karier, deskripsi diri (bio), manajemen *tag* keahlian teknis & non-teknis, tautan media sosial/repositori, *live preview* kartu direktori publik, serta tautan unik & QR Code profil.
* **Pengalaman Proyek:** Pencatatan riwayat proyek (**Penelitian**, **Pengabdian Masyarakat**, maupun **Proyek Mandiri**), peran dalam tim, durasi pengerjaan, lampiran dokumen bukti/repositori, serta penandaan (*tagging*) dosen pembimbing untuk validasi.
* **Organisasi & Kepanitiaan:** Dokumentasi riwayat keaktifan di himpunan mahasiswa (**Kemakom**), **UKM kampus**, kepanitiaan acara, maupun **organisasi eksternal** beserta unggahan SK/sertifikat bukti.
* **Lomba & Prestasi:** Etalase capaian kompetisi dari tingkat lokal hingga internasional, peringkat/juara, penyelenggara, pilihan dosen pembimbing (opsional), serta unggahan piagam/sertifikat bukti.
* **Status Validasi & Revisi:** Pelacakan transparan 3 tahap (*Diunggah Mahasiswa → Validasi Dosen → Pengesahan Admin*), tampilan catatan revisi dari validator, serta fitur unggah ulang berkas bukti pengganti.

### 3. 👨‍🏫 Portal Dosen Validator
Dirancang ringkas agar dosen dapat memverifikasi klaim keterlibatan mahasiswa tanpa dibebani tugas menginput master data proyek dari awal:
* **Dashboard & Antrean Validasi:** Menampilkan daftar pengajuan proyek penelitian, pengabdian, maupun bimbingan lomba mahasiswa yang menandai (*tag*) nama dosen terkait, dilengkapi panel pratinjau dokumen bukti langsung (*embedded PDF/image viewer*) serta tombol keputusan cepat **Setujui (Valid)** atau **Minta Revisi** dengan catatan.
* **Riwayat & Rekap Tervalidasi:** Log lengkap seluruh mahasiswa dan aktivitas yang telah divalidasi oleh dosen, status kelanjutan pengesahan poin di tingkat prodi, tautan langsung ke profil publik mahasiswa, serta unduhan rekap bimbingan (PDF).

### 4. 🛡️ Panel Administrator Prodi
Mengelola tata kelola data master, pengesahan administratif, dan pelaporan program studi:
* **Dashboard Administrator:** Ringkasan KPI sivitas akademika, grafik tren keaktifan per angkatan, distribusi kategori aktivitas, dan antrean cepat pengesahan administratif.
* **Manajemen Pengguna & Hak Akses (RBAC):** Pengelolaan akun multi-peran (Admin, Dosen, Mahasiswa), status aktif/nonaktif akun, serta fitur *reset* kata sandi.
* **Data Master Mahasiswa:** Pengelolaan data akademik mahasiswa (NIM, nama, angkatan, kontak, akumulasi poin) beserta dukungan impor/ekspor data massal.
* **Data Master Dosen:** Pengelolaan data profil dosen (NIP, nama lengkap & gelar, jabatan fungsional, nomor kontak/WhatsApp untuk integrasi notifikasi validasi).
* **Validasi & Poin Keaktifan:** Panel inspeksi dokumen bukti untuk kegiatan organisasi/lomba mandiri maupun pengesahan akhir pasca-validasi dosen, lengkap dengan penetapan bobot poin keaktifan dan penerbitan lencana *Verified*.
* **Rekap & Laporan Prodi:** Rekapitulasi capaian keaktifan dan prestasi mahasiswa per periode akademik, peringkat mahasiswa paling aktif, serta ekspor laporan resmi dalam format **PDF** dan **Excel (.XLSX)**.

### 5. 🔐 Autentikasi Terpadu
* **Halaman Login Multi-Peran:** Satu pintu autentikasi bagi **Mahasiswa (NIM)**, **Dosen (NIP)**, dan **Admin (Username)** yang secara otomatis mengarahkan pengguna ke dasbor sesuai hak aksesnya, dilengkapi jalur pintas menuju **Direktori Portofolio (Akses Guest)** tanpa perlu masuk.

---

## 🎨 Sistem Desain & Identitas Visual

Antarmuka SIPKPM dirancang dengan pendekatan *Academic SaaS* modern yang bersih, ramah mata, dan kredibel:
* **Tipografi:** `Poppins` (Bold, SemiBold, Medium, Regular) di seluruh hierarki teks.
* **Palet Warna Utama:**
  * `Deep Ocean Blue` (`#22668D`) — Warna utama navigasi, *header*, dan tombol aksi utama.
  * `Sky Cyan` (`#8ECDDD`) — Aksen sekunder, *tag* keahlian, dan indikator validasi dosen.
  * `Warm Gold` (`#FFCC70`) — Sorotan lencana terverifikasi (*Verified Badge*), piala prestasi, dan poin keaktifan.
  * `Soft Warm Cream` (`#FFFADD`) — Latar belakang kanvas utama yang nyaman dibaca.
  * `Crisp White` (`#FFFFFF`) — Permukaan kartu konten, formulir, dan tabel data.

---

## 🔄 Alur Kerja Validasi Portofolio

1. **Unggah Aktivitas (Mahasiswa):** Mahasiswa menginput proyek, organisasi, atau prestasi beserta berkas bukti (PDF/JPG/PNG) dan memilih dosen terkait jika kegiatan melibatkan bimbingan dosen (`Status: Menunggu Validasi`).
2. **Verifikasi Akademik (Dosen Validator):** Dosen memeriksa bukti lampiran yang menandai namanya, lalu menekan **Setujui (Valid)** atau **Minta Revisi**.
3. **Pengesahan & Poin (Admin Prodi):** Admin memverifikasi kelengkapan administratif dan menetapkan bobot poin keaktifan (`Status: Terverifikasi`).
4. **Publikasi Terverifikasi (Guest):** Aktivitas yang telah disahkan otomatis muncul di halaman profil publik mahasiswa dengan lencana **Verified** dan dapat ditelusuri oleh masyarakat umum maupun perekrut.

---

## 🛠️ Rencana Teknologi & Arsitektur

* **Backend & Frontend:** Laravel / PHP, HTML5, Tailwind CSS, JavaScript
* **Basis Data:** MySQL (mencakup 7 entitas utama dan 28 operasi CRUD)
* **Keamanan:** Enkripsi kata sandi (Bcrypt/Argon2), *Role-Based Access Control* (RBAC), serta validasi format & ukuran unggahan berkas
* **Integrasi Tambahan:** Ekspor CV & Laporan PDF, QR Code tautan profil unik (*shareable profile link*), serta notifikasi otomatis validasi

---

## 👤 Penyusun

* **Nama:** Mohamad Thareq Hanne
* **Program Studi:** Pendidikan Ilmu Komputer — Universitas Pendidikan Indonesia (UPI)