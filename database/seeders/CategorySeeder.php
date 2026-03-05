<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Novel, cerpen, dll'],
            ['name' => 'Non-Fiksi', 'description' => 'Biografi, sejarah, dll'],
            ['name' => 'Teknologi', 'description' => 'Pemrograman, AI, jaringan'],
            ['name' => 'Pendidikan', 'description' => 'Buku pelajaran'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
