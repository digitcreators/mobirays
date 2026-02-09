<?php

namespace Botble\Products\Models;
use Botble\Base\Models\BaseModel;

class ProductAttribute extends BaseModel
{
    protected $table = 'attributes';
    protected $fillable = [
        'name',
        'author_id',
        'author_type',
    ];
    public function values()
    {
        return $this->hasMany(ProductAttributeValue::class, 'attribute_id');
    }
}

