<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'category_description',
        'category_priority',
        'category_status',
    ];

    protected $casts = [
        'category_priority' => 'integer',
        'category_status' => 'boolean',
    ];

    // Relación 1 a N: Una categoría tiene muchos libros
    public function books()
    {
        return $this->hasMany(Book::class, 'category_id', 'id_category');
    }
}