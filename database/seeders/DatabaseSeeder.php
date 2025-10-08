<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@perpus.local',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Perpustakaan',
                'email' => 'petugas@perpus.local',
                'role' => 'librarian',
            ],
            [
                'name' => 'Siswa Anggota',
                'email' => 'anggota@perpus.local',
                'role' => 'member',
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => bcrypt('password'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
