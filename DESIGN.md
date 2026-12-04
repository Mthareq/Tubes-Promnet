# Design System & UI Prompt Specification: SIPKPM Login Page

Dokumen ini dirancang khusus sebagai *design context* / `design.md` untuk diumpankan ke dalam **Google Stitch** guna menghasilkan desain antarmuka halaman *Login* yang modern, akademik, namun tetap ramah bagi mahasiswa.

---

## 1. Identitas Sistem & Konteks Proyek
* **Nama Sistem:** SIPKPM
* **Kepanjangan:** Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa
* **Target Pengguna:** Mahasiswa, Dosen Pembimbing Akademik, dan Bagian Kemahasiswaan.
* **Vibe & Gaya Visual:** Modern Academic, Clean, Trustworthy, Warm & Approachable (tidak kaku). Menggunakan pendekatan *Split-Screen Layout* atau *Elevated Centered Card* dengan sentuhan ilustrasi vektor 2D/3D ringan bertema pencapaian mahasiswa (piala, grafik keaktifan, kelulusan).

---

## 2. Palet Warna (Color Palette)

Gunakan sistem warna berikut secara konsisten:

| Peran Warna | Kode Hex | Nama Visual | Penggunaan Utama |
| :--- | :--- | :--- | :--- |
| **Primary (Brand Dark)** | `#22668D` | Deep Ocean Blue | Warna utama tombol *Sign In*, *header* teks utama, ikon aktif, dan panel branding. |
| **Secondary (Accent Soft)** | `#8ECDDD` | Sky Aqua | Aksen dekoratif, *border* input saat *focus*, *badge*, dan elemen ilustrasi pendukung. |
| **Background (Canvas)** | `#FFFADD` | Warm Cream | Latar belakang utama halaman (*canvas*) untuk memberikan kesan hangat, nyaman di mata, dan berbeda dari putih standar. |
| **Highlight / CTA Accent** | `#FFCC70` | Golden Sun | Aksen prestasi (ikon bintang/piala), indikator *highlight*, atau aksen *hover* sekunder. |
| **Surface / Card** | `#FFFFFF` | Pure White | Latar belakang *card* formulir login agar kontras dan mudah dibaca di atas latar `#FFFADD`. |
| **Text Primary** | `#163A50` | Dark Navy Slate | Teks judul dan isi utama (turunan gelap dari `#22668D` untuk keterbacaan tinggi). |
| **Text Muted** | `#5C7685` | Muted Steel | *Placeholder*, label sekunder, dan teks bantuan (*helper text*). |

---

## 3. Tipografi (Typography)
* **Font Utama:** `Poppins (Geometris modern, ramah, berwibawa, dan sangat mudah dibaca untuk sistem informasi akademik).
* **Hierarki Teks:**
  * **Singkatan Sistem (`SIPKPM`):** Bold / ExtraBold, 28px–32px, warna `#22668D`, *letter-spacing* sedikit rapat (`-0.02em`).
  * **Subjudul Lengkap (`Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa`):** Medium, 14px–15px, warna `#5C7685`, *line-height* `1.4`.
  * **Label Form:** SemiBold, 13px, warna `#163A50`.
  * **Teks Tombol:** SemiBold, 15px, warna `#FFFFFF`.

---

## 4. Struktur Tata Letak (Layout Architecture)

Desain menggunakan **Desktop Split-Screen Layout (50:50 atau 55:45)** yang responsif menjadi **Single Column Card** pada perangkat *mobile*:

### A. Sisi Kiri: Panel Branding & Ilustrasi (Visual Showcase)
* **Latar Belakang:** Gradasi halus dari `#22668D` ke `#1A5273` dengan aksen bentuk geometris melengkung berwarna `#8ECDDD` (opasitas rendah) dan `#FFCC70`.
* **Konten Visual:**
  * Logo Institusi / Logo SIPKPM di pojok kiri atas (dengan ikon perisai/toga & bintang prestasi berwarna `#FFCC70`).
  * Ilustrasi modern mahasiswa yang memegang piala/sertifikat dengan elemen grafik peningkatan keaktifan organisasi.
  * *Tagline* singkat di bagian bawah: *"Dokumentasikan Setiap Langkah, Raih Prestasi Terbaikmu."*

