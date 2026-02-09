<?php

namespace Botble\Products\Tables;

use Botble\Products\Models\Brand;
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

class BrandTable extends TableAbstract
{
    public function setup(): void
    {
  
        $this->defaultSortColumnName = 'created_at';

        $this->model(Brand::class)
            ->addHeaderAction(
                CreateHeaderAction::make()->route('products.brand.create')
            )->addActions([
                EditAction::make()->route('products.brand.edit'),
                DeleteAction::make()->route('products.brand.destroy'),
            ])->addColumns([

                IdColumn::make(),
                ImageColumn::make(),
                NameColumn::make()->route('products.brand.edit'),
                CreatedAtColumn::make(),

            ])->addBulkActions([
                DeleteBulkAction::make()->permission('products.brand.destroy'),
            ])->queryUsing(function (Builder $query) {
                return $query
                    ->select([
                        'id',
                        'name',
                        'image',
                        'created_at',
                        'updated_at',
                    ]);
            })->onAjax(function (BrandTable $table) {
                return $table->toJson(
                    $table->table
                        ->eloquent($table->query())
                        ->filter(function ($query) {

                            if ($keyword = $this->request->input('search.value')) {

                                $keyword = '%' . $keyword . '%';

                                $query->where('name', 'LIKE', $keyword);
                            }
                            return $query;
                        })
                );
            });
    }
}
