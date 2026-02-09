<?php

namespace Botble\Products\Http\Requests;

use Botble\Products\Supports\ProductFormat;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class ProductAttributeRequest extends Request
{
    public function rules(): array
    {
        return [

            // Attribute name
            'name' => ['required', 'string', 'max:250'],

            // Multiple values
            'values' => ['nullable', 'array'],

            // Each value
            'values.*' => ['nullable', 'string', 'max:100'],
            'values.*.description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [

            'name.required' => 'Attribute name is required.',

            'values.*.max' => 'Each value must be less than 100 characters.',
        ];
    }
}
