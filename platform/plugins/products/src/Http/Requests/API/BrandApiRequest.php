<?php

namespace Botble\Products\Http\Requests\Api;

use Botble\Support\Http\Requests\Request;
use Botble\Base\Rules\MediaImageRule;

class BrandApiRequest extends Request
{
    public function rules(): array
    {
        // If you want slug to auto-generate, make it nullable
        return [
            'name' => ['required', 'string', 'max:250'],
            'order' => ['nullable', 'integer', 'min:0', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', new MediaImageRule()],
        ];
    }
}
