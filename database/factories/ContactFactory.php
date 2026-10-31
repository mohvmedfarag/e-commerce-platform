<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::query()->inRandomOrder()->firstOrFail();

        return [
            'user_id' => $user->id,
            'name' => fake()->name(),
            'subject' => fake()->sentence(4),
            'email' => fake()->safeEmail(),
            'phone' => fake()->unique()->numerify('01#########'),
            'message' => fake()->paragraph(3),
            'is_read' => fake()->boolean(25),
        ];
    }
}
