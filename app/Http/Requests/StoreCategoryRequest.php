<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_name' => 'required|string|max:100|unique:categories,category_name',
            'category_description' => 'nullable|string',
            'category_priority' => 'required|integer|min:0',
            'category_status' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_name.required' => 'El nombre de la categoría es obligatorio',
            'category_name.unique' => 'Ya existe una categoría con este nombre',
            'category_priority.required' => 'La prioridad es obligatoria',
            'category_priority.integer' => 'La prioridad debe ser un número entero',
            'category_status.required' => 'El estado es obligatorio',
            'category_status.boolean' => 'El estado debe ser verdadero o falso',
        ];
    }
}