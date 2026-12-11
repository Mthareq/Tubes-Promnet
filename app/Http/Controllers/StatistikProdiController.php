<?php

namespace App\Http\Controllers;

use App\Models\StatistikProdi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class StatistikProdiController extends Controller
{
    /**
     * Tampilkan halaman publik Statistik & Capaian Program Studi.
     */
    public function index(Request $request): View
    {
        $periode = in_array($request->query('periode'), ['semua', '2026', '2025'], true)
            ? (string) $request->query('periode')
            : 'semua';

        $data = [
            'periode' => $periode,
            'stats' => [
                'total_capaian' => 0,
                'partisipasi_persen' => 0.0,
                'mahasiswa_aktif' => 0,
                'mahasiswa_berkontribusi' => 0,
                'total_lomba' => 0,
                'prestasi_nas_int' => 0,
                'total_proyek' => 0,
                'total_dosen' => 0,
            ],
            'chartAngkatan' => collect(),
            'tingkatCounts' => [
                'internasional' => 0,
                'nasional' => 0,
                'regional' => 0,
                'lokal' => 0,
            ],
            'topSkills' => collect(),
            'sebaranOrg' => [
                'kemakom' => 0,
                'ukm' => 0,
                'kepanitiaan' => 0,
                'eksternal' => 0,
            ],
            'terbaru' => collect(),
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $hasil = StatistikProdi::kumpulkan(['periode' => $periode]);
            $data = array_merge($data, $hasil);
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('publik.statistik', $data);
    }
}
