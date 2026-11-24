<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@dkvgallery.com'],
            [
                'nama_lengkap' => 'Admin DKV',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'bio' => 'Administrator resmi DKV Gallery',
                'sekolah' => 'SMK DKV Nusantara',
            ]
        );

        User::firstOrCreate(
            ['email' => 'raffa@dkvgallery.com'],
            [
                'nama_lengkap' => 'Mohammad Raffa Al Nazril',
                'username' => 'raffa',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'bio' => 'Fokus pada bidang desain poster, branding kit, dan ilustrasi digital bertema budaya nusantara.',
                'sekolah' => 'SMK Wikrama Bogor',
                'instagram' => 'instagram.com/raffa',
                'github' => 'mohammadraffaalnazril',
                'linkedin' => 'mohammadraffaalnazril',
            ]
        );
    }
}
