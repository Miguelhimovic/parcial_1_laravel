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
            // Columna id_book como primary key
            $table->id('id_book');
            
            // Columnas de información del libro
            $table->string('book_name', 255);
            $table->string('book_author_name', 255);
            $table->double('book_price')->default(0.00);
            $table->integer('book_stock')->default(0);
            $table->boolean('book_status')->default(true);
            
            // Timestamps automáticos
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
