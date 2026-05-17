<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MassBookSeeder extends Seeder
{
    private const CHUNK_SIZE = 1000; // Reduced for better memory management
    private const TOTAL_RECORDS = 1000000; // Test with 1,000 first 

    public function run(): void
    {
        $this->command->info('Starting mass book seeding...');
        $this->command->info("Target: " . number_format(self::TOTAL_RECORDS) . " records");
        
        $startTime = microtime(true);
        $inserted = 0;

        // Disable query log to save memory
        DB::connection()->disableQueryLog();

        // Disable foreign key checks for faster insertion
        Schema::disableForeignKeyConstraints();

        $progressBar = $this->command->getOutput()->createProgressBar(self::TOTAL_RECORDS);
        $progressBar->start();

        while ($inserted < self::TOTAL_RECORDS) {
            $batchSize = min(self::CHUNK_SIZE, self::TOTAL_RECORDS - $inserted);
            
            // Generate batch using make() - does NOT persist models (memory efficient)
            $books = Book::factory()
                ->count($batchSize)
                ->make()
                ->map(function ($book) {
                    $data = $book->attributesToArray();
                    // Convert ISO 8601 timestamps to MySQL datetime format
                    if (isset($data['created_at']) && is_string($data['created_at'])) {
                        $data['created_at'] = \Carbon\Carbon::parse($data['created_at'])->format('Y-m-d H:i:s');
                    }
                    if (isset($data['updated_at']) && is_string($data['updated_at'])) {
                        $data['updated_at'] = \Carbon\Carbon::parse($data['updated_at'])->format('Y-m-d H:i:s');
                    }
                    return $data;
                })
                ->toArray();

            // Raw batch insert for maximum throughput, ignoring duplicate ISBNs
            DB::table('books')->insertOrIgnore($books);
            $inserted += $batchSize;
            $progressBar->advance($batchSize);

            // Force garbage collection every 10 chunks to prevent memory leaks
            if ($inserted % (self::CHUNK_SIZE * 10) === 0) {
                unset($books);
                gc_collect_cycles();
                
                $currentMemory = memory_get_usage(true) / 1024 / 1024;
                $this->command->comment(
                    "\nMemory: " . round($currentMemory, 2) . " MB | " .
                    "Progress: " . number_format($inserted) . " / " . 
                    number_format(self::TOTAL_RECORDS)
                );
            }
        }

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();

        $progressBar->finish();
        $this->command->newLine(2);

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);
        $peakMemory = memory_get_peak_usage(true) / 1024 / 1024;

        $this->command->info("✅ Seeding completed!");
        $this->command->info("⏱️  Time: {$duration} seconds (" . round($duration / 60, 2) . " minutes)");
        $this->command->info("💾 Peak Memory: " . round($peakMemory, 2) . " MB");
        $this->command->info("📊 Records per second: " . number_format(self::TOTAL_RECORDS / $duration, 0));

        // Verify count
        $actualCount = DB::table('books')->count();
        $this->command->info("🔢 Total books in database: " . number_format($actualCount));
    }
}