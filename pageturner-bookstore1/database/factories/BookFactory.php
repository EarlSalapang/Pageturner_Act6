<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    // Cache category IDs to avoid repeated queries
    protected static $categoryIds = null;

    // Sequence-based ISBN generation for deterministic uniqueness
    protected static int $isbnSequence = 0;

    // Realistic publisher names
    protected static $publishers = [
        'Penguin Random House',
        'HarperCollins',
        'Simon & Schuster',
        'Hachette Book Group',
        'Macmillan Publishers',
        'Scholastic',
        'Pearson Education',
        'Wiley',
        'Oxford University Press',
        'Cambridge University Press',
        'McGraw-Hill Education',
        'Cengage Learning',
        'Bloomsbury Publishing',
        'Houghton Mifflin Harcourt',
        'Chronicle Books',
    ];

    public function definition(): array
    {
        // Load category IDs once
        if (self::$categoryIds === null) {
            self::$categoryIds = Category::pluck('id')->toArray();
        }

        // Realistic book formats
        $format = $this->faker->randomElement(['Hardcover', 'Paperback', 'eBook', 'Audiobook']);

        // Format-based pricing
        $basePrice = match($format) {
            'Hardcover' => $this->faker->randomFloat(2, 25, 60),
            'Paperback' => $this->faker->randomFloat(2, 10, 30),
            'eBook' => $this->faker->randomFloat(2, 5, 20),
            'Audiobook' => $this->faker->randomFloat(2, 15, 35),
        };

        return [
            'isbn' => $this->generateValidIsbn13(),
            'title' => $this->faker->sentence(rand(2, 6)),
            'author' => $this->faker->name(),
            'publisher' => $this->faker->randomElement(self::$publishers),
            'price' => $basePrice,
            'stock_quantity' => $this->faker->numberBetween(0, 1000),
            'category_id' => $this->faker->randomElement(self::$categoryIds),
            'format' => $format,
            'description' => $this->faker->paragraph(rand(3, 6)),
            'published_at' => $this->faker->dateTimeBetween('-20 years', 'now'),
            'is_active' => $this->faker->boolean(85), // 85% active
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Generate a valid ISBN-13 with proper checksum
     */
    private function generateValidIsbn13(): string
    {
        if (self::$isbnSequence === 0) {
            self::$isbnSequence = 1;
        }

        $prefix = '978';
        $randomDigits = str_pad((string) self::$isbnSequence++, 9, '0', STR_PAD_LEFT);
        $isbn12 = $prefix . $randomDigits;

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $isbn12[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }

        $checksum = (10 - ($sum % 10)) % 10;

        return $isbn12 . $checksum;
    }

    /**
     * Bestseller state - high stock, always active
     */
    public function bestseller(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => $this->faker->numberBetween(500, 2000),
            'is_active' => true,
            'price' => $this->faker->randomFloat(2, 20, 50),
        ]);
    }

    /**
     * Out of stock state
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
            'is_active' => false,
        ]);
    }
}