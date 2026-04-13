<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder guru
        $this->call(GuruSeeder::class);

        // Kalau mau tambah data dummy siswa nanti, tambahkan di sini
        // $this->call(StudentSeeder::class);
    }
}