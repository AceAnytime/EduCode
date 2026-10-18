<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* ================= REGISTER ================= */

    public function registerForm()
    {
        if (Auth::user()) {
            return redirect('dashboard');
        }
        return view('auth', ['mode' => 'register']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8|confirmed',
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan, coba email lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => 'siswa',
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    /* ================= LOGIN ================= */

    public function loginForm()
    {
        if (Auth::user()) {
            return redirect('dashboard');
        }
        return view('auth', ['mode' => 'login']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // ===== FITUR WELCOME MODAL =====
            // Jika ini pertama kali login (last_login_at null)
            if (is_null($user->last_login_at)) {
                session(['welcome' => true]);
            }
            // Perbarui waktu login terakhir
            $user->last_login_at = now();
            $user->save();
            // =================================

            if ($user->role === 'guru') {
                return redirect('/guru/dashboard');
            }

            return redirect('/dashboard');
        }

        return back()
            ->with('login_error', 'Email atau password salah!')
            ->withInput($request->only('email'));
    }

    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
