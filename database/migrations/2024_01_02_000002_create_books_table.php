<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('isbn')->nullable()->unique();
            $table->text('description')->nullable();
            $table->string('type'); // physical | ebook
            $table->string('cover_url')->nullable();
            $table->unsignedInteger('stock')->default(0);           // physical only
            $table->string('shelf_location')->nullable();            // physical only
            $table->text('file_url')->nullable();                    // ebook only — link eksternal
            $table->unsignedInteger('total_borrowed')->default(0);   // counter cache
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type']);
            $table->fullText(['title', 'author']);  // MySQL full-text search
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
