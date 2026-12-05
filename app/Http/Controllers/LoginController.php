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
        if ($user !== null && ! Hash::isHashed($user->getAuthPassword())) {
            if (! hash_equals($user->getAuthPassword(), $credentials['password'])) {
                return back()->withErrors([
                    'email_institusi' => 'Email institusi atau kata sandi yang Anda masukkan salah.',
                ])->withInput($request->only('email_institusi', 'remember'));
            }

            $user->password = Hash::make($credentials['password']);
            $user->save();
        }

        if (Auth::attempt([
            'email_institusi' => $credentials['email_institusi'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            if (! Auth::user()->status_aktif) {
                Auth::logout();

                return back()->withErrors([
                    'email_institusi' => 'Akun Anda tidak aktif. Hubungi administrator.',
                ])->withInput($request->only('email_institusi', 'remember'));
            }

            $request->session()->regenerate();

            return redirect()->intended($this->dashboardFor(Auth::user()->peran));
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
