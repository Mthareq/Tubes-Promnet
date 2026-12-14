<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ProfilMahasiswaController extends Controller
{
    /**
     * Tampilkan halaman Pengaturan Profil Publik & Keahlian Mahasiswa.
     */
    public function index(): View
    {
        $data = [
            'mahasiswa' => null,
            'nama' => Auth::user()?->username ?? 'Mahasiswa',
            'nim' => '-',
            'angkatan' => '-',
            'email' => Auth::user()?->email_institusi ?? '-',
            'headline' => '',
            'kontak' => '',
            'skills' => [],
            'fotoProfilUrl' => null,
            'bannerProfilUrl' => null,
            'terverifikasi' => 0,
            'totalPoin' => 0,
            'rekomendasiSkills' => ['Figma', 'Laravel', 'Data Analysis', 'Machine Learning', 'React.js', 'UI/UX Design', 'Python'],
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $mhs = Mahasiswa::query()
                ->with(['pengguna', 'proyek.validasi', 'organisasi.validasi', 'lomba.validasi'])
                ->where('pengguna_id', Auth::id())
                ->first();

            if ($mhs) {
                $ringkasan = $mhs->ringkasanValidasi();
                $skills = is_array($mhs->daftar_keahlian) ? $mhs->daftar_keahlian : [];

                $data['mahasiswa'] = $mhs;
                $data['nama'] = $mhs->nama ?: $data['nama'];
                $data['nim'] = $mhs->nim ?: '-';
                $data['angkatan'] = $mhs->angkatan ?: '-';
                $data['email'] = $mhs->pengguna?->email_institusi ?? $data['email'];
                $data['headline'] = (string) ($mhs->bio_headline ?? '');
                $data['kontak'] = (string) ($mhs->kontak ?? '');
                $data['skills'] = $skills;
                $data['fotoProfilUrl'] = $mhs->fotoProfilUrl();
                $data['bannerProfilUrl'] = $mhs->bannerProfilUrl();
                $data['terverifikasi'] = $ringkasan['terverifikasi'];
                $data['totalPoin'] = $ringkasan['poin'];
            }
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('mahasiswa.profil.index', $data);
    }

    /**
     * Simpan perubahan profil publik dan daftar keahlian mahasiswa.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bio_headline' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:50'],
            'keahlian_csv' => ['nullable', 'string', 'max:1000'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_foto_profil' => ['nullable', 'boolean'],
            'hapus_banner_profil' => ['nullable', 'boolean'],
        ]);

        $mhs = Mahasiswa::query()
            ->where('pengguna_id', Auth::id())
            ->first();

        if (! $mhs) {
            return back()->withErrors(['profil' => 'Data profil mahasiswa tidak ditemukan.']);
        }

        $skills = collect(explode(',', (string) ($validated['keahlian_csv'] ?? '')))
            ->map(fn (string $s) => trim($s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $fotoPath = $mhs->foto_profil;
        if ($request->boolean('hapus_foto_profil') && $fotoPath) {
            Storage::disk('public')->delete($fotoPath);
            $fotoPath = null;
        }
        if ($request->hasFile('foto_profil')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto_profil')->store('mahasiswa/foto', 'public');
        }

        $bannerPath = $mhs->banner_profil;
        if ($request->boolean('hapus_banner_profil') && $bannerPath) {
            Storage::disk('public')->delete($bannerPath);
            $bannerPath = null;
        }
        if ($request->hasFile('banner_profil')) {
            if ($bannerPath) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $request->file('banner_profil')->store('mahasiswa/banner', 'public');
        }

        $mhs->update([
            'bio_headline' => $validated['bio_headline'] ?? null,
            'kontak' => $validated['kontak'] ?? null,
            'daftar_keahlian' => $skills,
            'foto_profil' => $fotoPath,
            'banner_profil' => $bannerPath,
        ]);

        return redirect()
            ->route('mahasiswa.profil')
            ->with('status', 'Profil publik dan keahlian berhasil diperbarui.');
    }
}
