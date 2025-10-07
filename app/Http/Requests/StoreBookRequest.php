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
            'book_barcode' => 'required|string|max:50|unique:books,book_barcode',
            'category_id' => 'required|exists:categories,id_category',
        ];
    }

    public function messages(): array
    {
        return [
            'book_name.required' => 'El nombre del libro es obligatorio',
            'book_author_name.required' => 'El nombre del autor es obligatorio',
            'book_price.required' => 'El precio es obligatorio',
            'book_price.numeric' => 'El precio debe ser un número',
            'book_stock.required' => 'El stock es obligatorio',
            'book_status.required' => 'El estado es obligatorio',
            'book_barcode.required' => 'El código de barras es obligatorio',
            'book_barcode.unique' => 'Este código de barras ya existe',
            'category_id.required' => 'La categoría es obligatoria',
            'category_id.exists' => 'La categoría seleccionada no existe',
        ];
    }
}