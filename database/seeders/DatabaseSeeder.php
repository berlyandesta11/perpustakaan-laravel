<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Perpustakaan',
            'email'    => 'admin@perpus.test',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        $now = now();

        Book::insert([
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang', 'tahun' => 2005, 'stok' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun' => 1980, 'stok' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['judul' => 'Clean Code', 'penulis' => 'Robert C. Martin', 'penerbit' => 'Prentice Hall', 'tahun' => 2008, 'stok' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}