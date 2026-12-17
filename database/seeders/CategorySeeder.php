<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Politique', 'Sport', 'Économie', 'Société', 'International', 'Tech'];

        foreach ($categories as $i => $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'position' => $i + 1,
            ]);
        }
    }
}