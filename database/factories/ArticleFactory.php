<?php

namespace Database\Factories;

use App\Models\ArticleCategory;
use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);
        return [
            'title' => $title,
            'content' => fake()->paragraph(5),
            'slug' => Str::slug($title),
            'article_category_id' => ArticleCategory::inRandomOrder()->first()->id
        ];
    }

    public function longerContent($count = 10): static
    {
        return $this->state(fn(array $attributes) => [
            'content' => fake()->paragraph($count),
        ]);
    }
    public function slugFromTitle(): static
    {
        return $this->state(fn(array $attributes) => [
            'slug' => Str::slug($attributes['title']),
        ]);
    }
}
