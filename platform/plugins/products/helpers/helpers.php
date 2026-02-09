<?php

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Facades\BaseHelper;
use Botble\Base\Models\BaseModel;
use Botble\Base\Supports\SortItemsWithChildrenHelper;
use Botble\Products\Repositories\Interfaces\ProductCategoryInterface;
use Botble\Products\Repositories\Interfaces\ProductInterface;
use Botble\Products\Repositories\Interfaces\TagInterface;
use Botble\Products\Supports\ProductFormat;
use Botble\Page\Models\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

if (! function_exists('get_featured_products')) {
    function get_featured_products(int $limit, array $with = []): Collection
    {
        return app(ProductInterface::class)->getFeatured($limit, $with);
    }
}

if (! function_exists('get_latest_products')) {
    function get_latest_products(int $limit, array $excepts = [], array $with = []): Collection
    {
        return app(ProductInterface::class)->getListProductNonInList($excepts, $limit, $with);
    }
}

if (! function_exists('get_related_products')) {
    function get_related_products(int|string $id, int $limit): Collection
    {
        return app(ProductInterface::class)->getRelated($id, $limit);
    }
}

if (! function_exists('get_products_by_category')) {
    function get_products_by_category(int|string $categoryId, int $paginate = 12, int $limit = 0): Collection|LengthAwarePaginator
    {
        return app(ProductInterface::class)->getByCategory($categoryId, $paginate, $limit);
    }
}

if (! function_exists('get_products_by_tag')) {
    function get_products_by_tag(string $slug, int $paginate = 12): Collection|LengthAwarePaginator
    {
        return app(ProductInterface::class)->getByTag($slug, $paginate);
    }
}

if (! function_exists('get_products_by_user')) {
    function get_products_by_user(int|string $authorId, int $paginate = 12): Collection|LengthAwarePaginator
    {
        return app(ProductInterface::class)->getByUserId($authorId, $paginate);
    }
}

if (! function_exists('get_all_products')) {
    function get_all_products(
        bool $active = true,
        int $perPage = 12,
        array $with = ['slugable', 'categories', 'categories.slugable', 'author']
    ): Collection|LengthAwarePaginator {
        return app(ProductInterface::class)->getAllProducts($perPage, $active, $with);
    }
}

if (! function_exists('get_recent_products')) {
    function get_recent_products(int $limit): Collection|LengthAwarePaginator
    {
        return app(ProductInterface::class)->getRecentProducts($limit);
    }
}

if (! function_exists('get_featured_product_categories')) {
    function get_featured_product_categories(int $limit, array $with = []): Collection|LengthAwarePaginator
    {
        return app(ProductCategoryInterface::class)->getFeaturedCategories($limit, $with);
    }
}

if (! function_exists('get_all_product_categories')) {
    function get_all_product_categories(array $condition = [], array $with = []): Collection|LengthAwarePaginator
    {
        return app(ProductCategoryInterface::class)->getAllProductCategories($condition, $with);
    }
}

if (! function_exists('get_all_tags')) {
    function get_all_tags(bool $active = true): Collection|LengthAwarePaginator
    {
        return app(TagInterface::class)->getAllTags($active);
    }
}

if (! function_exists('get_popular_tags')) {
    function get_popular_tags(
        int $limit = 10,
        array $with = ['slugable'],
        array $withCount = ['products']
    ): Collection|LengthAwarePaginator {
        return app(TagInterface::class)->getPopularTags($limit, $with, $withCount);
    }
}

if (! function_exists('get_popular_products')) {
    function get_popular_products(int $limit = 10, array $args = []): Collection|LengthAwarePaginator
    {
        return app(ProductInterface::class)->getPopularProducts($limit, $args);
    }
}

if (! function_exists('get_popular_categories')) {
    function get_popular_categories(
        int $limit = 10,
        array $with = ['slugable'],
        array $withCount = ['products']
    ): Collection|LengthAwarePaginator {
        return app(ProductCategoryInterface::class)->getPopularCategories($limit, $with, $withCount);
    }
}

if (! function_exists('get_category_by_id')) {
    function get_category_by_id(int|string $id): ?BaseModel
    {
        return app(ProductCategoryInterface::class)->getCategoryById($id);
    }
}

if (! function_exists('get_categories')) {
    function get_categories(array $args = []): array
    {
        $indent = Arr::get($args, 'indent', '——');

        $repo = app(ProductCategoryInterface::class);

        $categories = $repo->getCategories(Arr::get($args, 'select', ['*']), [
            'is_default' => 'DESC',
            'order' => 'ASC',
            'created_at' => 'DESC',
        ], Arr::get($args, 'condition', ['status' => BaseStatusEnum::PUBLISHED]));

        $categories = sort_item_with_children($categories);

        foreach ($categories as $category) {
            $depth = (int) $category->depth;
            $indentText = str_repeat($indent, $depth);
            $category->indent_text = $indentText;
        }

        return $categories;
    }
}

if (! function_exists('get_product_categories_with_children')) {
    function get_product_categories_with_children(): array
    {
        $categories = app(ProductCategoryInterface::class)
            ->getAllProductCategoriesWithChildren(['status' => BaseStatusEnum::PUBLISHED], [], ['id', 'name', 'parent_id']);

        return app(SortItemsWithChildrenHelper::class)
            ->setChildrenProperty('child_cats')
            ->setItems($categories)
            ->sort();
    }
}

if (! function_exists('register_product_format')) {
    function register_product_format(array $formats): void
    {
        ProductFormat::registerProductFormat($formats);
    }
}

if (! function_exists('get_product_formats')) {
    function get_product_formats(bool $toArray = false): array
    {
        return ProductFormat::getProductFormats($toArray);
    }
}

if (! function_exists('get_product_page_id')) {
    function get_product_page_id(): ?string
    {
        return theme_option('product_page_id', setting('product_page_id'));
    }
}

if (! function_exists('get_product_page_url')) {
    function get_product_page_url(): string
    {
        $productPageId = (int) theme_option('product_page_id', setting('product_page_id'));

        if (! $productPageId) {
            return BaseHelper::getHomepageUrl();
        }

        $productPage = Page::query()->find($productPageId);

        if (! $productPage) {
            return BaseHelper::getHomepageUrl();
        }

        return $productPage->url;
    }
}
