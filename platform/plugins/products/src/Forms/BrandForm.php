<?php

namespace Botble\Products\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\SortOrderFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\FormAbstract;
use Botble\Products\Http\Requests\BrandRequest;
use Botble\Products\Models\Brand;
use Botble\Products\Models\BrandCategory;

class BrandForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(Brand::class)
            ->setValidatorClass(BrandRequest::class)
            ->hasTabs()
            ->add('name', TextField::class, NameFieldOption::make()->required()->toArray())
             ->add('brand_category_id', SelectField::class, SelectFieldOption::make()
            ->label('Brand Category')
            ->choices(BrandCategory::pluck('name', 'id')->toArray())
            ->when($this->getModel()->getKey(), function (SelectFieldOption $fieldOption) {
                $brand_cat = $this->getModel();
                })
                ->toArray()
                )
            ->add('order', NumberField::class, SortOrderFieldOption::make()->toArray())
            ->add('image', MediaImageField::class);
    }
    
}
