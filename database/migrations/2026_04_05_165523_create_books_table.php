<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->string('author');
            $table->text('synopsis')->nullable();

            $table->integer('stock')->default(0);

            $table->enum('book_status', ['available', 'borrowed', 'out_of_stock'])->default('available');

            $table->string('book_cover')->nullable();
            $table->string('book_code')->unique();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
