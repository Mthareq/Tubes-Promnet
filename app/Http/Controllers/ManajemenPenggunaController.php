<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ManajemenPenggunaController extends Controller
{
    /**
     * Tampilkan daftar akun pengguna dan hak akses (RBAC).
     */
    public function index(Request $request): View
    {
        $filters = [
            'peran' => in_array($request->query('peran'), ['mahasiswa', 'dosen', 'admin'], true)
                ? (string) $request->query('peran')
                : 'semua',
            'q' => trim((string) $request->query('q', '')),
            'status' => trim((string) $request->query('status', '')),
            'sort' => trim((string) $request->query('sort', 'terbaru')),
        ];

        $data = [
            'pengguna' => collect(),
            'counts' => [
                'semua' => 0,
                'mahasiswa' => 0,
                'dosen' => 0,
                'admin' => 0,
            ],
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $data['counts'] = [
                'semua' => Pengguna::count(),
                'mahasiswa' => Pengguna::where('peran', 'mahasiswa')->count(),
                'dosen' => Pengguna::where('peran', 'dosen')->count(),
                'admin' => Pengguna::where('peran', 'admin')->count(),
            ];

            $query = Pengguna::query()->with(['mahasiswa', 'dosen']);

            if ($filters['peran'] !== 'semua') {
                $query->where('peran', $filters['peran']);
            }

            if ($filters['status'] === 'aktif') {
                $query->where('status_aktif', true);
            } elseif ($filters['status'] === 'nonaktif') {
                $query->where('status_aktif', false);
            }

            if ($filters['q'] !== '') {
                $q = $filters['q'];
                $query->where(function ($sub) use ($q): void {
                    $sub->where('username', 'like', "%{$q}%")
                        ->orWhere('email_institusi', 'like', "%{$q}%")
                        ->orWhereHas('mahasiswa', function ($m) use ($q): void {
                            $m->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%");
                        })
                        ->orWhereHas('dosen', function ($d) use ($q): void {
                            $d->where('nama_lengkap', 'like', "%{$q}%")->orWhere('nip', 'like', "%{$q}%");
                        });
                });
            }

            match ($filters['sort']) {
                'username_asc' => $query->orderBy('username'),
                'peran' => $query->orderBy('peran')->orderBy('username'),
                default => $query->orderByDesc('updated_at'),
            };

            $data['pengguna'] = $query->paginate(10)->withQueryString();
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('admin.manajemen-pengguna.index', $data);
    }

    /**
     * Tampilkan form tambah akun pengguna baru.
     */
    public function create(): View
    {
        return view('admin.manajemen-pengguna.create');
    }

    /**
     * Simpan akun pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'email_institusi' => ['required', 'email', 'max:100', 'unique:pengguna,email_institusi'],
            'password' => ['required', 'string', 'min:4', 'max:255'],
            'peran' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.unique' => 'Email institusi sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        Pengguna::create([
            'username' => $validated['username'],
            'email_institusi' => $validated['email_institusi'],
            'password' => $validated['password'],
            'peran' => $validated['peran'],
            'status_aktif' => $request->boolean('status_aktif', true),
        ]);

        return redirect()
            ->route('admin.pengguna')
            ->with('status', 'Akun pengguna @'.$validated['username'].' berhasil dibuat.');
    }

    /**
     * Tampilkan form edit akun & hak akses pengguna.
     */
    public function edit(Pengguna $pengguna): View
    {
        $pengguna->load(['mahasiswa', 'dosen']);

        return view('admin.manajemen-pengguna.edit', compact('pengguna'));
    }

    /**
     * Perbarui data akun & hak akses pengguna.
     */
    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('pengguna', 'username')->ignore($pengguna->id)],
            'email_institusi' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email_institusi')->ignore($pengguna->id)],
            'peran' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'password' => ['nullable', 'string', 'min:4', 'max:255'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'username' => $validated['username'],
            'email_institusi' => $validated['email_institusi'],
            'peran' => $validated['peran'],
            'status_aktif' => $request->boolean('status_aktif'),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $pengguna->update($payload);

        return redirect()
            ->route('admin.pengguna')
            ->with('status', 'Akun @'.$pengguna->username.' berhasil diperbarui.');
    }

    /**
     * Reset kata sandi pengguna ke kata sandi baru atau default.
     */
    public function resetPassword(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'password_baru' => ['nullable', 'string', 'min:4', 'max:255'],
        ]);

        $passwordBaru = ! empty($validated['password_baru']) ? $validated['password_baru'] : 'sipkpm123';
        $pengguna->update(['password' => $passwordBaru]);

        return redirect()
            ->route('admin.pengguna')
            ->with('status', "Kata sandi akun @{$pengguna->username} berhasil direset menjadi: {$passwordBaru}");
    }

    /**
     * Aktifkan atau nonaktifkan akun pengguna.
     */
    public function toggleStatus(Pengguna $pengguna): RedirectResponse
    {
        if (Auth::id() === $pengguna->id && $pengguna->status_aktif) {
            return back()->with('status', 'Tidak dapat menonaktifkan akun yang sedang Anda gunakan.');
        }

        $pengguna->update([
            'status_aktif' => ! $pengguna->status_aktif,
        ]);

        $label = $pengguna->status_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.pengguna')
            ->with('status', "Akun @{$pengguna->username} berhasil {$label}.");
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy(Pengguna $pengguna): RedirectResponse
    {
        if (Auth::id() === $pengguna->id) {
            return back()->with('status', 'Tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        $username = $pengguna->username;
        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna')
            ->with('status', "Akun @{$username} berhasil dihapus.");
    }

    /**
     * Generate akun pengguna massal dari file CSV.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'file_csv.required' => 'Pilih file CSV terlebih dahulu.',
            'file_csv.mimes' => 'Format file harus berupa CSV.',
        ]);

        $path = $request->file('file_csv')->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('status', 'Gagal membaca file CSV.');
        }

        $header = fgetcsv($handle);
        $created = 0;

        DB::transaction(function () use ($handle, $header, &$created): void {
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 3) {
                    continue;
                }

                // Format kolom: username,email_institusi,password,[peran],[status_aktif]
                $username = trim((string) ($row[0] ?? ''));
                $email = trim((string) ($row[1] ?? ''));
                $password = trim((string) ($row[2] ?? '')) ?: 'sipkpm123';
                $peran = strtolower(trim((string) ($row[3] ?? 'mahasiswa')));
                $status = isset($row[4]) ? filter_var($row[4], FILTER_VALIDATE_BOOLEAN) : true;

                if ($username === '' || $email === '') {
                    continue;
                }

                if (strtolower($username) === 'username' && $header !== false) {
                    continue;
                }

                if (! in_array($peran, ['admin', 'dosen', 'mahasiswa'], true)) {
                    $peran = 'mahasiswa';
                }

                if (Pengguna::where('username', $username)->orWhere('email_institusi', $email)->exists()) {
                    continue;
                }

                Pengguna::create([
                    'username' => $username,
                    'email_institusi' => $email,
                    'password' => $password,
                    'peran' => $peran,
                    'status_aktif' => $status,
                ]);

                $created++;
            }
        });

        fclose($handle);

        return redirect()
            ->route('admin.pengguna')
            ->with('status', "Berhasil men-generate {$created} akun pengguna.");
    }
}
