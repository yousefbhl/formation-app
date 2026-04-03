<?php
namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class FormationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id'          => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'title_fr'             => fake('fr_FR')->sentence(4),
            'title_en'             => fake()->sentence(4),
            'short_description_fr' => fake('fr_FR')->paragraph(),
            'short_description_en' => fake()->paragraph(),
            'description_fr'       => fake('fr_FR')->paragraphs(3, true),
            'description_en'       => fake()->paragraphs(3, true),
            'price'                => fake()->randomFloat(2, 500, 5000),
            'duration'             => fake()->randomElement([8, 16, 24, 32, 40]),
            'level'                => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'status'               => fake()->randomElement(['draft', 'published', 'archived']),
            'published_at'         => fake()->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function published(): static
    {
        return $this->state(fn() => ['status' => 'published', 'published_at' => now()]);
    }
}
