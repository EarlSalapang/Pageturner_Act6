<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Starting PageTurner Database Seeding...');

        // Create admin user
        $this->command->info('👤 Creating admin user...');
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pageturner.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create customer users
        $this->command->info('👥 Creating customer users...');
        $customers = User::factory(10)->create(['role' => 'customer']);

        // Create categories (required for MassBookSeeder)
        $this->command->info('📚 Creating categories...');
        $categories = Category::factory(8)->create();

        // Ask user if they want to seed 1 million books or just sample data
        $seedMassBooks = $this->command->confirm(
            '🚀 Do you want to seed 1 MILLION books? (Takes ~10 minutes, otherwise creates 40 sample books)',
            false // default to NO
        );

        if ($seedMassBooks) {
            // LAB 7: Mass seeding
            $this->command->warn('⚠️  Starting MASS BOOK SEEDING (1,000,000 records)...');
            $this->command->warn('⏱️  This will take approximately 8-10 minutes.');
            $this->call(MassBookSeeder::class);
        } else {
            // Original: Create sample books for each category
            $this->command->info('📖 Creating sample books...');
            $categories->each(function ($category) {
                Book::factory(5)->create(['category_id' => $category->id]);
            });
        }

        // Create reviews
        $this->command->info('⭐ Creating reviews...');
        $books = Book::take(40)->get(); // Only review first 40 books to avoid timeout
        
        $customers->each(function ($customer) use ($books) {
            // Each customer reviews 3-5 random books
            $books->random(min(5, $books->count()))->each(function ($book) use ($customer) {
                Review::factory()->create([
                    'user_id' => $customer->id,
                    'book_id' => $book->id,
                ]);
            });
        });

        $this->command->info('');
        $this->command->info('✅ Database seeding completed!');
        $this->command->info('📊 Summary:');
        $this->command->info('   Users: ' . \App\Models\User::count());
        $this->command->info('   Categories: ' . \App\Models\Category::count());
        $this->command->info('   Books: ' . number_format(\App\Models\Book::count()));
        $this->command->info('   Reviews: ' . \App\Models\Review::count());
        $this->command->info('');
        $this->command->info('🔐 Login Credentials:');
        $this->command->info('   Email: admin@pageturner.com');
        $this->command->info('   Password: password');
    }
}