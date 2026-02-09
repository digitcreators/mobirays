<?php

namespace Botble\Table\Columns;

use Botble\Base\Models\BaseModel;
use Botble\Table\Contracts\FormattedColumn as FormattedColumnContract;

class TextValueColumn extends FormattedColumn implements FormattedColumnContract
{
    public static function make(array|string $data = [], string $name = ''): static
    {
        return parent::make($data ?: 'value', $name)
            ->title(__('Value'))
            ->alignLeft()
            ->width(200)
            ->columnVisibility();
    }

    public function formattedValue($value): ?string
    {
        if (is_array($value) || is_object($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }
}
