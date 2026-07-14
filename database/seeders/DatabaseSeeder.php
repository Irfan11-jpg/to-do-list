<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat atau perbarui user dummy untuk login
        $user = User::updateOrCreate(
            ['email' => 'test@example.com'], // Cari berdasarkan email ini
            [
                'name' => 'User Uji Coba',
                'password' => Hash::make('password123'),   
            ]
        );

        // Hapus tugas lama milik user ini agar tidak duplikat saat db:seed dijalankan ulang
        Task::where('user_id', $user->id)->delete();

        // 2. Tambahkan data tugas bawaan untuk mengisi grafik/chart
        Task::create([
            'user_id' => $user->id,
            'title' => 'Mendesain layout dashboard',
            'description' => 'Membuat tampilan warm minimalist menggunakan Tailwind CSS.',
            'status' => 'completed',
        ]);

        Task::create([
            'user_id' => $user->id,
            'title' => 'Integrasi Chart.js',
            'description' => 'Menghubungkan data tugas dari controller ke komponen diagram lingkaran.',
            'status' => 'in_progress',
        ]);

        Task::create([
            'user_id' => $user->id,
            'title' => 'Uji coba fitur CRUD',
            'description' => 'Memastikan fungsi tambah, ubah status, dan hapus berjalan lancar.',
            'status' => 'pending',
        ]);
    }
}