<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginField => $request->login, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();
            $defaultRedirect = Auth::user()->role === 'admin'
                ? route('admin.dashboard')
                : route('dashboard');
            return redirect()->intended($defaultRedirect);
        }

        return back()->withErrors(['login' => 'Email/Username atau password salah.'])->withInput();
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email|max:100',
            'username' => 'required|string|min:4|max:8|unique:users,username',
            'password' => 'required|string|min:8|max:15|confirmed',
            'role' => 'required|in:admin,siswa',
        ]);

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);

        $redirectRoute = $user->role === 'admin' ? 'admin.dashboard' : 'dashboard';
        return redirect()->route($redirectRoute)->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
