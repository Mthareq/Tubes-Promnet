<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Pengguna;
use App\Models\Proyek;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data staf pengajar UPI (28 dosen) beserta akun peran 'dosen'
        $this->call(DosenSeeder::class);

        // Pastikan ada minimal 1 dosen untuk relasi proyek & lomba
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

        // Tambahkan 5 mahasiswa baru beserta akun pengguna
        $daftarMahasiswaBaru = [
            [
                'username' => 'rizky_pratama',
                'email_institusi' => 'rizky.pratama@upi.edu',
                'nim' => '2301101',
                'nama' => 'Rizky Pratama Putra',
                'angkatan' => 2023,
                'bio_headline' => 'Fullstack Web Developer & Laravel Enthusiast',
                'daftar_keahlian' => ['Laravel', 'React', 'TypeScript', 'MySQL', 'Tailwind CSS'],
                'kontak' => '081211002201',
            ],
            [
                'username' => 'nadia_azzahra',
                'email_institusi' => 'nadia.azzahra@upi.edu',
                'nim' => '2304512',
                'nama' => 'Nadia Azzahra Putri',
                'angkatan' => 2023,
                'bio_headline' => 'UI/UX Designer & EdTech Researcher',
                'daftar_keahlian' => ['UI/UX Design', 'Figma', 'React', 'Pendidikan Teknologi', 'Prototyping'],
                'kontak' => '081211002202',
            ],
            [
                'username' => 'fajar_nugraha',
                'email_institusi' => 'fajar.nugraha@upi.edu',
                'nim' => '2402819',
                'nama' => 'Fajar Nugraha',
                'angkatan' => 2024,
                'bio_headline' => 'Machine Learning & Data Science Student',
                'daftar_keahlian' => ['Python', 'Machine Learning', 'Data Science & AI', 'TensorFlow', 'SQL'],
                'kontak' => '081211002203',
            ],
            [
                'username' => 'siti_rahmawati',
                'email_institusi' => 'siti.rahmawati@upi.edu',
                'nim' => '2405623',
                'nama' => 'Siti Rahmawati',
                'angkatan' => 2024,
                'bio_headline' => 'Mobile App Developer (Flutter & Kotlin)',
                'daftar_keahlian' => ['Flutter', 'Mobile App', 'Firebase', 'UI/UX Design', 'REST API'],
                'kontak' => '081211002204',
            ],
            [
                'username' => 'dimas_saputra',
                'email_institusi' => 'dimas.saputra@upi.edu',
                'nim' => '2503410',
                'nama' => 'Dimas Saputra Wijaya',
                'angkatan' => 2025,
                'bio_headline' => 'Frontend Engineer & Public Speaker',
                'daftar_keahlian' => ['JavaScript', 'Vue.js', 'Web Development', 'Public Speaking', 'Git'],
                'kontak' => '081211002205',
            ],
        ];

        $mahasiswaBaruIds = [];
        foreach ($daftarMahasiswaBaru as $row) {
            $user = Pengguna::firstOrCreate(
                ['email_institusi' => $row['email_institusi']],
                [
                    'username' => $row['username'],
                    'password' => 'mahasiswa123',
                    'peran' => 'mahasiswa',
                    'status_aktif' => true,
                ]
            );

            $mhs = Mahasiswa::firstOrCreate(
                ['pengguna_id' => $user->id],
                [
                    'nim' => $row['nim'],
                    'nama' => $row['nama'],
                    'angkatan' => $row['angkatan'],
                    'bio_headline' => $row['bio_headline'],
                    'daftar_keahlian' => $row['daftar_keahlian'],
                    'kontak' => $row['kontak'],
                ]
            );

            $mahasiswaBaruIds[] = $mhs->id;
        }

        // Pola status 10 item: 5 terverifikasi, 3 menunggu, 2 revisi
        $statusPola = [
            ['status' => 'disetujui', 'poin' => 25, 'catatan' => null],
            ['status' => 'disetujui', 'poin' => 20, 'catatan' => null],
            ['status' => 'disetujui', 'poin' => 30, 'catatan' => null],
            ['status' => 'disetujui', 'poin' => 15, 'catatan' => null],
            ['status' => 'disetujui', 'poin' => 20, 'catatan' => null],
            ['status' => 'menunggu', 'poin' => 0, 'catatan' => null],
            ['status' => 'menunggu', 'poin' => 0, 'catatan' => null],
            ['status' => 'menunggu', 'poin' => 0, 'catatan' => null],
            ['status' => 'revisi', 'poin' => 0, 'catatan' => 'Lampirkan surat keterangan atau dokumentasi kegiatan yang lebih jelas.'],
            ['status' => 'revisi', 'poin' => 0, 'catatan' => 'Lengkapi rincian peran serta tanggal pelaksanaan pada bukti dukung.'],
        ];

        // 10 Data Proyek (5 terverifikasi, 3 menunggu, 2 revisi)
        $proyekData = [
            ['judul_proyek' => 'Sistem Pembelajaran Adaptif Berbasis Web', 'jenis' => 'penelitian', 'peran' => 'Fullstack Developer', 'durasi' => '6 Bulan', 'deskripsi' => 'Platform e-learning adaptif untuk mata kuliah pemrograman dasar.'],
            ['judul_proyek' => 'Aplikasi Deteksi Dini Stunting Berbasis AI', 'jenis' => 'penelitian', 'peran' => 'Machine Learning Engineer', 'durasi' => '4 Bulan', 'deskripsi' => 'Model klasifikasi status gizi balita berbasis Python dan Flask.'],
            ['judul_proyek' => 'Digitalisasi Arsip Desa Cibiru Wetan', 'jenis' => 'pengabdian', 'peran' => 'Ketua Tim Pengembang', 'durasi' => '3 Bulan', 'deskripsi' => 'Sistem manajemen surat dan arsip desa berbasis Laravel.'],
            ['judul_proyek' => 'Media Interaktif Algoritma & Struktur Data', 'jenis' => 'mandiri', 'peran' => 'UI/UX & Frontend Developer', 'durasi' => '4 Bulan', 'deskripsi' => 'Visualisasi algoritma sorting dan tree berbasis web interaktif.'],
            ['judul_proyek' => 'Pelatihan Literasi Digital Guru SD Bandung', 'jenis' => 'pengabdian', 'peran' => 'Instruktur & Materi', 'durasi' => '2 Bulan', 'deskripsi' => 'Workshop pemanfaatan media pembelajaran digital interaktif.'],
            ['judul_proyek' => 'Dashboard Monitoring Kualitas Air IoT', 'jenis' => 'penelitian', 'peran' => 'Backend Developer', 'durasi' => '5 Bulan', 'deskripsi' => 'Integrasi sensor IoT dengan REST API dan dashboard real-time.'],
            ['judul_proyek' => 'Aplikasi Mobile Presensi Mahasiswa QR', 'jenis' => 'mandiri', 'peran' => 'Mobile Developer', 'durasi' => '3 Bulan', 'deskripsi' => 'Aplikasi Flutter untuk presensi praktikum laboratorium.'],
            ['judul_proyek' => 'Portal Informasi Beasiswa Kampus', 'jenis' => 'mandiri', 'peran' => 'Frontend Developer', 'durasi' => '2 Bulan', 'deskripsi' => 'Agregasi informasi beasiswa dan tenggat pendaftaran mahasiswa.'],
            ['judul_proyek' => 'Chatbot Layanan Akademik Prodi Ilkom', 'jenis' => 'penelitian', 'peran' => 'NLP Developer', 'durasi' => '4 Bulan', 'deskripsi' => 'Asisten virtual tanya jawab panduan akademik mahasiswa.'],
            ['judul_proyek' => 'Website Profil UMKM Kuliner Isola', 'jenis' => 'pengabdian', 'peran' => 'Web Designer', 'durasi' => '2 Bulan', 'deskripsi' => 'Pembuatan katalog produk digital bagi UMKM sekitar kampus.'],
        ];

        foreach ($proyekData as $i => $item) {
            $mhsId = $mahasiswaBaruIds[$i % count($mahasiswaBaruIds)];
            $dosenId = $dosenIds[$i % count($dosenIds)];
            $st = $statusPola[$i];

            $proyek = Proyek::create([
                'mahasiswa_id' => $mhsId,
                'dosen_id' => $dosenId,
                'judul_proyek' => $item['judul_proyek'],
                'jenis' => $item['jenis'],
                'peran' => $item['peran'],
                'deskripsi' => $item['deskripsi'],
                'durasi' => $item['durasi'],
            ]);

            $proyek->validasi()->create([
                'file_bukti' => 'bukti/proyek-dummy-' . ($i + 1) . '.pdf',
                'status_dosen' => $st['status'],
                'catatan_revisi' => $st['catatan'],
                'poin' => $st['poin'],
            ]);
        }

        // 10 Data Organisasi & Kepanitiaan (5 terverifikasi, 3 menunggu, 2 revisi)
        $organisasiData = [
            ['nama_organisasi' => 'Keluarga Mahasiswa Ilmu Komputer (Kemakom)', 'jabatan' => 'Ketua Divisi Ristek', 'periode' => '2025/2026', 'rincian_kontribusi' => 'Mengelola program riset, mentoring lomba, dan klinik coding mahasiswa.'],
            ['nama_organisasi' => 'BEM FPMIPA UPI', 'jabatan' => 'Staf Ahli Pengembangan SDM', 'periode' => '2025/2026', 'rincian_kontribusi' => 'Menyusun kurikulum pelatihan kepemimpinan mahasiswa fakultas.'],
            ['nama_organisasi' => 'Dinamik (Dies Natalis Ilmu Komputer)', 'jabatan' => 'Koordinator Acara Lomba IT', 'periode' => '2025', 'rincian_kontribusi' => 'Mengkoordinasikan kompetisi pemrograman dan UI/UX tingkat nasional.'],
            ['nama_organisasi' => 'UKM Pengembangan Penalaran & Riset UPI', 'jabatan' => 'Sekretaris Bidang Kajian', 'periode' => '2024/2025', 'rincian_kontribusi' => 'Mendampingi penyusunan proposal PKM mahasiswa baru.'],
            ['nama_organisasi' => 'Google Developer Student Clubs (GDSC) UPI', 'jabatan' => 'Core Team Web & Cloud', 'periode' => '2024/2025', 'rincian_kontribusi' => 'Menyelenggarakan study jam Laravel dan cloud computing.'],
            ['nama_organisasi' => 'Panitia Masa Orientasi Mahasiswa Baru Ilkom', 'jabatan' => 'Koordinator Divisi Media', 'periode' => '2025', 'rincian_kontribusi' => 'Memproduksi konten publikasi dan sistem registrasi peserta.'],
            ['nama_organisasi' => 'Himpunan Mahasiswa Pendidikan Ilmu Komputer', 'jabatan' => 'Bendahara Kegiatan Seminar IT', 'periode' => '2025', 'rincian_kontribusi' => 'Mengelola anggaran dan pelaporan keuangan seminar nasional.'],
            ['nama_organisasi' => 'Komunitas Open Source Bandung', 'jabatan' => 'Kontributor & Relawan Teknis', 'periode' => '2025/2026', 'rincian_kontribusi' => 'Membantu dokumentasi dan penyelenggaraan meetup bulanan.'],
            ['nama_organisasi' => 'Unit Pers & Publikasi Mahasiswa UPI', 'jabatan' => 'Editor Web & Layout', 'periode' => '2024/2025', 'rincian_kontribusi' => 'Mengelola portal berita mahasiswa dan tata letak buletin.'],
            ['nama_organisasi' => 'Panitia Bakti Sosial Ilkom Mengajar', 'jabatan' => 'Anggota Divisi Kurikulum', 'periode' => '2025', 'rincian_kontribusi' => 'Menyiapkan modul pengenalan logika pemrograman untuk siswa SMP.'],
        ];

        foreach ($organisasiData as $i => $item) {
            $mhsId = $mahasiswaBaruIds[$i % count($mahasiswaBaruIds)];
            $st = $statusPola[$i];

            $org = Organisasi::create([
                'mahasiswa_id' => $mhsId,
                'nama_organisasi' => $item['nama_organisasi'],
                'jabatan' => $item['jabatan'],
                'rincian_kontribusi' => $item['rincian_kontribusi'],
                'periode' => $item['periode'],
            ]);

            $org->validasi()->create([
                'file_bukti' => 'bukti/organisasi-dummy-' . ($i + 1) . '.pdf',
                'status_dosen' => $st['status'],
                'catatan_revisi' => $st['catatan'],
                'poin' => $st['poin'],
            ]);
        }

        // 10 Data Lomba & Prestasi (5 terverifikasi, 3 menunggu, 2 revisi)
        $lombaData = [
            ['nama_kompetisi' => 'GEMASTIK XVII — Divisi Pengembangan Perangkat Lunak', 'penyelenggara' => 'Puspresnas Kemendikbudristek', 'tingkat' => 'nasional', 'peringkat_juara' => 'Juara 2 Nasional', 'tahun' => 2025],
            ['nama_kompetisi' => 'Bandung EdTech Hackathon 2026', 'penyelenggara' => 'Dinas Pendidikan Jawa Barat', 'tingkat' => 'regional', 'peringkat_juara' => 'Juara 1', 'tahun' => 2026],
            ['nama_kompetisi' => 'ASEAN Student Innovation Challenge', 'penyelenggara' => 'ASEAN University Network', 'tingkat' => 'internasional', 'peringkat_juara' => 'Finalis 10 Besar', 'tahun' => 2025],
            ['nama_kompetisi' => 'Lomba UI/UX Design Dinamik XVIII', 'penyelenggara' => 'Kemakom UPI', 'tingkat' => 'nasional', 'peringkat_juara' => 'Juara 3', 'tahun' => 2025],
            ['nama_kompetisi' => 'Kompetisi Karya Tulis Ilmiah Mahasiswa UPI', 'penyelenggara' => 'Universitas Pendidikan Indonesia', 'tingkat' => 'lokal', 'peringkat_juara' => 'Juara 1', 'tahun' => 2025],
            ['nama_kompetisi' => 'Competitive Programming Arkavidia', 'penyelenggara' => 'HMIF ITB', 'tingkat' => 'nasional', 'peringkat_juara' => 'Finalis', 'tahun' => 2026],
            ['nama_kompetisi' => 'Data Science Competition Jawa Barat', 'penyelenggara' => 'Diskominfo Jabar', 'tingkat' => 'regional', 'peringkat_juara' => 'Harapan 1', 'tahun' => 2025],
            ['nama_kompetisi' => 'Capture The Flag Cyber Security Fest', 'penyelenggara' => 'BSSN & Komunitas Cyber', 'tingkat' => 'nasional', 'peringkat_juara' => 'Peserta Terbaik', 'tahun' => 2026],
            ['nama_kompetisi' => 'Lomba Media Pembelajaran Digital FPMIPA', 'penyelenggara' => 'FPMIPA UPI', 'tingkat' => 'lokal', 'peringkat_juara' => 'Juara 2', 'tahun' => 2025],
            ['nama_kompetisi' => 'Hackathon Smart Campus Indonesia', 'penyelenggara' => 'Asosiasi Perguruan Tinggi', 'tingkat' => 'nasional', 'peringkat_juara' => 'Semifinalis', 'tahun' => 2026],
        ];

        foreach ($lombaData as $i => $item) {
            $mhsId = $mahasiswaBaruIds[$i % count($mahasiswaBaruIds)];
            $dosenId = $dosenIds[$i % count($dosenIds)];
            $st = $statusPola[$i];

            $lomba = Lomba::create([
                'mahasiswa_id' => $mhsId,
                'dosen_id' => $dosenId,
                'nama_kompetisi' => $item['nama_kompetisi'],
                'penyelenggara' => $item['penyelenggara'],
                'tingkat' => $item['tingkat'],
                'peringkat_juara' => $item['peringkat_juara'],
                'tahun' => $item['tahun'],
            ]);

            $lomba->validasi()->create([
                'file_bukti' => 'bukti/lomba-dummy-' . ($i + 1) . '.pdf',
                'status_dosen' => $st['status'],
                'catatan_revisi' => $st['catatan'],
                'poin' => $st['poin'],
            ]);
        }
    }
}
