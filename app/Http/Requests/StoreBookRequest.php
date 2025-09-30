<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'book_name' => 'required|string|max:255',
            'book_author_name' => 'required|string|max:255',
            'book_price' => 'required|numeric|min:0',
            'book_stock' => 'required|integer|min:0',
            'book_status' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'book_name.required' => 'El nombre del libro es obligatorio',
            'book_name.string' => 'El nombre del libro debe ser texto',
            'book_name.max' => 'El nombre no puede superar 255 caracteres',
            
            'book_author_name.required' => 'El nombre del autor es obligatorio',
            'book_author_name.string' => 'El nombre del autor debe ser texto',
            'book_author_name.max' => 'El nombre del autor no puede superar 255 caracteres',
            
            'book_price.required' => 'El precio es obligatorio',
            'book_price.numeric' => 'El precio debe ser un número',
            'book_price.min' => 'El precio no puede ser negativo',
            
            'book_stock.required' => 'El stock es obligatorio',
            'book_stock.integer' => 'El stock debe ser un número entero',
            'book_stock.min' => 'El stock no puede ser negativo',
            
            'book_status.required' => 'El estado es obligatorio',
            'book_status.boolean' => 'El estado debe ser verdadero o falso',
        ];
    }
}