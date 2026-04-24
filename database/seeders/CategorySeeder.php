<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = ['Trabajo', 'Estudio', 'Personal', 'Ideas'];
        
        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'description' => "Categoría: $category",
            ]);
        }
    }
}
