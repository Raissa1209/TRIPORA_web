<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\TriporaNotification;

class AuthController extends Controller
{
    // MENAMPILKAN LOGIN
    public function showLogin()
    {
        return view('login');
    }

    // MENAMPILKAN SIGN UP
    public function showSignup()
    {
        return view('signup');
    }

    // PROSES SIGN UP
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // SIMPAN DATA PELANGGAN
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // NOTIFIKASI SIGN UP BERHASIL
        $user->notify(new TriporaNotification(
            'Sign Up Berhasil',
            'Selamat datang di Tripora! Akun kamu berhasil dibuat.',
            'signup'
        ));

        return redirect()
            ->route('home.page')
            ->with('success', 'Login berhasil!');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            // NOTIFIKASI LOGIN BERHASIL
            Auth::user()->notify(new TriporaNotification(
                'Login Berhasil',
                'Kamu berhasil login ke akun Tripora.',
                'login'
            ));

            return redirect()
    ->route('home.page')
    ->with('success', 'Login berhasil!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
