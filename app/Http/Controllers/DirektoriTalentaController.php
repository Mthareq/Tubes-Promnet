<?php

namespace App\Http\Controllers;

use App\Models\DirektoriTalenta;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class DirektoriTalentaController extends Controller
{
    /**
     * Tampilkan Beranda Publik — Direktori Talenta Mahasiswa SIPKPM.
     */
    public function index(Request $request): View
    {
        $rawKeahlian = $request->query('keahlian', '');
        $selectedSkills = collect(is_array($rawKeahlian) ? $rawKeahlian : explode(',', (string) $rawKeahlian))
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->unique(fn ($s) => mb_strtolower($s))
            ->values()
            ->all();

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'angkatan' => trim((string) $request->query('angkatan', '')),
            'keahlian' => implode(',', $selectedSkills),
            'keahlian_list' => $selectedSkills,
            'kategori' => trim((string) $request->query('kategori', '')),
            'sort' => trim((string) $request->query('sort', 'poin_desc')),
        ];

        $data = [
            'stats' => [
                'total_talenta' => 0,
                'total_terverifikasi' => 0,
                'total_prestasi' => 0,
                'total_poin' => 0,
            ],
            'angkatanList' => collect(),
            'skillPopuler' => collect(),
            'talenta' => collect(),
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $hasil = DirektoriTalenta::kumpulkan($filters);
            $data['stats'] = $hasil['stats'];
            $data['angkatanList'] = $hasil['angkatanList'];
            $data['skillPopuler'] = $hasil['skillPopuler'];

            $page = max(1, (int) $request->query('page', 1));
            $perPage = 9;
            $all = $hasil['talenta'];

            $data['talenta'] = new LengthAwarePaginator(
                $all->forPage($page, $perPage)->values(),
                $all->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('publik.beranda', $data);
    }
}
