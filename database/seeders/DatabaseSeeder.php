<?php


namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password demo (hanya untuk akun contoh, ganti sesuai keinginan)
        $passwordDemo = 'demo12345';

        $klien = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            ['nama' => 'Budi', 'password' => $passwordDemo, 'role' => 'klien']
        );

        $developer = User::updateOrCreate(
            ['email' => 'dewi@example.com'],
            ['nama' => 'Dewi', 'password' => $passwordDemo, 'role' => 'developer']
        );

        $project = Project::updateOrCreate(
            ['client_id' => $klien->id, 'judul' => 'Website Matkul'],
            [
                'deskripsi'    => 'Membuat website untuk mata kuliah.',
                'kategori'     => 'matkul',
                'budget_min'   => 200000,
                'budget_max'   => 500000,
                'batas_lelang' => '2026-12-31',
                'status'       => 'terbuka',
            ]
        );

        Bid::updateOrCreate(
            ['project_id' => $project->id, 'developer_id' => $developer->id],
            [
                'harga'     => 300000,
                'durasi'    => 7,
                'proposal'  => 'Saya siap mengerjakan dalam 7 hari.',
                'is_winner' => true,
            ]
        );
    }
}
