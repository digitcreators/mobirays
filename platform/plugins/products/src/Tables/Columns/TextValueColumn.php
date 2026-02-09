<?php

namespace Botble\Products\Tables\Columns;

use Botble\Table\Columns\FormattedColumn;
use Botble\Table\Contracts\FormattedColumn as FormattedColumnContract;

class TextValueColumn extends FormattedColumn implements FormattedColumnContract
{
    public static function make(array|string $data = [], string $name = ''): static
    {
        return parent::make($data ?: 'value', $name)
            ->title(__('Value'))
            ->columnVisibility();
    }

    public function formattedValue($value): ?string
    {
        return (string) $value;
    }
}
