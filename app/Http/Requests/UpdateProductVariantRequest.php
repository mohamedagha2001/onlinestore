<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Symfony\Component\Console\Input\Input;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductVariantRequest extends FormRequest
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
           'hex_code' => 'required|string|max:7',
            'size' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
             'sku' => [
            'required',
            'string',
            Rule::unique('product_variants')->ignore($this->variant->id)
        ],
          ];
    }
}
