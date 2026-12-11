<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ProfilDosenController extends Controller
{
    /**
     * Tampilkan halaman Pengaturan Profil Dosen Validator.
     */
    public function index(): View
    {
        $user = Auth::user();

        $data = [
            'dosen' => null,
            'nama' => $user?->username ?? 'Dosen Validator',
            'nip' => '-',
            'jabatan' => '',
            'no_telepon' => '',
            'email' => $user?->email_institusi ?? '-',
            'username' => $user?->username ?? '-',
            'tervalidasi' => 0,
            'menunggu' => 0,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $dosen = Dosen::query()
                ->with(['pengguna', 'proyek.validasi', 'lomba.validasi'])
                ->where('pengguna_id', Auth::id())
                ->first();

            if ($dosen) {
                $ringkasan = $dosen->ringkasanValidasi();

                $data['dosen'] = $dosen;
                $data['nama'] = $dosen->nama_lengkap ?: $data['nama'];
                $data['nip'] = $dosen->nip ?: '-';
                $data['jabatan'] = (string) ($dosen->jabatan ?? '');
                $data['no_telepon'] = (string) ($dosen->no_telepon ?? '');
                $data['email'] = $dosen->pengguna?->email_institusi ?? $data['email'];
                $data['username'] = $dosen->pengguna?->username ?? $data['username'];
                $data['tervalidasi'] = $ringkasan['tervalidasi'];
                $data['menunggu'] = $ringkasan['menunggu'];
            }
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('dosen.profil.edit', $data);
    }

    /**
     * Simpan perubahan profil dosen validator.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $dosen = Dosen::query()->where('pengguna_id', $user->id)->first();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'nip' => ['required', 'string', 'max:30', Rule::unique('dosen', 'nip')->ignore($dosen?->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email_institusi' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email_institusi')->ignore($user->id)],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah digunakan dosen lain.',
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.unique' => 'Email institusi sudah terdaftar.',
        ]);

        DB::transaction(function () use ($validated, $user, $dosen): void {
            $user->update([
                'email_institusi' => $validated['email_institusi'],
            ]);

            if ($dosen) {
                $dosen->update([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'nip' => $validated['nip'],
                    'jabatan' => $validated['jabatan'] ?? null,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                ]);
            } else {
                Dosen::create([
                    'pengguna_id' => $user->id,
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'nip' => $validated['nip'],
                    'jabatan' => $validated['jabatan'] ?? null,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('dosen.profil')
            ->with('status', 'Profil dosen validator berhasil diperbarui.');
    }
}
