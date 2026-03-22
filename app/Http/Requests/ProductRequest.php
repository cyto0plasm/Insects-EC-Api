<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
          $productId = $this->route('product')?->id;
          return [
            'category_id'            => ['required', 'exists:categories,id'],
            'name'                   => ['required', 'string', 'max:255'],
            'slug'                   => ['required', 'string', 'max:255', 'unique:products,slug' . ($productId ? ",$productId" : '')],
            'description'            => ['nullable', 'string'],
            'price'                  => ['required', 'numeric', 'min:0'],
            'discount'               => ['nullable', 'numeric', 'min:0', 'max:100'],
            'weight_volume'          => ['nullable', 'string', 'max:50'],
            'active_ingredient'      => ['nullable', 'string'],
            'usage_method'           => ['nullable', 'string'],
            'effectiveness_duration' => ['nullable', 'string', 'max:100'],
            'origin_country'         => ['nullable', 'string', 'max:100'],
            'is_available'           => ['sometimes', 'boolean'],
            'is_featured'            => ['sometimes', 'boolean'],

            //Inventory Rules
            'inventory'                     => ['sometimes', 'nullable', 'array'],
            'inventory.quantity'            => ['required_with:inventory', 'integer', 'min:0'],
            'inventory.reserved_quantity'   => ['sometimes', 'integer', 'min:0'],
            'inventory.low_stock_threshold' => ['sometimes', 'integer', 'min:0'],
            
             //product_images Rules
            'images'              => ['sometimes', 'nullable', 'array'],
            'images.*.image_path' => ['required', 'string'],
            'images.*.alt_text'   => ['nullable', 'string'],
            'images.*.is_primary' => ['sometimes', 'boolean'],
            'images.*.sort_order' => ['sometimes', 'integer', 'min:0'],
        ];

    }
    // Error Messages
    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category for this product.',
            'category_id.exists'   => 'Selected category does not exist.',
            'name.required'        => 'Product name is required.',
            'slug.required'        => 'Product slug is required.',
            'slug.unique'          => 'This slug is already in use.',
            'price.required'       => 'Price is required.',
            'price.numeric'        => 'Price must be a number.',
            'discount.max'         => 'Discount cannot exceed 100%',
        ];
    }
}
