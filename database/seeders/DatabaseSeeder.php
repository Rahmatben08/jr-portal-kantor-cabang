<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seeder awal aplikasi.
     * Sesuai aturan proyek, tidak ada pembuatan akun dengan kata sandi bawaan di seeder.
     */
    public function run(): void
    {
        // Seeder data hukum, FAQ, dan pengaturan akan dipanggil di Tahap 3.
    }
}
