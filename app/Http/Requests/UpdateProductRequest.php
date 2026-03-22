<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id'            => ['sometimes', 'exists:categories,id'],
            'name'                   => ['sometimes', 'string', 'max:255'],
            'slug'                   => ['sometimes', 'string', 'max:255', "unique:products,slug,{$productId}"],
            'description'            => ['sometimes', 'nullable', 'string'],
            'price'                  => ['sometimes', 'numeric', 'min:0'],
            'discount'               => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'weight_volume'          => ['sometimes', 'nullable', 'string', 'max:50'],
            'active_ingredient'      => ['sometimes', 'nullable', 'string'],
            'usage_method'           => ['sometimes', 'nullable', 'string'],
            'effectiveness_duration' => ['sometimes', 'nullable', 'string', 'max:100'],
            'origin_country'         => ['sometimes', 'nullable', 'string', 'max:100'],
            'is_available'           => ['sometimes', 'boolean'],
            'is_featured'            => ['sometimes', 'boolean'],

            'inventory'                     => ['sometimes', 'nullable', 'array'],
            'inventory.quantity'            => ['required_with:inventory', 'integer', 'min:0'],
            'inventory.reserved_quantity'   => ['sometimes', 'integer', 'min:0'],
            'inventory.low_stock_threshold' => ['sometimes', 'integer', 'min:0'],

            'images'              => ['sometimes', 'nullable', 'array'],
            'images.*.image_path' => ['required', 'string'],
            'images.*.alt_text'   => ['nullable', 'string'],
            'images.*.is_primary' => ['sometimes', 'boolean'],
            'images.*.sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.exists' => 'Selected category does not exist.',
            'slug.unique'        => 'This slug is already in use.',
            'price.numeric'      => 'Price must be a number.',
            'discount.max'       => 'Discount cannot exceed 100%.',
        ];
    }
}
