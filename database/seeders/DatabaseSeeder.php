<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // akun contoh untuk demo lokal
        User::forceCreate(['name' => 'Admin', 'email' => 'admin@perpus.test', 'password' => 'password123', 'role' => 'admin']);
        User::forceCreate(['name' => 'Gabriela', 'email' => 'user@perpus.test', 'password' => 'password123', 'role' => 'user']);

        Book::create(['title' => 'Pemrograman Web', 'author' => 'Budi', 'stock' => 3]);
        Book::create(['title' => 'Basis Data', 'author' => 'Sari', 'stock' => 2]);
    }
}
