<?php

namespace App\Http\Controllers;

use App\Models\ProfilPublikMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProfilPublikController extends Controller
{
    /**
     * Tampilkan halaman publik Profil & Portofolio Mahasiswa.
     */
    public function show(Request $request): View
    {
        $nim = trim((string) $request->query('nim', ''));

        $data = [
            'found' => false,
            'mahasiswa' => null,
            'skills' => [],
            'proyek' => collect(),
            'organisasi' => collect(),
            'lomba' => collect(),
            'total_poin' => 0,
            'total_terverifikasi' => 0,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();
            $hasil = ProfilPublikMahasiswa::muat($nim);
            $data = array_merge($data, $hasil);
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('publik.profil-mahasiswa', $data);
    }
}