### B. Sisi Kanan: Area Formulir Login (Interactive Form)
* **Latar Belakang:** `#FFFADD` (Warm Cream).
* **Kontainer Utama:** Kartu (*Card*) berwarna `#FFFFFF` dengan sudut membulat (`border-radius: 16px`), bayangan lembut (*soft shadow*: `0 10px 30px rgba(34, 102, 141, 0.08)`), dan *padding* luas (`40px`).
* **Elemen di Dalam Card:**
  1. **Header Card:**
     * Badge kecil bertuliskan `"Portal Akademik & Kemahasiswaan"` (Latar `#8ECDDD` 20% opacity, teks `#22668D`).
     * Judul Utama: **SIPKPM**
     * Subjudul: **Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa**
  2. **Input Fields:**
     * **Field 1:** Label *"NIM / NIDN / Username"*, *input box* dengan ikon user di kiri, *border* default `#D8E6ED`, *focus ring* `#8ECDDD`.
     * **Field 2:** Label *"Kata Sandi"*, *input box* dengan ikon gembok di kiri dan tombol *toggle show/hide password* (ikon mata) di kanan.
  3. **Baris Utilitas:**
     * Checkbox *"Ingat saya"* di sisi kiri.
     * Tautan *"Lupa kata sandi?"* berwarna `#22668D` di sisi kanan.
  4. **Tombol Aksi Utama (Primary CTA):**
     * Tombol lebar penuh (*full-width*), tinggi `48px`, `border-radius: 10px`.
     * Warna latar `#22668D`, teks putih *"Masuk ke Sistem"*, dengan aksen ikon panah ke kanan.
  5. **Pembatas & Login Alternatif (Opsional):**
     * Garis pemisah tipis dengan teks *"atau masuk dengan"*.
     * Tombol sekunder *"Single Sign-On (SSO) Kampus"* dengan *border* `#22668D` dan latar transparan/putih.
  6. **Footer Form:**
     * Teks kecil: *"Butuh bantuan akses? Hubungi Bagian Kemahasiswaan"* dan hak cipta kampus di bagian paling bawah.

---

## 5. Ready-to-Use Prompt untuk Google Stitch

Salin dan tempel teks di bawah ini langsung ke kolom prompt **Google Stitch**:

> **Prompt:**
> "Design a modern, clean, and trustworthy web login page for an academic student portal titled 'SIPKPM' with the full subtitle 'Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa'. Use a split-screen desktop layout. 
> 
> Color Palette constraints:
> - Main page background: Warm Cream (#FFFADD)
> - Primary brand color & main CTA button: Deep Ocean Blue (#22668D)
> - Secondary accents, focus borders, and decorative shapes: Sky Aqua (#8ECDDD)
> - Achievement highlights, trophy/star icons, and subtle badges: Golden Sun (#FFCC70)
> - Login form container: Pure White (#FFFFFF) elevated card with soft shadow and 16px rounded corners.
> 
> Left side: A rich Deep Ocean Blue (#22668D) branding panel featuring modern vector illustrations of university students celebrating achievements, holding trophies and certificates, accented with #FFCC70 gold stars and #8ECDDD geometric waves. Include an inspiring academic tagline.
> 
> Right side: Centered on the #FFFADD background, place the white login card. Inside the card: top badge 'Portal Kemahasiswaan', bold title 'SIPKPM', subtitle 'Sistem Informasi Pemantauan Keaktifan dan Rekam Prestasi Mahasiswa'. Below it, clean input fields for 'NIM / Username' and 'Password' (with eye visibility toggle), a 'Remember me' checkbox, 'Forgot Password?' link, a full-width primary button 'Masuk' in #22668D, and a secondary outlined button 'Login dengan SSO Kampus'. Use Plus Jakarta Sans typography, generous whitespace, and crisp UI micro-details."