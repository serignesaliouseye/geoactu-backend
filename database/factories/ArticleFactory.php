<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(8);

        return [
            'category_id' => Category::inRandomOrder()->value('id'),
            'author_id' => User::where('role', 'journaliste')->value('id'),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'excerpt' => fake()->paragraph(2),
            'content' => '<p>' . implode('</p><p>', fake()->paragraphs(6)) . '</p>',
            'status' => 'published',
            'is_featured' => fake()->boolean(20),
            'views_count' => fake()->numberBetween(0, 5000),
            'reading_time' => fake()->numberBetween(2, 8),
            'published_at' => now()->subHours(fake()->numberBetween(1, 500)),
        ];
    }
}