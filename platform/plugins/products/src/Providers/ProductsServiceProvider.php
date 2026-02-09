<?php

namespace Botble\Products\Providers;

use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Supports\ServiceProvider;
use Botble\Api\Facades\ApiHelper;
use Botble\Products\Models\Brand;
use Botble\Products\Repositories\Interfaces\BrandInterface;
use Botble\Products\Repositories\Interfaces\ProductInterface;
use Botble\Products\Repositories\Eloquent\ProductRepository;
use Botble\Products\Repositories\Eloquent\BrandRepository;
use Botble\Products\Models\Product;
use Botble\Slug\Facades\SlugHelper;
use Botble\SeoHelper\Facades\SeoHelper;

class ProductsServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {

        $this->app->bind(ProductInterface::class, function () {
            return new ProductRepository(new Product());
        });

        $this->app->bind(BrandInterface::class, function () {
            return new BrandRepository(new Brand());
        });

    }

    public function boot(): void
    {
        SlugHelper::registerModule(Product::class, 'Products');
        SlugHelper::registerModule(Brand::class, 'Products Brand');

        SlugHelper::setPrefix(Product::class, null, true);
        SlugHelper::setPrefix(Brand::class, null, true);

        $this
            ->setNamespace('plugins/products')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->loadRoutes()
            ->loadMigrations()
            ->publishAssets();

        if (class_exists('ApiHelper') && ApiHelper::enabled()) {
            $this->loadRoutes(['api']);
        }

        DashboardMenu::default()->beforeRetrieving(function () {
            DashboardMenu::make()
                // Parent menu
                ->registerItem([
                    'id' => 'cms-plugins-products',
                    'priority' => 4,
                    'name' => 'plugins/products::base.menu_name',
                    'icon' => 'ti ti-package',
                ])

                // Products list
                ->registerItem([
                    'id' => 'cms-plugins-products-list',
                    'priority' => 1,
                    'parent_id' => 'cms-plugins-products',
                    'name' => 'All Products',
                    'route' => 'products.index',
                ])

                // Create product
                ->registerItem([
                    'id' => 'cms-plugins-products-create',
                    'priority' => 2,
                    'parent_id' => 'cms-plugins-products',
                    'name' => 'Add Product',
                    'route' => 'products.create',
                ])

                // Create Attribute
                ->registerItem([
                    'id' => 'cms-plugins-products-attribute',
                    'priority' => 3,
                    'parent_id' => 'cms-plugins-products',
                    'name' => 'Add Attribute',
                    'route' => 'products.attribute.index',
                ])

                // Create Attribute
                ->registerItem([
                    'id' => 'cms-plugins-products-brand',
                    'priority' => 4,
                    'parent_id' => 'cms-plugins-products',
                    'name' => 'Brand',
                    'route' => 'products.brand.index',
                ]);
        });

        $this->app->booted(function () {
            SeoHelper::registerModule([Product::class]);
        });

        // Also register any hooks that add SEO/gallery form fields if necessary
        $this->app->register(HookServiceProvider::class);
    }
}
