<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SimpleNoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),

            'description' => fake()->paragraph(3),

            'category_id' => Category::inRandomOrder()
                ->value('id'),

            'user_id' => User::inRandomOrder()
                ->value('id'),
        ];
    }
}
