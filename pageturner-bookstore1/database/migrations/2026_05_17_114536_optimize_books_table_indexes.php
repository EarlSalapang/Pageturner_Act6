<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('books', 'published_at')) {
                $table->date('published_at')->nullable()->after('description');
            }
            
            if (!Schema::hasColumn('books', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('stock_quantity');
            }
            
            if (!Schema::hasColumn('books', 'format')) {
                $table->string('format')->default('Paperback')->after('description');
            }
            
            if (!Schema::hasColumn('books', 'publisher')) {
                $table->string('publisher')->nullable()->after('author');
            }

            // Composite index for common filtering patterns
            $table->index(
                ['category_id', 'published_at', 'is_active'],
                'idx_books_catalog_filter'
            );

            // Covering index for price range queries
            $table->index(
                ['price', 'stock_quantity', 'id'],
                'idx_books_price_stock'
            );

            // SQLite doesn't support FULLTEXT indexes
            // Use regular indexes for title and description instead
            $table->index('title', 'idx_books_title');
            
            // Index for active-book filtering
            $table->index('is_active', 'idx_books_active');

            // ISBN lookup index
            $table->index('isbn', 'idx_books_isbn_lookup');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex('idx_books_catalog_filter');
            $table->dropIndex('idx_books_price_stock');
            $table->dropIndex('idx_books_title');
            $table->dropIndex('idx_books_active');
            $table->dropIndex('idx_books_isbn_lookup');
        });
    }
};