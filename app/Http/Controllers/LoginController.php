<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Proses kredensial login.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email_institusi' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.email' => 'Format email institusi tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email_institusi', $credentials['email_institusi'])->first();

        $passwordMatches = $user !== null && (
            Hash::isHashed($user->getAuthPassword())
                ? Hash::check($credentials['password'], $user->getAuthPassword())
                : hash_equals((string) $user->getAuthPassword(), $credentials['password'])
        );

        if ($passwordMatches) {
            if (! $user->status_aktif) {
                return back()->withErrors([
                    'email_institusi' => 'Akun Anda tidak aktif. Hubungi administrator.',
                ])->withInput($request->only('email_institusi', 'remember'));
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended($this->dashboardFor($user->peran));
        }

        return back()->withErrors([
            'email_institusi' => 'Email institusi atau kata sandi yang Anda masukkan salah.',
        ])->withInput($request->only('email_institusi', 'remember'));
    }

    /**
     * Logout pengguna yang sedang masuk.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Tentukan dashboard tujuan berdasarkan peran.
     */
    private function dashboardFor(string $peran): string
    {
        return match ($peran) {
            'admin' => route('admin.dashboard'),
            'dosen' => route('dosen.dashboard'),
            default => route('mahasiswa.dashboard'),
        };
    }
}
