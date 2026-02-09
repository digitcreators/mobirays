<?php

namespace Botble\Products\Http\Controllers;

use Botble\ACL\Models\User;
use Botble\Base\Facades\Assets;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Requests\UpdateTreeCategoryRequest;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Base\Supports\Breadcrumb;
use Botble\Base\Supports\RepositoryHelper;
use Botble\Products\Forms\ProductForm;
use Botble\Products\Http\Requests\ProductRequest;
use Botble\Products\Models\Product;
use Botble\Products\Models\ProductAttribute;
use Botble\Products\Models\ProductAttributeValue;
use Botble\Products\Models\ProductAttributeValueDescription;
use Botble\Products\Tables\ProductTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('plugins/products::base.menu_name'));
    }

    public function index(ProductTable $dataTable)
    {
        $this->pageTitle(trans('plugins/products::products.menu_name'));

        return $dataTable->renderTable();
    }

    public function create(Request $request)
    {
        $this->pageTitle(trans('plugins/products::categories.create'));

        if ($request->ajax()) {
            return $this
                ->httpResponse()
                ->setData($this->getForm());
        }

        return ProductForm::create()->renderForm();
    }

    public function getAttributeValues(Request $request)
    {
        $ids = collect(explode(',', (string) $request->get('ids')))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($ids)) {
            return view('plugins/products::partials.attribute-panel', [
                'groupedValues' => collect(),
                'attributes' => collect(),
            ])->render();

        }
        $attributes = ProductAttribute::whereIn('id', $ids)->pluck('name', 'id');
        $values = ProductAttributeValue::whereIn('attribute_id', $ids)
            ->orderBy('attribute_id')
            ->orderBy('value')
            ->get();

        $groupedValues = $values->groupBy('attribute_id');

        return view('plugins/products::partials.attribute-panel', compact('groupedValues', 'attributes'))->render();
    }

    public function store(ProductRequest $request)
    {
        $form = ProductForm::create();
        // $this->syncAttributes($form, $request);

        // ✅ 1) Save Product via Botble form saving callback
        $form->saving(function (ProductForm $form) use ($request) {
            $data = collect($request->validated())
                ->except(['attribute_ids', 'attribute_value_ids', 'attribute_value_descriptions'])
                ->toArray();

            $form->getModel()->fill($data + [
                'author_id' => Auth::guard()->id(),
                'author_type' => User::class,
            ]);
        });

        // IMPORTANT: this actually persists the product
        $form->save();

        /** @var \App\Models\Product $product */
        $product = $form->getModel();

        // ✅ 2) Replace old rows (safe for update or create)
        $product->attributeValueDescriptions()->delete();

        // ✅ 3) Store in product_value_descriptions table
        $valueIdsByAttr = $request->input('attribute_values', []);
        $descsByAttr    = $request->input('descriptions', []);

        $rows = [];

        foreach ($valueIdsByAttr as $attributeId => $valueIds) {
            $descList = $descsByAttr[$attributeId] ?? [];

            foreach ((array) $valueIds as $i => $valueId) {
                if (empty($valueId)) continue;

                $rows[] = [
                    'attribute_id' => (int) $attributeId,
                    'attribute_value_id' => (int) $valueId,
                    'description' => $descList[$i] ?? null,
                ];
            }
        }

        if (!empty($rows)) {
            // ✅ Eloquent relation insert (bulk)
            $product->attributeValueDescriptions()->createMany($rows);
        }

        // ✅ Response
        $response = $this->httpResponse();

        if ($request->ajax()) {
            $response->setData([
                'model' => $product,
                'form' => $this->getForm($product),
            ]);
        }

        return $response
            ->setPreviousRoute('products.index')
            ->setNextRoute('products.edit', $product->getKey())
            ->withCreatedSuccessMessage();
    }

    public function edit(ProductCategory $category, Request $request)
    {
        if ($request->ajax()) {
            return $this
                ->httpResponse()
                ->setData($this->getForm($category));
        }

        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $category->name]));

        return ProductForm::createFromModel($category)->renderForm();
    }

    public function update(ProductCategory $category, CategoryRequest $request)
    {
        if ($request->input('is_default')) {
            ProductCategory::query()->where('id', '!=', $category->getKey())->update(['is_default' => 0]);
        }

        ProductForm::createFromModel($category)->save();

        $response = $this->httpResponse();

        if ($request->ajax()) {
            if ($response->isSaving()) {
                $form = $this->getForm();
            } else {
                $form = $this->getForm($category);
            }

            $response->setData([
                'model' => $category,
                'form' => $form,
            ]);
        }

        return $response
            ->setPreviousRoute('categories.index')
            ->withUpdatedSuccessMessage();
    }

    public function destroy(Product $product)
    {
        return DeleteResourceAction::make($product);
    }

    public function updateTree(UpdateTreeCategoryRequest $request): BaseHttpResponse
    {
        ProductCategory::updateTree($request->validated('data'));

        return $this
            ->httpResponse()
            ->withUpdatedSuccessMessage();
    }

    protected function getForm(?ProductCategory $model = null): string
    {
        $options = ['template' => 'core/base::forms.form-no-wrap'];

        if ($model) {
            $options['model'] = $model;
        }

        $form = ProductForm::create($options);

        $form = $this->setFormOptions($form, $model);

        return $form->renderForm();
    }

    protected function setFormOptions(FormAbstract $form, ?ProductCategory $model = null, array $options = []): FormAbstract
    {
        if (! $model) {
            $form->setUrl(route('categories.create'));
        }

        if (! Auth::guard()->user()->hasPermission('categories.create') && ! $model) {
            $class = $form->getFormOption('class');
            $form->setFormOption('class', $class . ' d-none');
        }

        $form->setFormOptions($this->getOptions($options));

        return $form;
    }

    protected function getOptions(array $options = []): array
    {
        return array_merge([
            'canCreate' => Auth::guard()->user()->hasPermission('categories.create'),
            'canEdit' => Auth::guard()->user()->hasPermission('categories.edit'),
            'canDelete' => Auth::guard()->user()->hasPermission('categories.destroy'),
            'createRoute' => 'categories.create',
            'editRoute' => 'categories.edit',
            'deleteRoute' => 'categories.destroy',
            'updateTreeRoute' => 'categories.update-tree',
        ], $options);
    }
}
