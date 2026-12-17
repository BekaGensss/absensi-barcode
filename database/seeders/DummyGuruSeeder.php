<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyGuruSeeder extends Seeder
{
    public function run(): void
    {
        $dummyUsers = [
            ['name' => 'Pak Hendra', 'email' => 'hendra.guru@sekolah.test', 'role' => 'guru'],
            ['name' => 'Bu Sari', 'email' => 'sari.guru@sekolah.test', 'role' => 'guru'],
            ['name' => 'Pak Rizky', 'email' => 'rizky.guru@sekolah.test', 'role' => 'guru'],
            ['name' => 'Bu Dewi', 'email' => 'dewi.guru@sekolah.test', 'role' => 'guru'],
            ['name' => 'Pak Anton (Wali XII)', 'email' => 'anton.wali@sekolah.test', 'role' => 'wali_kelas'],
            ['name' => 'Bu Maya (Wali X)', 'email' => 'maya.wali@sekolah.test', 'role' => 'wali_kelas'],
        ];

        foreach ($dummyUsers as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => 'password123',
                    'role' => $u['role'],
                ]
            );
        }
    }
}
