<?php

namespace Botble\Products\Models;
use Botble\Base\Models\BaseModel;
use Botble\Revision\RevisionableTrait;

class BrandCategory extends BaseModel
{
    use RevisionableTrait;
    protected $table = 'brand_categories';
    protected $fillable = [
        'name',
        'description',
        'status',
    ];
}

