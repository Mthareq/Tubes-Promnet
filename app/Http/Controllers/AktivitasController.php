<?php

namespace App\Http\Controllers;

use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Proyek;
use App\Models\Validasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Menyimpan aktivitas portofolio mahasiswa (Proyek / Organisasi / Lomba)
 * beserta dokumen bukti dan record validasi awal.
 */
class AktivitasController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => ['required', 'in:proyek,organisasi,lomba'],
            'judul' => ['required', 'string', 'max:200'],
            'sub_kategori' => ['nullable', 'string', 'max:50'],
            'peran' => ['required', 'string', 'max:100'],
            'periode_mulai' => ['required', 'string', 'max:50'],
            'periode_selesai' => ['nullable', 'string', 'max:50'],
            'berlangsung' => ['nullable', 'boolean'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
            'mandiri' => ['nullable', 'boolean'],
            'deskripsi' => ['nullable', 'string', 'max:400'],
            'file_bukti' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'kategori.required' => 'Pilih kategori aktivitas terlebih dahulu.',
            'judul.required' => 'Judul proyek/kegiatan wajib diisi.',
            'peran.required' => 'Peran / posisi wajib diisi.',
            'periode_mulai.required' => 'Periode mulai wajib diisi.',
            'file_bukti.required' => 'Dokumen bukti wajib diunggah.',
            'file_bukti.mimes' => 'Bukti harus berformat PDF, JPG, atau PNG.',
            'file_bukti.max' => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $user = Auth::user();
        $mahasiswa = Mahasiswa::query()->firstOrCreate(
            ['pengguna_id' => $user->id],
            [
                'nim' => $user->username ?: 'MHS-'.$user->id,
                'nama' => $user->username ?: 'Mahasiswa',
                'angkatan' => (int) date('Y'),
            ]
        );

        $berlangsung = $request->boolean('berlangsung');
        $mandiri = $request->boolean('mandiri');
        $periodeAkhir = $berlangsung ? 'Sekarang' : ($validated['periode_selesai'] ?? '-');
        $periode = trim($validated['periode_mulai'].' – '.$periodeAkhir);
        $dosenId = $mandiri ? null : ($validated['dosen_id'] ?? null);
        $deskripsi = $validated['deskripsi'] ?? '';

        $kategori = $validated['kategori'];
        $modelClass = null;
        $aktivitas = null;

        if ($kategori === 'proyek') {
            $jenis = in_array($validated['sub_kategori'] ?? '', ['penelitian', 'pengabdian', 'mandiri'], true)
                ? $validated['sub_kategori']
                : 'penelitian';

            $modelClass = Proyek::class;
            $aktivitas = Proyek::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $dosenId,
                'judul_proyek' => $validated['judul'],
                'jenis' => $jenis,
                'peran' => $validated['peran'],
                'deskripsi' => $deskripsi,
                'durasi' => $periode,
            ]);
        } elseif ($kategori === 'organisasi') {
            $sub = $validated['sub_kategori'] ?? '-';
            $catatan = $deskripsi !== '' ? "Kategori: {$sub}\n{$deskripsi}" : "Kategori: {$sub}";

            $modelClass = Organisasi::class;
            $aktivitas = Organisasi::create([
                'mahasiswa_id' => $mahasiswa->id,
                'nama_organisasi' => $validated['judul'],
                'jabatan' => $validated['peran'],
                'rincian_kontribusi' => $catatan,
                'periode' => $periode,
            ]);
        } else {
            $tahun = now()->year;
            if (preg_match('/(19|20)\d{2}/', $validated['periode_mulai'], $cocok)) {
                $tahun = (int) $cocok[0];
            }

            $modelClass = Lomba::class;
            $aktivitas = Lomba::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $dosenId,
                'nama_kompetisi' => $validated['judul'],
                'penyelenggara' => $deskripsi !== '' ? $deskripsi : '-',
                'tingkat' => 'nasional',
                'peringkat_juara' => $validated['peran'],
                'tahun' => $tahun,
            ]);
        }

        $path = $request->file('file_bukti')->store('bukti', 'public');

        Validasi::create([
            'validatable_type' => $modelClass,
            'validatable_id' => $aktivitas->id,
            'file_bukti' => $path,
            'status_dosen' => $dosenId ? 'menunggu' : 'disetujui',
            'catatan_revisi' => $dosenId
                ? null
                : 'Aktivitas mandiri — menunggu pengesahan Admin Prodi.',
            'poin' => 0,
        ]);

        return redirect()->route('mahasiswa.dashboard')->with(
            'status',
            'Aktivitas berhasil disimpan dan diajukan untuk validasi.'
        );
    }
}
