<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Guru Utama (Admin/Guru Absensi)
        User::create([
            'name'              => 'SuperAdmin',
            'email'             => 'admin@absensi.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('absenduludong'),   // Password: password123
        ]);

        // Akun Guru Tambahan (bisa kamu tambah lebih banyak)
        User::create([
            'name'              => 'Bu Siti',
            'email'             => 'guru@absensi.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
        ]);

        User::create([
            'name'              => 'Pak Budi',
            'email'             => 'bapak@absensi.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password123'),
        ]);

        $this->command->info('✅ Seeder Guru berhasil dijalankan!');
        $this->command->info('   Email: guru@absensi.com');
        $this->command->info('   Password: password123');
    }
}