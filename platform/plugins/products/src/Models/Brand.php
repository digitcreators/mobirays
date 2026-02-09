<?php

namespace Botble\Products\Models;
use Botble\Base\Models\BaseModel;
use Botble\Revision\RevisionableTrait;
class Brand extends BaseModel
{
    use RevisionableTrait;
    protected $table = 'brands';
    protected $fillable = [
        'name',
        'image',
        'order',
        'slug',
        'brand_category_id',
        'author_id',
        'author_type',
    ];
    public function values()
    {
        return $this->hasMany(ProductAttributeValue::class, 'attribute_id');
    }
}

