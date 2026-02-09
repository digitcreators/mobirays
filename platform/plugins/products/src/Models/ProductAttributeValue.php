<?php

namespace Botble\Products\Models;
use Botble\Base\Models\BaseModel;

class ProductAttributeValue extends BaseModel
{
    protected $table = 'attribute_values';
    protected $fillable = [
        'value',
        'description',
    ];
    public function attribute()
    {
        return $this->belongsTo(ProductAttribute::class, 'attribute_id');
    }
}
