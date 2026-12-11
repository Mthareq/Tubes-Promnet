<?php

namespace App\Http\Controllers;

use App\Models\TentangSipkpm;
use Illuminate\View\View;

class TentangController extends Controller
{
    /**
     * Tampilkan halaman publik Tentang SIPKPM.
     */
    public function index(): View
    {
        $data = TentangSipkpm::informasi();

        return view('publik.tentang', $data);
    }
}
