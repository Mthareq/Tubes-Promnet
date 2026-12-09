<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Pengguna;
use App\Models\Proyek;
use Illuminate\Database\Seeder;

class ProyekSeeder extends Seeder
{
    /**
     * Isi 2 data contoh Pengalaman Proyek mahasiswa.
     */
    public function run(): void
    {
        $mahasiswa = Mahasiswa::query()->first();

        if (! $mahasiswa) {
            $pengguna = Pengguna::query()->firstOrCreate(
                ['username' => '2506663'],
                [
                    'email_institusi' => 'thareqhanne@upi.edu',
                    'password' => '123456',
                    'peran' => 'mahasiswa',
                    'status_aktif' => true,
                ]
            );

            $mahasiswa = Mahasiswa::query()->create([
                'pengguna_id' => $pengguna->id,
                'nim' => '2506663',
                'nama' => 'Mohamad Thareq Hanne',
                'angkatan' => 2025,
                'bio_headline' => 'UI/UX Designer & Full-Stack Web Developer',
                'daftar_keahlian' => ['React.js', 'Tailwind CSS', 'Laravel', 'UI/UX Design'],
                'kontak' => '+62 896-0878-9829',
            ]);
        }

        $dosen = Dosen::query()->first();

        $dataProyek = [
            [
                'judul_proyek' => 'Pengembangan Platform Pembelajaran Adaptif Berbasis Web',
                'jenis' => 'penelitian',
                'peran' => 'Lead Frontend Developer',
                'durasi' => 'Sep 2026 – Des 2026 (4 Bulan)',
                'deskripsi' => 'Merancang dan membangun antarmuka dashboard adaptif berbasis komponen modular untuk mempersonalisasi latihan pemrograman mahasiswa semester awal serta menyajikan analitik progres belajar secara real-time.',
                'status_dosen' => 'disetujui',
                'poin' => 20,
                'file_bukti' => 'bukti-proyek/Surat_Tugas_Penelitian.pdf',
            ],
            [
                'judul_proyek' => 'Pelatihan Literasi Digital & Pemrograman Dasar Siswa SMA',
                'jenis' => 'pengabdian',
                'peran' => 'Instruktur & Pengembang Modul',
                'durasi' => 'Okt 2026',
                'deskripsi' => 'Menyusun modul interaktif logika pemrograman dan mendampingi 45 siswa SMA dalam praktik pembuatan halaman web statis serta keamanan digital dasar.',
                'status_dosen' => 'menunggu',
                'poin' => 0,
                'file_bukti' => 'bukti-proyek/Dokumentasi_Kegiatan.pdf',
            ],
        ];

        foreach ($dataProyek as $item) {
            $proyek = Proyek::query()->firstOrCreate(
                [
                    'mahasiswa_id' => $mahasiswa->id,
                    'judul_proyek' => $item['judul_proyek'],
                ],
                [
                    'dosen_id' => $dosen?->id,
                    'jenis' => $item['jenis'],
                    'peran' => $item['peran'],
                    'durasi' => $item['durasi'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );

            if (! $proyek->validasi) {
                $proyek->validasi()->create([
                    'file_bukti' => $item['file_bukti'],
                    'status_dosen' => $item['status_dosen'],
                    'poin' => $item['poin'],
                ]);
            }
        }
    }
}
