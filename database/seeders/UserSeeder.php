<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'gilang ',
            'username' => 'gilang',
            'email'    => 'gilang@gmail.com',
            'role'     => 'anggota',
            'password' => Hash::make('future123'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name'     => 'zaka ',
            'username' => 'zaka',
            'email'    => 'zaka@gmail.com',
            'role'     => 'anggota',
            'password' => Hash::make('future123'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name'     => 'revan ',
            'username' => 'revan',
            'email'    => 'revan@gmail.com',
            'role'     => 'anggota',
            'password' => Hash::make('future123'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name'     => 'khabib',
            'username' => 'khabib',
            'email'    => 'khabib@gmail.com',
            'role'     => 'anggota',
            'password' => Hash::make('future123'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'     => 'Admin Perpustakaan',
            'username' => 'admin01',
            'email'    => 'admin@gmail.com',
            'role'     => 'admin',
            'password' => Hash::make('future123'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'     => 'Super Admin',
            'username' => 'superadmin',
            'email'    => 'super@gmail.com',
            'role'     => 'superadmin',
            'password' => Hash::make('future123'),
            'email_verified_at' => now(),
        ]);
    }
}