<?php

namespace Botble\Products\Http\Requests;

use Botble\Products\Supports\ProductFormat;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;
use Botble\Base\Rules\MediaImageRule;

class BrandRequest extends Request
{
    public function rules(): array
    {
        return [

            // Attribute name
            'name' => ['required', 'string', 'max:250'],
            'order' => ['required', 'integer', 'min:0', 'max:127', 'unique:brands,order',],
            'slug' => ['nullable', 'string'],
            'brand_category_id' => ['required', 'integer'],
            'image' => ['nullable', 'string', new MediaImageRule()],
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
