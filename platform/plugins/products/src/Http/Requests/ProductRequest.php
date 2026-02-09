<?php

namespace Botble\Products\Http\Requests;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Rules\MediaImageRule;
use Botble\Base\Rules\OnOffRule;
use Botble\Products\Models\ProductCategory;
use Botble\Products\Supports\ProductFormat;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class ProductRequest extends Request
{
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:250'],
            'product_code' => ['required', 'string', 'max:250'],

            'attribute_ids' => ['required', 'array', 'min:1'],
            'attribute_ids.*' => ['integer', Rule::exists('attributes', 'id')],

            'description' => ['nullable', 'string', 'max:400'],
            'content' => ['nullable', 'string', 'max:300000'],

            'price_pkr' => ['required', 'numeric', 'min:0'],
            'price_usd' => ['required', 'numeric', 'min:0'],
            'price_inr' => ['required', 'numeric', 'min:0'],
            'price_eu'  => ['required', 'numeric', 'min:0'],

            'brand_id' => ['required', 'integer'],

            'slug' => ['nullable', 'string'],
            'release_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(BaseStatusEnum::values())],
            'is_featured' => [new OnOffRule()],
            'image' => ['nullable', 'string', new MediaImageRule()],
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $values = $this->input('attribute_value_ids', []);
            $descs  = $this->input('attribute_value_descriptions', []);

            foreach ($values as $attributeId => $valueIds) {
                foreach ($valueIds as $index => $valueId) {
                    $desc = $descs[$attributeId][$index] ?? null;

                    if ($valueId && empty(trim((string) $desc))) {
                        $validator->errors()->add(
                            "attribute_value_descriptions.$attributeId.$index",
                            'Description is required for each attribute value.'
                        );
                    }
                }
            }
        });
    }

}
