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
use Botble\Products\Forms\ProductAttributeForm;
use Botble\Products\Http\Requests\ProductAttributeRequest;
use Botble\Products\Models\ProductAttribute;
use Botble\Products\Tables\ProductAttributeTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductAttributeController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('plugins/products::products.menu_name'));
    }

    public function index(ProductAttributeTable $dataTable)
    {
        $this->pageTitle(trans('plugins/products::products.attributes.menu_name'));

        return $dataTable->renderTable();
    }

    public function create(Request $request)
    {
        $this->pageTitle(trans('plugins/products::products.attributes.create'));

        if ($request->ajax()) {
            return $this
                ->httpResponse()
                ->setData($this->getForm());
        }

        return ProductAttributeForm::create()->renderForm();
    }

    public function store(ProductAttributeRequest $request)
    {
        $form = ProductAttributeForm::create();

        $form->saving(function (ProductAttributeForm $form) use ($request) {

            $data = $request->validated();

            $attribute = $form->getModel();

            $attribute->fill([
                'name' => $data['name'],
                'author_id' => Auth::guard()->id(),
                'author_type' => User::class,
            ]);

            $attribute->save();

            // 2. Save Attribute Values (in second table)
            $values = $request->input('values', []);
            $descriptions = $request->input('description', []);

            // Remove old values (for edit case safety)
            $attribute->values()->delete();

            foreach ($values as $index => $value) {

                if (!empty(trim($value))) {

                    $attribute->values()->create([
                        'value' => trim($value),
                        'description' => trim($descriptions[$index] ?? ''),
                    ]);
                }
            }
        });

        $response = $this->httpResponse();

        $attribute = $form->getModel();

        if ($request->ajax()) {

            if ($response->isSaving()) {
                $form = $this->getForm();
            } else {
                $form = $this->getForm($attribute);
            }

            $response->setData([
                'model' => $attribute,
                'form' => $form,
            ]);
        }

        return $response
            ->setNextRoute('products.attribute.index')
            ->withCreatedSuccessMessage();
    }

    
    public function edit(ProductAttribute $attribute)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $attribute->name]));

        return ProductAttributeForm::createFromModel($attribute)->renderForm();
    }

    public function update(ProductAttribute $attribute, ProductAttributeRequest $request)
    {

        $form = ProductAttributeForm::createFromModel($attribute);

        $form->saving(function (ProductAttributeForm $form) use ($request, $attribute) {

            $data = $request->validated();

            $attribute->update([
                'name' => $data['name'],
            ]);

            $values = $request->input('values', []);
            $descriptions = $request->input('description',[]);

            $attribute->values()->delete();

            foreach ($values as $index => $value) {

                if (!empty(trim($value))) {
                    
                    $attribute->values()->create([
                        'value' => trim($value),
                        'description' => trim($descriptions[$index] ?? ''),
                    ]);
                }
            }
        });

        $form->save();

        $response = $this->httpResponse();

        if ($request->ajax()) {

            if ($response->isSaving()) {
                $form = $this->getForm();
            } else {
                $form = $this->getForm($attribute);
            }

            $response->setData([
                'model' => $attribute,
                'form' => $form,
            ]);
        }

        return $response
            ->setPreviousRoute('products.attribute.index')
            ->withUpdatedSuccessMessage();
    }

    public function destroy(ProductAttribute $attribute)
    {
        return DeleteResourceAction::make($attribute);
    }

    protected function getOptions(array $options = []): array
    {
        return array_merge([
            'canCreate' => Auth::guard()->user()->hasPermission('products.attribute.create'),
            'canEdit' => Auth::guard()->user()->hasPermission('products.attribute.edit'),
            'canDelete' => Auth::guard()->user()->hasPermission('products.attribute.destroy'),
            'createRoute' => 'products.attribute.create',
            'editRoute' => 'products.attribute.edit',
            'deleteRoute' => 'products.attribute.destroy',
            'updateTreeRoute' => 'products.attribute.update-tree',
        ], $options);
    }
}
