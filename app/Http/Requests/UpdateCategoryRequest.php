<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category');
        
        return [
            'category_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'category_name')->ignore($categoryId, 'id_category')
            ],
            'category_description' => 'nullable|string',
            'category_priority' => 'required|integer|min:0',
            'category_status' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_name.required' => 'El nombre de la categoría es obligatorio',
            'category_name.unique' => 'Ya existe otra categoría con este nombre',
            'category_priority.required' => 'La prioridad es obligatoria',
            'category_status.required' => 'El estado es obligatorio',
        ];
    }
}