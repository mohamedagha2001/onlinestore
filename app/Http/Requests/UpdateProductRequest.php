<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'new_price' => 'nullable|numeric|min:0|lt:price',
            'barcode' => 'nullable|string|max:255|unique:products,barcode',
            'category_id' => 'nullable|exists:categories,id',
            'season_id' => 'required|exists:seasons,id',
            'age_group_id' => 'required|exists:age_groups,id',
            'is_featured' => 'sometimes|boolean',
            'best_seller' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'gender_id' => 'required|exists:genders,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
        ];
    }
}
