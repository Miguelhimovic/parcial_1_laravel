<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Agregar columna de código de barras (sin valor por defecto)
            $table->string('book_barcode', 50)->after('book_status');
            
            // Agregar llave foránea de categoría
            $table->unsignedBigInteger('category_id')->after('book_barcode');
            
            // Definir la relación de llave foránea
            $table->foreign('category_id')
                ->references('id_category')
                ->on('categories')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'book_barcode']);
        });
    }
};
