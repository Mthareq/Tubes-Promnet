<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Throwable;

class TentangSipkpm
{
    /**
     * Kumpulkan informasi halaman Tentang SIPKPM beserta statistik ringkas.
     */
    public static function informasi(): array
    {
        $ringkasan = [
            'mahasiswa' => 0,
            'dosen' => 0,
            'terverifikasi' => 0,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $ringkasan['mahasiswa'] = Mahasiswa::whereHas('pengguna', fn ($q) => $q->where('peran', 'mahasiswa')->where('status_aktif', true))->count();
            $ringkasan['dosen'] = Dosen::whereHas('pengguna', fn ($q) => $q->where('peran', 'dosen')->where('status_aktif', true))->count();
            $ringkasan['terverifikasi'] = Validasi::where('status_dosen', 'disetujui')->where('poin', '>', 0)->count();
        } catch (Throwable) {
            $ringkasan['dbError'] = true;
        }

        return [
            'ringkasan' => $ringkasan,
            'alur' => [
                [
                    'langkah' => '01',
                    'judul' => 'Unggah Aktivitas & Bukti',
                    'deskripsi' => 'Mahasiswa mencatat pengalaman proyek, organisasi/kepanitiaan, serta lomba & prestasi lengkap dengan dokumen pendukung dan memilih dosen validator.',
                ],
                [
                    'langkah' => '02',
                    'judul' => 'Verifikasi Dosen Pembimbing',
                    'deskripsi' => 'Dosen validator memeriksa keterlibatan mahasiswa pada proyek atau kompetisi terkait, lalu menyetujui atau memberikan catatan revisi.',
                ],
                [
                    'langkah' => '03',
                    'judul' => 'Pengesahan Prodi & Lencana Publik',
                    'deskripsi' => 'Admin Prodi mengesahkan dokumen administratif, menetapkan bobot poin keaktifan, dan menerbitkan lencana Verified pada profil publik.',
                ],
            ],
            'peran' => [
                [
                    'nama' => 'Mahasiswa',
                    'tag' => 'Pemilik Portofolio',
                    'deskripsi' => 'Membangun profil publik, mengelola keahlian (skills), mengunggah proyek, organisasi, lomba, serta memantau status validasi & revisi.',
                ],
                [
                    'nama' => 'Dosen Validator',
                    'tag' => 'Penjamin Kredibilitas',
                    'deskripsi' => 'Meninjau pengajuan proyek & prestasi mahasiswa bimbingan, menyetujui klaim yang sah, atau mengirim catatan revisi.',
                ],
                [
                    'nama' => 'Admin Prodi',
                    'tag' => 'Pengelola & Pengesah',
                    'deskripsi' => 'Mengelola akun & master data, mengesahkan dokumen administratif, menetapkan poin keaktifan, dan mengunduh laporan akreditasi prodi.',
                ],
                [
                    'nama' => 'Guest & Mitra',
                    'tag' => 'Akses Publik',
                    'deskripsi' => 'Masyarakat umum, perekrut, dan mitra industri dapat menjelajahi direktori talenta dan portofolio terverifikasi tanpa login.',
                ],
            ],
            'pedoman' => Validasi::pedomanBobotPoin(),
        ];
    }
}
