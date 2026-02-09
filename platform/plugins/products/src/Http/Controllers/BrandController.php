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
use Botble\Products\Forms\BrandForm;
use Botble\Products\Http\Requests\BrandRequest;
use Botble\Products\Models\Brand;
use Botble\Products\Tables\BrandTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrandController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('plugins/products::products.menu_name'));
    }

    public function index(BrandTable $dataTable)
    {
        $this->pageTitle(trans('plugins/products::products.brands.menu_name'));

        return $dataTable->renderTable();
    }

    public function create(Request $request)
    {
        $this->pageTitle(trans('plugins/products::products.brands.create'));

        if ($request->ajax()) {
            return $this
                ->httpResponse()
                ->setData($this->getForm());
        }

        return BrandForm::create()->renderForm();
    }

    public function store(BrandRequest $request)
    {
        // dd($request->all());
        $form = BrandForm::create();

        $form->saving(function (BrandForm $form) use ($request) {
            $form
                ->getModel()
                ->fill([...$request->validated(),
                    'author_id' => Auth::guard()->id(),
                    'author_type' => User::class,
                ])
                ->save();
        });

        return $this
            ->httpResponse()
            ->setNextRoute('products.brand.index')
            ->withCreatedSuccessMessage();
    }

    public function edit(Brand $brand)
    {
        $this->pageTitle(trans('plugins/products::products.brands.edit_item', ['name' => $brand->name]));

        return BrandForm::createFromModel($brand)->renderForm();
    }

    public function update(Brand $brand, BrandRequest $request)
    {

        BrandForm::createFromModel($brand)->setRequest($request)->save();

        return $this
            ->httpResponse()
            ->setPreviousRoute('products.brand.index')
            ->withUpdatedSuccessMessage();
    }

    public function destroy(Brand $brand)
    {
        return DeleteResourceAction::make($brand);
    }

    protected function getOptions(array $options = []): array
    {
        return array_merge([
            'canCreate' => Auth::guard()->user()->hasPermission('products.brands.create'),
            'canEdit' => Auth::guard()->user()->hasPermission('products.brands.edit'),
            'canDelete' => Auth::guard()->user()->hasPermission('products.brands.destroy'),
            'createRoute' => 'products.brands.create',
            'editRoute' => 'products.brands.edit',
            'deleteRoute' => 'products.brands.destroy',
            'updateTreeRoute' => 'products.brands.update-tree',
        ], $options);
    }
}
