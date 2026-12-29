<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SimpleNote;
use App\Models\Category;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $notes = [
            [
                'title' => 'Understanding Laravel Routes',
                'description' => 'Learn GET, POST, PUT and DELETE routes.',
                'category' => 'laravel',
            ],
            [
                'title' => 'Understanding Laravel Controllers',
                'description' => 'Learn how controllers handle requests.',
                'category' => 'laravel',
            ],
            [
                'title' => 'PHP Arrays',
                'description' => 'Learn indexed and associative arrays.',
                'category' => 'php',
            ],
            [
                'title' => 'MySQL Joins',
                'description' => 'Learn INNER JOIN and LEFT JOIN.',
                'category' => 'mysql',
            ],
            [
                'title' => 'JavaScript DOM',
                'description' => 'Learn how JavaScript interacts with HTML.',
                'category' => 'javascript',
            ],
        ];

        foreach ($notes as $note) {

            $category = Category::where(
                'slug',
                $note['category']
            )->firstOrFail();

            SimpleNote::firstOrCreate(
                ['title' => $note['title']],
                [
                    'description' => $note['description'],
                    'category_id' => $category->id,
                ]
            );
        }
    }
}
