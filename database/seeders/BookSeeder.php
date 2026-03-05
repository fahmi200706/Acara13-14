<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'year' => 2005, 'category_id' => 1],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya', 'year' => 1980, 'category_id' => 1],
            ['title' => 'Belajar Laravel', 'author' => 'David Juli', 'year' => 2024, 'category_id' => 3],
            ['title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'year' => 2018, 'category_id' => 2],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
