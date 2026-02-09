<?php

namespace Botble\Products\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\Fields\EditorField;
use Botble\Base\Forms\Fields\TagField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\HtmlField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Facades\Assets;
use Botble\Products\Http\Requests\ProductAttributeRequest;
use Botble\Products\Models\ProductCategory;
use Botble\Products\Models\ProductAttribute;

class ProductAttributeForm extends FormAbstract
{
    public function setup(): void
    {
        Assets::addScriptsDirectly([asset('vendor/core/plugins/products/js/attribute-values.js'),]);

        $this
            ->model(ProductAttribute::class)
            ->setValidatorClass(ProductAttributeRequest::class)
            ->hasTabs()
            ->add('name', TextField::class, NameFieldOption::make()->required()->toArray())
            ->add('values', HtmlField::class, [
                'html' => view('plugins/products::attributes.values', [
                    'values' => $this->getAttributeValues(),
                ])->render(),
            ]);
    }

    protected function getAttributeValues(): array
    {
        $model = $this->getModel();

        if (!$model || !$model->exists) {
            return [];
        }

        return $model->values()->select('value', 'description')->get()->toArray();
    }
}
