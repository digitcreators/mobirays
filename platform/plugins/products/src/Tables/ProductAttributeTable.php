<?php

namespace Botble\Products\Tables;

use Botble\Base\Facades\Html;
use Botble\Base\Models\BaseQueryBuilder;
use Botble\Products\Models\ProductAttribute;
use Botble\Products\Models\ProductAttributeValue;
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
use Botble\Products\Tables\Columns\TextValueColumn;
use Botble\Table\Columns\StatusColumn;
use Botble\ACL\Models\User;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\HeaderActions\CreateHeaderAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Relation as EloquentRelation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class ProductAttributeTable extends TableAbstract
{
    public function setup(): void
    {
  
        $this->defaultSortColumnName = 'created_at';

        $this->model(ProductAttribute::class)
            ->addHeaderAction(
                CreateHeaderAction::make()->route('products.attribute.create')
            )->addActions([
                EditAction::make()->route('products.attribute.edit'),
                DeleteAction::make()->route('products.attribute.destroy'),
            ])->addColumns([

                IdColumn::make(),
                NameColumn::make()->route('products.attribute.edit'),
                FormattedColumn::make('values')
                ->title('Values')
                ->getValueUsing(function (FormattedColumn $column) {

                    $attribute = $column->getItem();

                    return $attribute->values
                        ->pluck('value')
                        ->implode(', ');
                })
                ->withEmptyState('—'),
                FormattedColumn::make('description')
                ->title('Description')
                ->getValueUsing(function (FormattedColumn $column) {

                    $attribute = $column->getItem();

                    return $attribute->values
                        ->pluck('description')
                        ->implode(', ');
                })
                ->withEmptyState('—'),
                CreatedAtColumn::make(),

            ])->addBulkActions([
                DeleteBulkAction::make()->permission('products.attribute.destroy'),
            ])->queryUsing(function (Builder $query) {
                return $query
                    ->with('values')
                    ->select([
                        'id',
                        'name',
                        'created_at',
                        'updated_at',
                    ]);
            })->onAjax(function (ProductAttributeTable $table) {
                return $table->toJson(
                    $table->table
                        ->eloquent($table->query())
                        ->filter(function ($query) {

                            if ($keyword = $this->request->input('search.value')) {

                                $keyword = '%' . $keyword . '%';

                                $query->where('name', 'LIKE', $keyword)
                                
                                ->orWhereHas('values', function ($q) use ($keyword) {
                                    $q->where('value', 'LIKE', $keyword);
                                });
                            }

                            return $query;
                        })
                );
            });
    }
}
