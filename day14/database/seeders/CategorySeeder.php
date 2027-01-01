<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'Laravel framework learning notes',
            ],
            [
                'name' => 'PHP',
                'slug' => 'php',
                'description' => 'PHP programming notes',
            ],
            [
                'name' => 'MySQL',
                'slug' => 'mysql',
                'description' => 'Database learning notes',
            ],
            [
                'name' => 'JavaScript',
                'slug' => 'javascript',
                'description' => 'JavaScript programming notes',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
