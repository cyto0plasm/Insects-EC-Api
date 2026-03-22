<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $categoryId = $this->route('category')->id;

        return [
            'name'        => ['sometimes', 'string', 'max:255'],
            'slug'        => ['sometimes', 'string', 'unique:categories,slug,' . $categoryId],
            'description' => ['nullable', 'string'],
            'image_path'  => ['nullable', 'string'],
            'parent_id'   => [
                'nullable',
                'integer',
                'exists:categories,id',
                // Prevent a category from being its own parent
                function ($attribute, $value, $fail) use ($categoryId) {
                    if ($value == $categoryId) {
                        $fail('A category cannot be its own parent.');
                    }
                },
            ],
        ];
    }
}
