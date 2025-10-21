<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Genres
        DB::table('genres')->insert([
            ['name' => 'Science Fiction'],
            ['name' => 'Fantasy'],
            ['name' => 'Mystery'],
            ['name' => 'Romance'],
            ['name' => 'Horror'],
        ]);

        // Authors
        DB::table('authors')->insert([
            ['name' => 'Isaac Asimov', 'bio' => 'Penulis terkenal genre sains fiksi, pencipta seri Foundation.'],
            ['name' => 'J.K. Rowling', 'bio' => 'Penulis terkenal seri Harry Potter.'],
            ['name' => 'Agatha Christie', 'bio' => 'Ratu novel detektif, pencipta karakter Hercule Poirot.'],
            ['name' => 'Stephen King', 'bio' => 'Penulis horror legendaris, karya seperti It dan The Shining.'],
            ['name' => 'Jane Austen', 'bio' => 'Penulis klasik novel romantis Pride and Prejudice.'],
        ]);

        // Books
        DB::table('books')->insert([
            [
                'title' => 'Foundation',
                'author_id' => 1,
                'genre_id' => 1,
                'description' => 'Novel sains fiksi tentang jatuhnya kekaisaran galaksi.'
            ],
            [
                'title' => 'Harry Potter and the Sorcerer’s Stone',
                'author_id' => 2,
                'genre_id' => 2,
                'description' => 'Petualangan anak penyihir muda di Hogwarts.'
            ],
            [
                'title' => 'Murder on the Orient Express',
                'author_id' => 3,
                'genre_id' => 3,
                'description' => 'Kasus pembunuhan misterius di kereta Orient Express.'
            ],
            [
                'title' => 'It',
                'author_id' => 4,
                'genre_id' => 5,
                'description' => 'Cerita menyeramkan tentang badut jahat di kota kecil.'
            ],
            [
                'title' => 'Pride and Prejudice',
                'author_id' => 5,
                'genre_id' => 4,
                'description' => 'Kisah romantis klasik antara Elizabeth Bennet dan Mr. Darcy.'
            ],
        ]);
        
        // ✅ Tambahkan user admin di bawah ini
    \App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);
    }
}
