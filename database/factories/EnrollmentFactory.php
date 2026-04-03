<?php
namespace Database\Factories;

use App\Models\FormationSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'              => User::inRandomOrder()->first()?->id ?? User::factory(),
            'formation_session_id' => FormationSession::inRandomOrder()->first()?->id,
            'reference'            => 'ENR-' . strtoupper(Str::random(8)),
            'status'               => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
            'note'                 => fake()->optional()->randomFloat(2, 0, 20),
        ];
    }
}
