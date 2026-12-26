<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);
        if (Auth::check()) {
            return redirect("/{$locale}/dashboard");
        }
        return view('auth.login', ['hideHeader' => true]);
    }

    public function login(Request $request, string $locale = 'id')
    {
        $credentials = $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ]);

        $identity = trim($credentials['identity']);
        $user = User::where('phone', $identity)
            ->orWhere('email', $identity)
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withInput()->with('error', 'Nomor telepon/email atau password salah.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect($user->isAdmin() ? "/{$locale}/admin" : "/{$locale}/dashboard")
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    public function showRegister(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);
        if (Auth::check()) {
            return redirect("/{$locale}/dashboard");
        }
        return view('auth.register', ['hideHeader' => true]);
    }

    public function register(Request $request, string $locale = 'id')
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:25|unique:users,phone',
            'email' => 'required|email|max:120|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'tier' => 'member',
            'balance' => 25000, // Bonus saldo demo pengguna baru
            'points' => 5,
            'api_key' => 'arta_live_' . bin2hex(random_bytes(20)),
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect("/{$locale}/dashboard")
            ->with('success', 'Pendaftaran berhasil! Akun Anda mendapatkan bonus saldo demo Rp. 25.000.');
    }

    public function logout(Request $request, string $locale = 'id')
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/{$locale}")->with('success', 'Anda telah keluar dari akun.');
    }
}
