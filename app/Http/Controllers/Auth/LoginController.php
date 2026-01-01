<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

   public function login(Request $request)
{
    $login = $request->validate([
        'login'    => 'required', // bisa email atau username
        'password' => 'required',
    ]);

    $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    if (Auth::attempt([$loginType => $request->login, 'password' => $request->password])) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Arahkan berdasarkan role
        if ($user->role === 'anggota') {
            return redirect()->route('riwayat');
        } elseif ($user->role === 'admin' || $user->role === 'superadmin') {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('home');
        }
    }

    return back()->withErrors([
        'login' => 'Login atau password salah.',
    ]);
}
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}