<?php

use Botble\Base\Facades\AdminHelper;
use Botble\Blog\Http\Controllers\ExportPostController;
use Botble\Blog\Http\Controllers\ImportPostController;
use Botble\Theme\Facades\Theme;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Botble\Products\Http\Controllers'], function () {

    AdminHelper::registerRoutes(function () {

        Route::group(['prefix' => 'products'], function () {
            Route::group(['prefix' => 'items', 'as' => 'products.'], function () {
                Route::resource('', 'ProductController')
                    ->parameters(['' => 'product']);
            });

            // Attribute route
            Route::group(['prefix' => 'attribute', 'as' => 'products.attribute.'], function () {

                Route::resource('', 'ProductAttributeController')
                    ->parameters(['' => 'attribute']);
                    
            });
            Route::get('products/attributes/values', 'ProductController@getAttributeValues')->name('products.attributes.values');

            // Route::get('products/attributes/values', 'ProductAttributeController@getAttributeValues' )->name('products.attributes.values');

            // Brands route
            Route::group(['prefix' => 'brand', 'as' => 'products.brand.'], function () {

                Route::resource('', 'BrandController')
                    ->parameters(['' => 'brand']);

                Route::get('all', [
                    'as' => 'all',
                    'uses' => 'BrandController@getAllAttribute'
                ]);
            });
        });
    });
});

