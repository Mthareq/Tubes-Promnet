<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DosenSeeder extends Seeder
{
    /**
     * Kata sandi demo untuk seluruh akun dosen hasil seeder.
     * Login tetap mendukung kata sandi ber-hash (lihat LoginController).
     */
    private const PASSWORD_DEFAULT = 'dosen123';

    /**
     * Sumber data: https://cs.upi.edu/v2/staf_pengajar
     *
     * `bidang` dan `mata_kuliah` dari halaman tersebut sengaja tidak
     * disimpan karena tabel `dosen` saat ini hanya memiliki kolom
     * nip, nama_lengkap, no_telepon, dan jabatan.
     *
     * `jabatan` diperkirakan dari gelar akademik (bukan data resmi situs).
     * `nip` diambil dari tautan biografi dosen bila 18 digit; untuk
     * sisanya dibuat placeholder unik agar tetap memenuhi kolom unique.
     */
    private array $daftarDosen = [
        ['nama' => 'Prof. Dr. Munir, M.IT.', 'email' => 'munir@upi.edu', 'jabatan' => 'Guru Besar'],
        ['nama' => 'Prof. Dr. H. Wawan Setiawan, M.Kom.', 'email' => 'wawans@upi.edu', 'jabatan' => 'Guru Besar'],
        ['nama' => 'Drs. H. Heri Sutarno, M.T.', 'email' => 'herisutarno@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Drs. H. Eka Fitrajaya Rahman, M.T.', 'email' => 'ekafitrajaya@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Dr. H. Enjang Ali Nurdin, M.Kom.', 'email' => 'enjang@upi.edu', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Dr. Yudi Wibisono, M.T.', 'email' => 'yudi@upi.edu', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Dr. Muhammad Nursalman, M.T.', 'email' => 'mnursalman@upi.edu', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Dr. Lala Septem Riza, M.T.', 'email' => 'lala.s.riza@upi.edu', 'nip' => '197811262008121001', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Dr. Wahyudin, M.T.', 'email' => 'wahyudin_sanusi@upi.edu', 'nip' => '197304242008121001', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Dr. Rani Megasari, M.T.', 'email' => 'megasari@upi.edu', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Dr. Asep Wahyudin, M.T.', 'email' => 'away@upi.edu', 'jabatan' => 'Lektor Kepala'],
        ['nama' => 'Rasim, M.T.', 'email' => 'rasim@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Rizky Rachman J., M.Kom.', 'email' => 'rizky_rjp@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Eddy Prasetyo Nugroho, M.T.', 'email' => 'eddypn@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Jajang Kusnendar, M.T.', 'email' => 'jkusnendar@upi.edu', 'nip' => '197506012008121001', 'jabatan' => 'Lektor'],
        ['nama' => 'Herbert Siregar, M.T.', 'email' => 'herbert@upi.edu', 'nip' => '197005022008121001', 'jabatan' => 'Lektor'],
        ['nama' => 'Rosa Ariani Sukamto, M.T.', 'email' => 'rosa.ariani@upi.edu', 'nip' => '198109182009122003', 'jabatan' => 'Lektor'],
        ['nama' => 'Budi Laksono Putro, M.T.', 'email' => 'budilp@upi.edu', 'nip' => '197607102010121002', 'jabatan' => 'Lektor'],
        ['nama' => 'Enjun Junaeti, M.Si.', 'email' => 'enjun@upi.edu', 'nip' => '198512202012122002', 'jabatan' => 'Lektor'],
        ['nama' => 'Yaya Wihardi, S.Kom., M.Kom.', 'email' => 'yayawihardi@upi.edu', 'nip' => '198903252015041001', 'jabatan' => 'Asisten Ahli'],
        ['nama' => 'Eki Nugraha, S.Pd., M.Kom.', 'email' => 'ekinugraha@upi.edu', 'jabatan' => 'Asisten Ahli'],
        ['nama' => 'Erna Piantari, S.Kom., M.T.', 'email' => 'erna.piantari@upi.edu', 'jabatan' => 'Asisten Ahli'],
        ['nama' => 'Erlangga, M.T.', 'email' => 'erlangga@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Yudi Ahmad Hambali, M.T.', 'email' => 'yudi.a.hambali@upi.edu', 'jabatan' => 'Lektor'],
        ['nama' => 'Ani Anisyah, S.Pd., M.T.', 'email' => 'anianisyah@upi.edu', 'jabatan' => 'Asisten Ahli'],
        ['nama' => 'Andini Setya Arianti, S.Ds., M.Ds', 'email' => 'andini.sa@upi.edu', 'jabatan' => 'Asisten Ahli'],
        ['nama' => "Nusuki Syari'ati Fathimah, S.Pd., M.Pd.", 'email' => 'nusuki.sf@upi.edu', 'jabatan' => 'Asisten Ahli'],
    ];

    public function run(): void
    {

        foreach ($this->daftarDosen as $i => $dosen) {
            $pengguna = Pengguna::firstOrCreate(
                ['email_institusi' => $dosen['email']],
                [
                    'username' => Str::before($dosen['email'], '@'),
                    'password' => self::PASSWORD_DEFAULT,
                    'peran' => 'dosen',
                    'status_aktif' => true,
                ]
            );

            Dosen::firstOrCreate(
                ['pengguna_id' => $pengguna->id],
                [
                    'nip' => $dosen['nip'] ?? sprintf('1985%014d', $i + 1),
                    'nama_lengkap' => $dosen['nama'],
                    'no_telepon' => null,
                    'jabatan' => $dosen['jabatan'],
                ]
            );
        }
    }
}
