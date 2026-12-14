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

class PilkomCSeeder extends Seeder
{
    /**
     * Seed 39 data mahasiswa Pilkom C (angkatan 2025) beserta proyek, prestasi, dan organisasi.
     */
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

        
        $daftarMahasiswa = [
            ['nama' => 'Adzka Dzikra Fahma', 'nim' => '2506533', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ADZKA.jpg'],
            ['nama' => 'Aisya Shafa Fahira', 'nim' => '2506419', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SHAFA.jpg'],
            ['nama' => 'Amelia Ananda Tirtaputri', 'nim' => '2510502', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/AMELIA.jpg'],
            ['nama' => 'Ananda Dhea Puspita', 'nim' => '2505674', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ANANDA DHEA.jpg'],
            ['nama' => 'Angga Rendy Destara', 'nim' => '2511049', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ANGGA.jpg'],
            ['nama' => 'Azmi Triani Putri', 'nim' => '2506473', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/AZMI.jpg'],
            ['nama' => 'Dhafin Ziyan Ramadhan', 'nim' => '2505613', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/DHAFIN.jpg'],
            ['nama' => 'Disti Nurapriliani', 'nim' => '2505643', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/DISTI.jpg'],
            ['nama' => 'Fathia Rachma Dhiny', 'nim' => '2506634', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/FATHIA.jpg'],
            ['nama' => 'Fatihah Az Zahra El Fahmy', 'nim' => '2506459', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/FATIHAH.png'],
            ['nama' => 'Fery Harmawan', 'nim' => '2505619', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/FERY.jpg'],
            ['nama' => 'Galih Stiawan', 'nim' => '2510029', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/GALIH.png'],
            ['nama' => 'Jamilah Nur Zamzam', 'nim' => '2505668', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/JAMILAH.jpg'],
            ['nama' => 'Khansa Lathifah Audrya', 'nim' => '2505578', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/KHANSA.jpg'],
            ['nama' => 'Mentari Febriani Saputri', 'nim' => '2507111', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/MENTARI.png'],
            ['nama' => 'Mohamad Thareq Hanne', 'nim' => '2506663', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/THAREQ.jpg'],
            ['nama' => 'Muhamad Zaldi Nugraha', 'nim' => '2505661', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ZALDI.jpg'],
            ['nama' => 'Muhammad Firdaus', 'nim' => '2511615', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/FIRDAUS.png'],
            ['nama' => 'Muhammad Hasyim Hibban', 'nim' => '2505617', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/HIBBAN.png'],
            ['nama' => 'Muhammad Yaritsunal Firdaus', 'nim' => '2512437', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/YARITSUNAL.png'],
            ['nama' => 'Muhammad Zahwan Sidqi', 'nim' => '2506630', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ZAHWAN.png'],
            ['nama' => 'Muhamad Nazriel Purkon', 'nim' => '2510755', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/NAZRIEL.jpg'],
            ['nama' => 'Nadia Putry Andita', 'nim' => '2505591', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/NADIA.png'],
            ['nama' => 'Nazhira Nurfatriyah', 'nim' => '2511641', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/NAZHIRA.png'],
            ['nama' => 'Nisa Agustin', 'nim' => '2505580', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/NISA.png'],
            ['nama' => 'Rafli Abadissalam', 'nim' => '2511074', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/RAFLI.png'],
            ['nama' => 'Rayhan Ilham Rabbani', 'nim' => '2505584', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/RAYHAN.png'],
            ['nama' => 'Revaldy Dearly Zaliandy', 'nim' => '2511035', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/REVALDY.png'],
            ['nama' => 'Ridwan Nur Zidan', 'nim' => '2505635', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/RIDWAN.png'],
            ['nama' => 'Salma Nabila', 'nim' => '2509514', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SALMA.png'],
            ['nama' => 'Salsabila', 'nim' => '2505598', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SALSABILA.png'],
            ['nama' => 'Salwa Fadilah Subagja', 'nim' => '2511143', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SALWA.png'],
            ['nama' => 'Sheila Nur Ashariyani', 'nim' => '2505583', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SHEILA.png'],
            ['nama' => 'Shohibul Ulum', 'nim' => '2511420', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ULUM.png'],
            ['nama' => 'Suhaa Athifa Khairiyah', 'nim' => '2507038', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SUHAA.png'],
            ['nama' => 'Syakira Azzahra Syihabudin', 'nim' => '2510827', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SYAKIRA.jpg'],
            ['nama' => 'Sylvia Amanda Salsabila', 'nim' => '2505636', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/SYLVIA.jpg'],
            ['nama' => 'Tuska Pratama', 'nim' => '2511362', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/TUSKA.png'],
            ['nama' => 'Zulfan Luthfiansyah Alparizi', 'nim' => '2507149', 'angkatan' => 2025, 'foto' => 'mahasiswa/foto/ZULFAN.png'],
        ];

        $bioPool = [
            'Fullstack Web Developer & Laravel Enthusiast',
            'UI/UX Designer & Educational Media Creator',
            'Machine Learning & Data Science Student',
            'Mobile App Developer (Flutter & Kotlin)',
            'Frontend Engineer & Interactive Web Developer',
            'Backend Developer & Cloud Computing Explorer',
            'Cyber Security & Competitive Programming Learner',
            'EdTech Researcher & Gamification Enthusiast',
        ];

        $skillPool = [
            'Laravel', 'React', 'TypeScript', 'Vue.js', 'Tailwind CSS',
            'Python', 'Machine Learning', 'Data Science & AI', 'UI/UX Design',
            'Figma', 'Flutter', 'MySQL', 'PostgreSQL', 'Node.js',
            'Public Speaking', 'Pendidikan Teknologi', 'Git', 'REST API',
        ];

        $proyekPool = [
            ['judul' => 'Media Pembelajaran Interaktif Berbasis Web', 'jenis' => 'mandiri', 'peran' => 'Frontend & UI/UX Designer', 'durasi' => '3 Bulan', 'deskripsi' => 'Platform pembelajaran interaktif untuk mendukung pemahaman konsep algoritma dasar.'],
            ['judul' => 'Sistem Manajemen Tugas & Portofolio Kelas', 'jenis' => 'penelitian', 'peran' => 'Fullstack Developer', 'durasi' => '4 Bulan', 'deskripsi' => 'Aplikasi web pencatatan tugas, proyek kolaboratif, dan rekam prestasi mahasiswa.'],
            ['judul' => 'Digitalisasi Perpustakaan Sekolah Mitra UPI', 'jenis' => 'pengabdian', 'peran' => 'Backend Developer', 'durasi' => '3 Bulan', 'deskripsi' => 'Sistem peminjaman buku dan katalog digital berbasis Laravel & MySQL.'],
            ['judul' => 'Analisis Minat Belajar Mahasiswa Menggunakan Python', 'jenis' => 'penelitian', 'peran' => 'Data Analyst', 'durasi' => '4 Bulan', 'deskripsi' => 'Pengolahan data survei dan visualisasi pola belajar mahasiswa.'],
            ['judul' => 'Aplikasi Mobile Kuis Edukatif Pemrograman', 'jenis' => 'mandiri', 'peran' => 'Mobile Developer', 'durasi' => '2 Bulan', 'deskripsi' => 'Aplikasi Flutter dengan fitur latihan soal dan papan peringkat kelas.'],
            ['judul' => 'Workshop Desain Grafis & UI/UX untuk Pelajar', 'jenis' => 'pengabdian', 'peran' => 'Instruktur & Fasilitator', 'durasi' => '1 Bulan', 'deskripsi' => 'Pelatihan dasar desain antarmuka aplikasi menggunakan Figma.'],
            ['judul' => 'Portal Informasi Kegiatan Kemahasiswaan Ilkom', 'jenis' => 'mandiri', 'peran' => 'Web Developer', 'durasi' => '3 Bulan', 'deskripsi' => 'Portal pengumuman lomba, beasiswa, dan jadwal acara himpunan.'],
            ['judul' => 'Sistem Rekomendasi Sumber Belajar Adaptif', 'jenis' => 'penelitian', 'peran' => 'ML Engineer', 'durasi' => '5 Bulan', 'deskripsi' => 'Pemodelan rekomendasi materi belajar sesuai tingkat pemahaman siswa.'],
        ];

        $organisasiPool = [
            ['nama' => 'Keluarga Mahasiswa Ilmu Komputer (Kemakom)', 'jabatan' => 'Staf Divisi Riset & Teknologi', 'periode' => '2025/2026', 'kontribusi' => 'Mengelola klinik coding dan pendampingan lomba mahasiswa.'],
            ['nama' => 'BEM FPMIPA UPI', 'jabatan' => 'Anggota Bidang Pengembangan SDM', 'periode' => '2025/2026', 'kontribusi' => 'Menyusun agenda pelatihan kepemimpinan dan soft skill mahasiswa.'],
            ['nama' => 'Dinamik (Dies Natalis Ilmu Komputer)', 'jabatan' => 'Panitia Divisi Acara', 'periode' => '2025', 'kontribusi' => 'Mengkoordinasikan lomba pemrograman dan UI/UX tingkat nasional.'],
            ['nama' => 'Google Developer Student Clubs (GDSC) UPI', 'jabatan' => 'Anggota Aktif Web & Cloud', 'periode' => '2025/2026', 'kontribusi' => 'Mengikuti dan membantu penyelenggaraan study jam pengembangan web.'],
            ['nama' => 'UKM Pengembangan Penalaran & Riset UPI', 'jabatan' => 'Anggota Kajian Ilmiah', 'periode' => '2025/2026', 'kontribusi' => 'Menyusun gagasan proposal riset dan Program Kreativitas Mahasiswa.'],
            ['nama' => 'Panitia Masa Orientasi Mahasiswa Baru Pilkom', 'jabatan' => 'Staf Divisi Publikasi & Dokumentasi', 'periode' => '2025', 'kontribusi' => 'Memproduksi konten publikasi dan dokumentasi acara.'],
        ];

        $lombaPool = [
            ['nama' => 'GEMASTIK — Divisi Pengembangan Perangkat Lunak', 'penyelenggara' => 'Puspresnas Kemendikbudristek', 'tingkat' => 'nasional', 'juara' => 'Finalis Nasional'],
            ['nama' => 'Bandung EdTech Hackathon', 'penyelenggara' => 'Dinas Pendidikan Jawa Barat', 'tingkat' => 'regional', 'juara' => 'Juara 1'],
            ['nama' => 'ASEAN Student Innovation Challenge', 'penyelenggara' => 'ASEAN University Network', 'tingkat' => 'internasional', 'juara' => 'Semifinalis'],
            ['nama' => 'Lomba UI/UX Design Dinamik', 'penyelenggara' => 'Kemakom UPI', 'tingkat' => 'nasional', 'juara' => 'Juara 2'],
            ['nama' => 'Kompetisi Karya Tulis Ilmiah Mahasiswa', 'penyelenggara' => 'Universitas Pendidikan Indonesia', 'tingkat' => 'lokal', 'juara' => 'Juara 1'],
            ['nama' => 'Data Science & AI Challenge Jabar', 'penyelenggara' => 'Diskominfo Jawa Barat', 'tingkat' => 'regional', 'juara' => 'Juara 3'],
        ];

        $catatanRevisiPool = [
            'Lampirkan sertifikat atau surat keterangan resmi yang ditandatangani.',
            'Perjelas rincian peran dan tanggal pelaksanaan pada dokumen bukti.',
            'Unggah file bukti dengan resolusi yang lebih jelas agar dapat diverifikasi.',
        ];

        // Buat 5 slot status (2 proyek, 1 lomba, 2 organisasi) dengan total poin per mahasiswa > 70 dan < 100 (71–99)
        $bagiPoin = function (int $jumlahDisetujui, int $targetTotal): array {
            $hasil = [];
            $sisa = $targetTotal;
            for ($i = 0; $i < $jumlahDisetujui; $i++) {
                $sisaSlot = $jumlahDisetujui - $i - 1;
                if ($sisaSlot === 0) {
                    $hasil[] = $sisa;
                } else {
                    $min = max(1, (int) floor($sisa / ($sisaSlot + 1)) - 5);
                    $max = max($min, $sisa - $sisaSlot);
                    $nilai = rand($min, min($max, (int) ceil($sisa / 2) + 5));
                    $hasil[] = $nilai;
                    $sisa -= $nilai;
                }
            }

            return $hasil;
        };

        $buatRencanaStatus = function () use ($catatanRevisiPool, $bagiPoin): array {
            $statuses = [];
            for ($i = 0; $i < 5; $i++) {
                $statuses[] = ['disetujui', 'menunggu', 'revisi'][array_rand(['disetujui', 'menunggu', 'revisi'])];
            }
            if (! in_array('disetujui', $statuses, true)) {
                $statuses[array_rand($statuses)] = 'disetujui';
            }

            $poinPerDisetujui = $bagiPoin(
                count(array_filter($statuses, fn ($s) => $s === 'disetujui')),
                rand(71, 99)
            );
            $idxPoin = 0;

            return array_map(function (string $status) use ($catatanRevisiPool, $poinPerDisetujui, &$idxPoin): array {
                return match ($status) {
                    'disetujui' => ['status' => 'disetujui', 'poin' => $poinPerDisetujui[$idxPoin++], 'catatan' => null],
                    'revisi' => ['status' => 'revisi', 'poin' => 0, 'catatan' => $catatanRevisiPool[array_rand($catatanRevisiPool)]],
                    default => ['status' => 'menunggu', 'poin' => 0, 'catatan' => null],
                };
            }, $statuses);
        };

        foreach ($daftarMahasiswa as $row) {
            $emailBase = Str::slug($row['nama'], '.');
            $email = $emailBase . '@upi.edu';
            $username = Str::limit(Str::slug($row['nama'], '_'), 45, '');

            if (Pengguna::where('email_institusi', $email)->where('username', '!=', $username)->exists()) {
                $email = $emailBase . '.' . $row['nim'] . '@upi.edu';
            }

            if (Pengguna::where('username', $username)->where('email_institusi', '!=', $email)->exists()) {
                $username = Str::limit($username, 35, '') . '_' . $row['nim'];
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
                    'bio_headline' => $bioPool[array_rand($bioPool)],
                    'daftar_keahlian' => $skills,
                    'kontak' => $kontak,
                    'foto_profil' => $row['foto'],
                ]
            );

            if (! $mhs->wasRecentlyCreated) {
                $mhs->update(['foto_profil' => $row['foto']]);

                $validasis = collect()
                    ->merge($mhs->proyek()->with('validasi')->get()->pluck('validasi'))
                    ->merge($mhs->lomba()->with('validasi')->get()->pluck('validasi'))
                    ->merge($mhs->organisasi()->with('validasi')->get()->pluck('validasi'))
                    ->filter();

                $disetujui = $validasis->filter(fn ($v) => $v->status_dosen === 'disetujui')->values();
                if ($disetujui->isEmpty() && $validasis->isNotEmpty()) {
                    $first = $validasis->first();
                    $first->update(['status_dosen' => 'disetujui', 'catatan_revisi' => null]);
                    $disetujui = collect([$first]);
                }

                $poinBaru = $bagiPoin($disetujui->count(), rand(71, 99));
                foreach ($disetujui as $i => $val) {
                    $val->update(['poin' => $poinBaru[$i]]);
                }

                continue;
            }

            $rencana = $buatRencanaStatus();

            // 2 Pengalaman Proyek (status random, total poin mahasiswa 71–99)
            $proyekKeys = (array) array_rand($proyekPool, 2);
            foreach ($proyekKeys as $pIdx => $pk) {
                $pItem = $proyekPool[$pk];
                $st = $rencana[$pIdx];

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

            // 1 Prestasi / Lomba (status random, total poin mahasiswa 71–99)
            $lItem = $lombaPool[array_rand($lombaPool)];
            $stLomba = $rencana[2];

            $lomba = Lomba::create([
                'mahasiswa_id' => $mhs->id,
                'dosen_id' => $dosenIds[array_rand($dosenIds)],
                'nama_kompetisi' => $lItem['nama'],
                'penyelenggara' => $lItem['penyelenggara'],
                'tingkat' => $lItem['tingkat'],
                'peringkat_juara' => $lItem['juara'],
                'tahun' => rand(2025, 2026),
            ]);

            $lomba->validasi()->create([
                'file_bukti' => 'bukti/lomba-' . $row['nim'] . '.pdf',
                'status_dosen' => $stLomba['status'],
                'catatan_revisi' => $stLomba['catatan'],
                'poin' => $stLomba['poin'],
            ]);

            // 2 Pengalaman Organisasi (status random, total poin mahasiswa 71–99)
            $orgKeys = (array) array_rand($organisasiPool, 2);
            foreach ($orgKeys as $oIdx => $ok) {
                $oItem = $organisasiPool[$ok];
                $stOrg = $rencana[3 + $oIdx];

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
