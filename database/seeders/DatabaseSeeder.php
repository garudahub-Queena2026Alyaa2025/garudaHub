<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['nama' => 'Admin Garuda',  'email' => 'admin@garudahub.test',  'role' => 'admin'],
            ['nama' => 'Klien Uji',     'email' => 'klien@garudahub.test',  'role' => 'klien'],
            ['nama' => 'Developer Uji', 'email' => 'dev@garudahub.test',    'role' => 'developer'],
        ];

        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(
                ['email' => $u['email']],
                [
                    'nama'              => $u['nama'],
                    'role'              => $u['role'],
                    'password'          => Hash::make('Password123!'),
                    'email_verified_at' => now(),
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]
            );
        }
    }
}
