<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /* Tampilkan form registrasi */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /* Proses registrasi baru */
    public function register(Request $request)
    {
        /* 1. Validasi */
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        /* 2. Buat user */
        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        /* 3. Kirim event (opsional, untuk verification email dsb.) */
        event(new Registered($user));

        /* 4. Auto-login setelah registrasi */
        Auth::login($user); 

        /* 5. Redirect */
        return redirect()->route('home');
    }
}