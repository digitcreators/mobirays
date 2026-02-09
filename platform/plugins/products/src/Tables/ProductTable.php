<?php

namespace Botble\Products\Tables;

use Botble\Base\Facades\Html;
use Botble\Base\Models\BaseQueryBuilder;
use Botble\Products\Models\Product;
use Botble\Products\Models\ProductCategory;
use Botble\Products\Exports\ProductExport;
use Botble\Table\Actions\DeleteAction;
use Botble\Table\Actions\EditAction;
use Botble\Table\BulkActions\DeleteBulkAction;
use Botble\Table\BulkChanges\CreatedAtBulkChange;
use Botble\Table\BulkChanges\NameBulkChange;
use Botble\Table\BulkChanges\SelectBulkChange;
use Botble\Table\BulkChanges\StatusBulkChange;
use Botble\Table\Columns\CreatedAtColumn;
use Botble\Table\Columns\FormattedColumn;
use Botble\Table\Columns\IdColumn;
use Botble\Table\Columns\ImageColumn;
use Botble\Table\Columns\NameColumn;
use Botble\Table\Columns\StatusColumn;
use Botble\ACL\Models\User;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\HeaderActions\CreateHeaderAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Relation as EloquentRelation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class ProductTable extends TableAbstract
{
    public function setup(): void
    {
        $this->exportClass = ProductExport::class;
        $this->defaultSortColumnName = 'created_at';

        $this->model(Product::class)
            ->addHeaderAction(
                CreateHeaderAction::make()->route('products.create')
            )
            ->addActions([
                EditAction::make()->route('products.edit'),
                DeleteAction::make()->route('products.destroy'),
            ])
            ->addColumns([

                IdColumn::make(),
                ImageColumn::make(),

                NameColumn::make()
                    ->route('products.edit'),

                // ✅ Brand
                FormattedColumn::make('brand_name')
                    ->title('Brand')
                    ->width(150)
                    ->orderable(false)
                    ->searchable(false)
                    ->getValueUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();
                        $brand = $product->brand;

                        if (! $brand?->getKey()) {
                            return null;
                        }

                        return Html::link(
                            route('products.brand.edit', $brand->getKey()),
                            $brand->name,
                            ['target' => '_blank']
                        );
                    })
                    ->withEmptyState(),

                // ✅ Attributes (from productValueDescriptions table)
                FormattedColumn::make('attributes_names')
                    ->title('Attributes')
                    ->width(220)
                    ->orderable(false)
                    ->searchable(false)
                    ->getValueUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();

                        // unique attribute names
                        $names = $product->attributeValueDescriptions
                            ->map(fn ($row) => $row->attribute?->name)
                            ->filter()
                            ->unique()
                            ->values()
                            ->all();

                        return !empty($names) ? implode(', ', $names) : null;
                    })
                    ->withEmptyState(),

                // Author (kept)
                FormattedColumn::make('author_id')
                    ->title(trans('plugins/products::products.author'))
                    ->width(150)
                    ->orderable(false)
                    ->searchable(false)
                    ->getValueUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();

                        if (! class_exists($product->author_type)) {
                            return null;
                        }

                        return $product->author?->name;
                    })
                    ->renderUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();

                        if (! class_exists($product->author_type)) {
                            return null;
                        }

                        $author = $product->author;

                        if (! $author?->getKey()) {
                            return null;
                        }

                        if ($product->author_id && $product->author_type === User::class) {
                            return Html::link(
                                $author->url,
                                $author->name,
                                ['target' => '_blank']
                            );
                        }

                        return null;
                    })
                    ->withEmptyState(),

                CreatedAtColumn::make(),
                StatusColumn::make(),

            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('products.destroy'),
            ])
            ->addBulkChanges([

                NameBulkChange::make(),
                StatusBulkChange::make(),
                CreatedAtBulkChange::make(),

                // ✅ Bulk change brand (optional but useful)
                SelectBulkChange::make()
                    ->name('brand_id')
                    ->title('Brand')
                    ->searchable()
                    ->choices(fn () => Brand::query()->pluck('name', 'id')->all()),

            ])
            ->queryUsing(function (Builder $query) {
                return $query
                    ->with([
                        'brand:id,name',
                        'attributeValueDescriptions.attribute:id,name',
                    ])
                    ->select([
                        'id',
                        'name',
                        'image',
                        'brand_id',
                        'created_at',
                        'status',
                        'updated_at',
                        'author_id',
                        'author_type',
                    ]);
            })
            ->onAjax(function (ProductTable $table) {
                return $table->toJson(
                    $table->table
                        ->eloquent($table->query())
                        ->filter(function ($query) {

                            if ($keyword = $this->request->input('search.value')) {
                                $keywordLike = '%' . $keyword . '%';

                                return $query
                                    ->where('name', 'LIKE', $keywordLike)

                                    // ✅ brand search
                                    ->orWhereHas('brand', function ($subQuery) use ($keywordLike) {
                                        return $subQuery->where('name', 'LIKE', $keywordLike);
                                    })

                                    // ✅ attributes search (attribute name)
                                    ->orWhereHas('attributeValueDescriptions.attribute', function ($subQuery) use ($keywordLike) {
                                        return $subQuery->where('name', 'LIKE', $keywordLike);
                                    })

                                    // ✅ author search
                                    ->orWhereHas('author', function ($subQuery) use ($keywordLike) {
                                        return $subQuery
                                            ->where('first_name', 'LIKE', $keywordLike)
                                            ->orWhere('last_name', 'LIKE', $keywordLike)
                                            ->orWhereRaw('concat(first_name, " ", last_name) LIKE ?', [$keywordLike]);
                                    });
                            }

                            return $query;
                        })
                );
            })
            ->onFilterQuery(function (
                Builder|QueryBuilder|EloquentRelation $query,
                string $key,
                string $operator,
                ?string $value
            ) {
                // ✅ bulk filter for brand
                if (! $value || $key !== 'brand_id') {
                    return false;
                }

                return $query->where('brand_id', $value);
            })
            ->onSavingBulkChangeItem(function (Product $item, string $inputKey, ?string $inputValue) {

                if ($inputKey !== 'brand_id') {
                    return null;
                }

                $item->brand_id = $inputValue;
                $item->save();

                return $item;
            });
    }
}

