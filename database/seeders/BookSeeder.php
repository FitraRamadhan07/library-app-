<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [[
            'category_id'=> 2,
            'title'=> 'Bumi Manusia',
            'author'=> 'Pramoedya Ananta Toer',
            'publisher'=> 'Gramedia',
            'year'=> 2025,
            'stock'=> 10
        ], [
            'category_id'=> 1,
            'title'=> 'The Last of Us',
            'author'=> 'Neil Druckmann',
            'publisher'=> 'Gramedia',
            'year'=> 2026,
            'stock'=> 5
        ]];

        foreach ($books as $b){
            Book::create($b);
        }
    }
}
