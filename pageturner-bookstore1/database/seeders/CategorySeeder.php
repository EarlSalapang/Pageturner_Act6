<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction', 'description' => 'Fictional literature and novels'],
            ['name' => 'Non-Fiction', 'slug' => 'non-fiction', 'description' => 'Educational and informative books'],
            ['name' => 'Science Fiction', 'slug' => 'science-fiction', 'description' => 'Science fiction and fantasy'],
            ['name' => 'Mystery', 'slug' => 'mystery', 'description' => 'Mystery and thriller novels'],
            ['name' => 'Romance', 'slug' => 'romance', 'description' => 'Romance novels'],
            ['name' => 'Biography', 'slug' => 'biography', 'description' => 'Biographies and memoirs'],
            ['name' => 'History', 'slug' => 'history', 'description' => 'Historical books'],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Scientific literature'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Technology and programming'],
            ['name' => 'Self-Help', 'slug' => 'self-help', 'description' => 'Personal development'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business and economics'],
            ['name' => 'Cooking', 'slug' => 'cooking', 'description' => 'Cooking and recipes'],
            ['name' => 'Travel', 'slug' => 'travel', 'description' => 'Travel guides and memoirs'],
            ['name' => 'Children', 'slug' => 'children', 'description' => 'Children\'s books'],
            ['name' => 'Young Adult', 'slug' => 'young-adult', 'description' => 'Young adult fiction'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $this->command->info('✅ Categories seeded: ' . count($categories));
    }
}