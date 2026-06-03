<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Horror'],
            ['name' => 'Non Fiksi'],
            ['name' => 'Biografi']
        ];

        foreach ($categories as $c){
           Category::create($c);
        }
    }
}
