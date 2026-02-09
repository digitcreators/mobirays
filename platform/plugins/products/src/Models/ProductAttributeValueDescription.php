<?php

namespace Botble\Products\Models;
use Botble\Base\Models\BaseModel;

class ProductAttributeValueDescription extends BaseModel
{
    protected $table = 'attribute_value_descriptions';
    protected $fillable = [
        'product_id','attribute_id','attribute_value_id','description',
    ];

    public function attribute()
    {
        return $this->belongsTo(ProductAttribute::class, 'attribute_id');
    }

}
