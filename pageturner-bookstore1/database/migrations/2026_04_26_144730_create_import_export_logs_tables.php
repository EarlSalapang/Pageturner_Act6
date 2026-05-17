<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Import logs table
        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('filename');
            $table->string('type'); // books, users, orders
            $table->integer('total_rows')->default(0);
            $table->integer('successful_rows')->default(0);
            $table->integer('failed_rows')->default(0);
            $table->json('errors')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Export logs table
        Schema::create('export_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // books, orders, users
            $table->string('format'); // xlsx, csv, pdf
            $table->json('filters')->nullable();
            $table->integer('total_rows')->default(0);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->string('file_path')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Backup monitoring table
        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('disk');
            $table->boolean('is_healthy')->default(false);
            $table->bigInteger('backup_size')->default(0);
            $table->integer('number_of_files')->default(0);
            $table->timestamp('newest_backup')->nullable();
            $table->timestamp('oldest_backup')->nullable();
            $table->text('health_check_failure_reason')->nullable();
            $table->timestamps();
        });

        // API rate limit tracking
        Schema::create('rate_limit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('identifier'); // user_id or IP
            $table->string('route');
            $table->string('tier'); // public, standard, premium, admin
            $table->integer('hits')->default(1);
            $table->timestamp('throttled_at')->nullable();
            $table->timestamps();
            
            $table->index(['identifier', 'route', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_logs');
        Schema::dropIfExists('export_logs');
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('rate_limit_logs');
    }
};