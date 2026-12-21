<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::factory()->count(30)->create();

        // Quelques brouillons pour vérifier qu'ils restent invisibles
        Article::factory()->count(3)->create(['status' => 'draft', 'published_at' => null]);
    }
}