<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';
    protected $primaryKey = 'id_book';

    protected $fillable = [
        'book_name',
        'book_author_name',
        'book_price',
        'book_stock',
        'book_status',
        'book_barcode',
        'category_id',
    ];

    protected $casts = [
        'book_price' => 'double',
        'book_stock' => 'integer',
        'book_status' => 'boolean',
    ];

    // Relación N a 1: Un libro pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id_category');
    }
}