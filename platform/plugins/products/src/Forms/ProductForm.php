<?php

namespace Botble\Products\Forms;

use Botble\Base\Forms\FieldOptions\ContentFieldOption;
use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\FieldOptions\IsFeaturedFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\RadioFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\FieldOptions\TagFieldOption;
use Botble\Base\Forms\FieldOptions\DatePickerFieldOption;
use Botble\Base\Forms\Fields\DatePickerField;
use Botble\Base\Forms\Fields\EditorField;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\OnOffField;
use Botble\Base\Forms\Fields\RadioField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TagField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\TreeCategoryField;
use Botble\Base\Forms\Fields\CheckboxField;
use Botble\Base\Forms\Fields\HtmlField;
use Botble\Base\Forms\FormAbstract;
use Botble\Products\Http\Requests\ProductRequest;
use Botble\Products\Models\ProductCategory;
use Botble\Products\Models\Product;
use Botble\Products\Models\Brand;
use Botble\Products\Models\ProductAttribute;

class ProductForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(Product::class)
            ->setValidatorClass(ProductRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required()->toArray())
            ->add('brand_id', SelectField::class, SelectFieldOption::make()
            ->label('Brand')
            ->choices(Brand::pluck('name', 'id')->toArray())
            ->when($this->getModel()->getKey(), function (SelectFieldOption $fieldOption) {
                $product = $this->getModel();
                return $fieldOption->selected($product->brand_id);
                })
                ->toArray()
                )
            ->add('attribute_ids', SelectField::class, SelectFieldOption::make()
                ->label('Product Attributes')
                ->choices(ProductAttribute::pluck('name', 'id')->toArray())
                ->attributes(['id' => 'attribute_ids'])  
                ->multiple()                 
                ->searchable()
                ->emptyValue('Select attributes')              
                ->when($this->getModel()->getKey(), function (SelectFieldOption $fieldOption) {
                    $product = $this->getModel();

                    // must be an array for multiple select
                    $selected = is_array($product->attribute_ids ?? null)
                        ? $product->attribute_ids
                        : (array) ($product->attribute_ids ? json_decode($product->attribute_ids, true) : []);

                    return $fieldOption->selected($selected);
                })
                ->toArray()
            )
            ->add('values', HtmlField::class, [
                'html' => view('plugins/products::products.values')->render(),
                ])
            ->add('description', TextareaField::class, DescriptionFieldOption::make()->toArray())
            ->add('is_featured', OnOffField::class, IsFeaturedFieldOption::make()->toArray())
            ->add('content', EditorField::class, ContentFieldOption::make()->allowedShortcodes()->toArray())
            ->add('status', SelectField::class, StatusFieldOption::make()->toArray())
            ->add('image', MediaImageField::class)
            ->setBreakFieldPoint('status');
    }
}
