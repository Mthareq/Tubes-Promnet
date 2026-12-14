<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Pengguna;
use App\Models\Proyek;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MahasiswaSheetSeeder extends Seeder
{
    
    public function run(): void
    {
        $dosenIds = Dosen::pluck('id')->all();
        if (empty($dosenIds)) {
            $penggunaDosen = Pengguna::firstOrCreate(
                ['email_institusi' => 'harsa.wara@upi.edu'],
                [
                    'username' => 'dosen_harsa',
                    'password' => 'dosen123',
                    'peran' => 'dosen',
                    'status_aktif' => true,
                ]
            );

            $dosen = Dosen::firstOrCreate(
                ['pengguna_id' => $penggunaDosen->id],
                [
                    'nip' => '198504122010121002',
                    'nama_lengkap' => 'Dr. Harsa Wara Prabawa, S.Si., M.Pd.',
                    'no_telepon' => '081234567890',
                    'jabatan' => 'Lektor Kepala / Dosen Pembimbing',
                ]
            );

            $dosenIds = [$dosen->id];
        }

        // Data baris 214–245 dari Google Sheet "Open Registration Bincang Karir 2026 (Responses)"
        $daftarMahasiswa = [
            ['nama' => 'Muhamad Tio Ariyanto', 'nim' => '2201718', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2022],
            ['nama' => 'Bintang Wibawa Inha Putra', 'nim' => '2205573', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2022],
            ['nama' => 'Alifa Salsabila', 'nim' => '2308138', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2023],
            ['nama' => 'Nisa Tawfiqa Sagala', 'nim' => '2606879', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Camilia Rayyan Aqeela', 'nim' => '2608557', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Louis Marcel Wendy Adrianto', 'nim' => '2509068', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2025],
            ['nama' => 'Muhamad Khafabillah Sopian', 'nim' => '2307824', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2023],
            ['nama' => 'Haniel Septian Putra Alren', 'nim' => '2310978', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2023],
            ['nama' => 'Bhismart Sopian Sihombing', 'nim' => '2406515', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Raden Rahman Ismail', 'nim' => '2200311', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2022],
            ['nama' => 'Muhammad Rifqi Nabil Purwanto', 'nim' => '2511379', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2025],
            ['nama' => 'Aggum Muhammad Rachman', 'nim' => '2400637', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Duan Jhon Steven Sinaga', 'nim' => '2406964', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Willsoon Tulus Parluhutan Simanjuntak', 'nim' => '2404756', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Ian Nur Rahman Saputra', 'nim' => '2605958', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Muhammad Bintang Eighista Dwiputra', 'nim' => '2304137', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2023],
            ['nama' => 'Muhammad Gabriel Venusha', 'nim' => '2511064', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2025],
            ['nama' => 'Jovan Rius Hulus', 'nim' => '2301579', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2023],
            ['nama' => 'Aditya Raya Putra Andriyanto', 'nim' => '2507320', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2025],
            ['nama' => 'Gherry Alviart', 'nim' => '2408614', 'prodi' => 'Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Rianti Agustini', 'nim' => '2400146', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Misyel Aulia Azahara', 'nim' => '2406627', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Citra Syavira Rahmadani', 'nim' => '2401355', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Lutfiyanti Hegar Astuti', 'nim' => '2406635', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Nur Azizah Santoso', 'nim' => '2400655', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Raisyah Alika Salam', 'nim' => '2409514', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Flora Citra Ramadhani', 'nim' => '2605840', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Annisa Fitriani Lestari', 'nim' => '2408065', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
            ['nama' => 'Aùfa Yusra Nur Aulia', 'nim' => '2610997', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Nuraini Syarifah', 'nim' => '2603560', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Fiantika Najwa Afifah', 'nim' => '2602658', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2026],
            ['nama' => 'Siti Ayu', 'nim' => '2406676', 'prodi' => 'Pendidikan Ilmu Komputer', 'angkatan' => 2024],
        ];

        $bioPool = [
            'Fullstack Web Developer & Laravel Enthusiast',
            'UI/UX Designer & Product Prototyping Explorer',
            'Machine Learning & Data Science Enthusiast',
            'Mobile App Developer (Flutter & Kotlin)',
            'Frontend Engineer & Interactive Media Creator',
            'Backend Developer & Cloud Computing Learner',
            'Cyber Security & Competitive Programming Enthusiast',
            'EdTech Innovator & Gamification Developer',
        ];

        $skillPool = [
            'Laravel', 'React', 'TypeScript', 'Vue.js', 'Tailwind CSS',
            'Python', 'Machine Learning', 'Data Science & AI', 'UI/UX Design',
            'Figma', 'Flutter', 'MySQL', 'PostgreSQL', 'Node.js',
            'Public Speaking', 'Pendidikan Teknologi', 'Git', 'REST API',
        ];

        $proyekPool = [
            ['judul' => 'Sistem Informasi Manajemen Portofolio Mahasiswa', 'jenis' => 'penelitian', 'peran' => 'Fullstack Developer', 'durasi' => '4 Bulan', 'deskripsi' => 'Pengembangan aplikasi web untuk pencatatan dan validasi aktivitas kemahasiswaan.'],
            ['judul' => 'Media Pembelajaran Interaktif Pemrograman Dasar', 'jenis' => 'mandiri', 'peran' => 'Frontend & UI/UX Designer', 'durasi' => '3 Bulan', 'deskripsi' => 'Platform latihan coding interaktif dengan kuis adaptif untuk mahasiswa baru.'],
            ['judul' => 'Digitalisasi Layanan Administrasi Sekolah Mitra', 'jenis' => 'pengabdian', 'peran' => 'Backend Developer', 'durasi' => '3 Bulan', 'deskripsi' => 'Pembuatan sistem pendataan siswa dan presensi berbasis web.'],
            ['judul' => 'Klasifikasi Sentimen Ulasan Aplikasi Pendidikan', 'jenis' => 'penelitian', 'peran' => 'Data & ML Engineer', 'durasi' => '5 Bulan', 'deskripsi' => 'Analisis sentimen menggunakan Python dan model klasifikasi teks.'],
            ['judul' => 'Aplikasi Mobile Jadwal Kuliah & Pengingat Tugas', 'jenis' => 'mandiri', 'peran' => 'Mobile Developer', 'durasi' => '2 Bulan', 'deskripsi' => 'Aplikasi Flutter dengan notifikasi pengingat tenggat tugas akademik.'],
            ['judul' => 'Pelatihan Desain UI/UX untuk Siswa SMA Bandung', 'jenis' => 'pengabdian', 'peran' => 'Pemateri & Fasilitator', 'durasi' => '1 Bulan', 'deskripsi' => 'Pendampingan pembuatan prototipe aplikasi menggunakan Figma.'],
            ['judul' => 'Dashboard Monitoring Kualitas Udara Kampus IoT', 'jenis' => 'penelitian', 'peran' => 'IoT & API Developer', 'durasi' => '4 Bulan', 'deskripsi' => 'Visualisasi data sensor lingkungan secara real-time berbasis web.'],
            ['judul' => 'Portal Katalog UMKM Mahasiswa FPMIPA', 'jenis' => 'mandiri', 'peran' => 'Web Developer', 'durasi' => '2 Bulan', 'deskripsi' => 'Etalase digital produk wirausaha mahasiswa dengan fitur pencarian cepat.'],
        ];

        $organisasiPool = [
            ['nama' => 'Keluarga Mahasiswa Ilmu Komputer (Kemakom)', 'jabatan' => 'Staf Divisi Riset & Teknologi', 'periode' => '2025/2026', 'kontribusi' => 'Mengelola program klinik coding dan pendampingan lomba mahasiswa.'],
            ['nama' => 'BEM FPMIPA UPI', 'jabatan' => 'Anggota Bidang Pengembangan SDM', 'periode' => '2025/2026', 'kontribusi' => 'Menyusun agenda pelatihan soft skill dan kepemimpinan mahasiswa.'],
            ['nama' => 'Dinamik (Dies Natalis Ilmu Komputer)', 'jabatan' => 'Panitia Divisi Acara', 'periode' => '2025', 'kontribusi' => 'Mengkoordinasikan rangkaian kompetisi IT tingkat nasional.'],
            ['nama' => 'Google Developer Student Clubs (GDSC) UPI', 'jabatan' => 'Core Team Web Development', 'periode' => '2024/2025', 'kontribusi' => 'Memfasilitasi sesi study jam pengembangan web modern.'],
            ['nama' => 'UKM Pengembangan Penalaran & Riset UPI', 'jabatan' => 'Anggota Aktif Kajian Ilmiah', 'periode' => '2025/2026', 'kontribusi' => 'Berpartisipasi dalam penyusunan proposal riset dan PKM.'],
            ['nama' => 'Panitia Masa Bimbingan Mahasiswa Baru', 'jabatan' => 'Koordinator Divisi Publikasi', 'periode' => '2025', 'kontribusi' => 'Memproduksi materi publikasi dan dokumentasi kegiatan.'],
        ];

        $lombaPool = [
            ['nama' => 'GEMASTIK — Divisi Pengembangan Perangkat Lunak', 'penyelenggara' => 'Puspresnas Kemendikbudristek', 'tingkat' => 'nasional', 'juara' => 'Finalis Nasional'],
            ['nama' => 'Bandung EdTech Hackathon', 'penyelenggara' => 'Dinas Pendidikan Jawa Barat', 'tingkat' => 'regional', 'juara' => 'Juara 2'],
            ['nama' => 'ASEAN Student Innovation Challenge', 'penyelenggara' => 'ASEAN University Network', 'tingkat' => 'internasional', 'juara' => 'Semifinalis'],
            ['nama' => 'Lomba UI/UX Design Dinamik', 'penyelenggara' => 'Kemakom UPI', 'tingkat' => 'nasional', 'juara' => 'Juara 1'],
            ['nama' => 'Kompetisi Karya Tulis Ilmiah Mahasiswa', 'penyelenggara' => 'Universitas Pendidikan Indonesia', 'tingkat' => 'lokal', 'juara' => 'Juara 3'],
            ['nama' => 'Data Science & AI Challenge Jabar', 'penyelenggara' => 'Diskominfo Jawa Barat', 'tingkat' => 'regional', 'juara' => 'Harapan 1'],
        ];

        $catatanRevisiPool = [
            'Lampirkan sertifikat atau surat keterangan resmi yang ditandatangani.',
            'Perjelas rincian peran dan tanggal pelaksanaan pada dokumen bukti.',
            'Unggah file bukti dengan resolusi yang lebih jelas agar dapat diverifikasi.',
        ];

        $randomStatus = function (int $poinDisetujui) use ($catatanRevisiPool): array {
            $status = ['disetujui', 'menunggu', 'revisi'][array_rand(['disetujui', 'menunggu', 'revisi'])];

            return match ($status) {
                'disetujui' => ['status' => 'disetujui', 'poin' => $poinDisetujui, 'catatan' => null],
                'revisi' => ['status' => 'revisi', 'poin' => 0, 'catatan' => $catatanRevisiPool[array_rand($catatanRevisiPool)]],
                default => ['status' => 'menunggu', 'poin' => 0, 'catatan' => null],
            };
        };

        foreach ($daftarMahasiswa as $idx => $row) {
            $emailBase = Str::slug($row['nama'], '.');
            $email = $emailBase . '@upi.edu';
            $username = Str::limit(Str::slug($row['nama'], '_'), 45, '');

            // Pastikan username & email unik jika ada bentrok
            if (Pengguna::where('email_institusi', $email)->where('username', '!=', $username)->exists()) {
                $email = $emailBase . '.' . $row['nim'] . '@upi.edu';
            }

            $user = Pengguna::firstOrCreate(
                ['email_institusi' => $email],
                [
                    'username' => $username,
                    'password' => 'mahasiswa123',
                    'peran' => 'mahasiswa',
                    'status_aktif' => true,
                ]
            );

            $pickedKeys = array_rand($skillPool, rand(3, 5));
            $skills = array_map(fn ($k) => $skillPool[$k], (array) $pickedKeys);
            $kontak = '08' . rand(11, 59) . rand(10000000, 99999999);

            $mhs = Mahasiswa::firstOrCreate(
                ['nim' => $row['nim']],
                [
                    'pengguna_id' => $user->id,
                    'nama' => $row['nama'],
                    'angkatan' => $row['angkatan'],
                    'bio_headline' => $bioPool[array_rand($bioPool)] . ' (' . $row['prodi'] . ')',
                    'daftar_keahlian' => $skills,
                    'kontak' => $kontak,
                ]
            );

            if (! $mhs->wasRecentlyCreated) {
                continue;
            }

            // 2 Pengalaman Proyek (status random)
            $proyekKeys = (array) array_rand($proyekPool, 2);
            foreach ($proyekKeys as $pIdx => $pk) {
                $pItem = $proyekPool[$pk];
                $st = $randomStatus(rand(15, 30));

                $proyek = Proyek::create([
                    'mahasiswa_id' => $mhs->id,
                    'dosen_id' => $dosenIds[array_rand($dosenIds)],
                    'judul_proyek' => $pItem['judul'],
                    'jenis' => $pItem['jenis'],
                    'peran' => $pItem['peran'],
                    'deskripsi' => $pItem['deskripsi'],
                    'durasi' => $pItem['durasi'],
                ]);

                $proyek->validasi()->create([
                    'file_bukti' => 'bukti/proyek-' . $row['nim'] . '-' . ($pIdx + 1) . '.pdf',
                    'status_dosen' => $st['status'],
                    'catatan_revisi' => $st['catatan'],
                    'poin' => $st['poin'],
                ]);
            }

            // 1 Prestasi / Lomba (status random)
            $lItem = $lombaPool[array_rand($lombaPool)];
            $stLomba = $randomStatus(rand(20, 40));

            $lomba = Lomba::create([
                'mahasiswa_id' => $mhs->id,
                'dosen_id' => $dosenIds[array_rand($dosenIds)],
                'nama_kompetisi' => $lItem['nama'],
                'penyelenggara' => $lItem['penyelenggara'],
                'tingkat' => $lItem['tingkat'],
                'peringkat_juara' => $lItem['juara'],
                'tahun' => rand(2024, 2026),
            ]);

            $lomba->validasi()->create([
                'file_bukti' => 'bukti/lomba-' . $row['nim'] . '.pdf',
                'status_dosen' => $stLomba['status'],
                'catatan_revisi' => $stLomba['catatan'],
                'poin' => $stLomba['poin'],
            ]);

            // 2 Pengalaman Organisasi (status random)
            $orgKeys = (array) array_rand($organisasiPool, 2);
            foreach ($orgKeys as $oIdx => $ok) {
                $oItem = $organisasiPool[$ok];
                $stOrg = $randomStatus(rand(10, 20));

                $org = Organisasi::create([
                    'mahasiswa_id' => $mhs->id,
                    'nama_organisasi' => $oItem['nama'],
                    'jabatan' => $oItem['jabatan'],
                    'rincian_kontribusi' => $oItem['kontribusi'],
                    'periode' => $oItem['periode'],
                ]);

                $org->validasi()->create([
                    'file_bukti' => 'bukti/organisasi-' . $row['nim'] . '-' . ($oIdx + 1) . '.pdf',
                    'status_dosen' => $stOrg['status'],
                    'catatan_revisi' => $stOrg['catatan'],
                    'poin' => $stOrg['poin'],
                ]);
            }
        }
    }
}
