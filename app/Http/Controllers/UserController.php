<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
{
    $query = User::query();

    // 🔍 Search
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('username', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
        });
    }

    // 🎯 Filter role
    if ($request->has('role') && $request->role != '') {
        $query->where('role', $request->role);
    }

        $users = $query->orderBy('created_at', 'desc')
              ->paginate(10);   // ← bukan get()
    return view('auth.user', compact('users'));
}

    
    public function store(Request $request)
{
    // validasi
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|unique:users,username|max:255',
        'email' => 'required|email|unique:users,email|max:255',
        'password' => 'required|string|min:6',
        'role' => 'required|in:anggota,admin,superadmin',
    ]);

    // simpan user
    User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect()->route('user')->with('success', 'Pengguna berhasil ditambahkan.');
}


 public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'Pengguna berhasil dihapus!');
}



    
}