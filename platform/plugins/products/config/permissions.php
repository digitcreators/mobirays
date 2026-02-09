<?php

return [

    [
        'name' => 'Products',
        'flag' => 'plugins.products',
        'parent_flag' => 'core.cms',
    ],

    [
        'name' => 'Products',
        'flag' => 'products.index',
        'parent_flag' => 'plugins.products',
    ],
    [
        'name' => 'Create',
        'flag' => 'products.create',
        'parent_flag' => 'products.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'products.edit',
        'parent_flag' => 'products.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'products.destroy',
        'parent_flag' => 'products.index',
    ],

    [
        'name' => 'Categories',
        'flag' => 'product-categories.index',
        'parent_flag' => 'plugins.products',
    ],
    [
        'name' => 'Create',
        'flag' => 'product-categories.create',
        'parent_flag' => 'product-categories.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product-categories.edit',
        'parent_flag' => 'product-categories.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product-categories.destroy',
        'parent_flag' => 'product-categories.index',
    ],

    [
        'name' => 'Tags',
        'flag' => 'product-tags.index',
        'parent_flag' => 'plugins.products',
    ],
    [
        'name' => 'Create',
        'flag' => 'product-tags.create',
        'parent_flag' => 'product-tags.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product-tags.edit',
        'parent_flag' => 'product-tags.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product-tags.destroy',
        'parent_flag' => 'product-tags.index',
    ],

    /*
    |--------------------------------------------------------------------------
    | Product Settings
    |--------------------------------------------------------------------------
    */
    [
        'name' => 'Products',
        'flag' => 'products.settings',
        'parent_flag' => 'settings.others',
    ],

    [
        'name' => 'Export Products',
        'flag' => 'products.export',
        'parent_flag' => 'tools.data-synchronize',
    ],
    [
        'name' => 'Import Products',
        'flag' => 'products.import',
        'parent_flag' => 'tools.data-synchronize',
    ],

];
