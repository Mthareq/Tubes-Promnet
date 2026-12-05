<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminDashboardViewTest extends TestCase
{
    public function test_chart_styles_render_as_valid_css(): void
    {
        Auth::setUser(new User(['peran' => 'admin']));

        $html = view('admin.dashboard', [
            'totalMahasiswa' => 3,
            'totalDosen' => 2,
            'angkatanAktif' => 1,
            'menungguAdmin' => 0,
            'terverifikasi' => 4,
            'chart' => collect([[
                'tahun' => 2025,
                'proyek' => 2,
                'organisasi' => 1,
                'lomba' => 1,
                'total' => 4,
            ]]),
            'angkatan' => collect([2025]),
            'distribusi' => collect(['proyek' => 2, 'organisasi' => 1, 'lomba' => 1]),
            'totalAktivitas' => 4,
            'antrean' => new LengthAwarePaginator([], 0, 10),
            'filters' => ['kategori' => '', 'q' => ''],
            'dbError' => false,
        ])->render();

        $this->assertStringContainsString('style="height: 50%;"', $html);
        $this->assertStringContainsString(
            'style="background: conic-gradient(#22668D 0% 50%, #8ECDDD 50% 75%, #FFCC70 75% 100%);"',
            $html
        );
    }
}
