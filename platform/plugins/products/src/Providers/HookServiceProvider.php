<?php

namespace Botble\Products\Providers;

use Botble\Base\Facades\Html;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Supports\ServiceProvider;
use Botble\Products\Models\ProductCategory;
use Botble\Products\Models\Product;
use Botble\Products\Models\Tag;
use Botble\Dashboard\Events\RenderingDashboardWidgets;
use Botble\Dashboard\Supports\DashboardWidgetInstance;
use Botble\Media\Facades\RvMedia;
use Botble\Menu\Events\RenderingMenuOptions;
use Botble\Menu\Facades\Menu;
use Botble\Page\Models\Page;
use Botble\Page\Tables\PageTable;
use Botble\Shortcode\Compilers\Shortcode;
use Botble\Shortcode\Facades\Shortcode as ShortcodeFacade;
use Botble\Shortcode\Forms\ShortcodeForm;
use Botble\Slug\Models\Slug;
use Botble\Theme\Events\RenderingAdminBar;
use Botble\Theme\Events\RenderingThemeOptionSettings;
use Botble\Theme\Facades\AdminBar;
use Botble\Theme\Facades\Theme;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class HookServiceProvider extends ServiceProvider
{
    // public function boot(): void
    // {
    //     Menu::addMenuOptionModel(ProductCategory::class);
    //     Menu::addMenuOptionModel(Tag::class);

    //     $this->app['events']->listen(RenderingMenuOptions::class, function () {
    //         add_action(MENU_ACTION_SIDEBAR_OPTIONS, [$this, 'registerMenuOptions'], 2);
    //     });

    //     $this->app['events']->listen(RenderingDashboardWidgets::class, function () {
    //         add_filter(DASHBOARD_FILTER_ADMIN_LIST, [$this, 'registerDashboardWidgets'], 21, 2);
    //     });

    //     add_filter(BASE_FILTER_PUBLIC_SINGLE_DATA, [$this, 'handleSingleView'], 2);

    //     PageTable::beforeRendering(function () {
    //         add_filter(PAGE_FILTER_PAGE_NAME_IN_ADMIN_LIST, [$this, 'addAdditionNameToPageName'], 147, 2);
    //     });

    //     $this->app['events']->listen(RenderingAdminBar::class, function () {
    //         AdminBar::registerLink(
    //             trans('plugins/products::products.post'),
    //             route('products.create'),
    //             'add-new',
    //             'products.create'
    //         );
    //     });

    //     if (function_exists('add_shortcode')) {
    //         shortcode()
    //             ->register(
    //                 $shortcodeName = 'blog-posts',
    //                 trans('plugins/products::base.short_code_name'),
    //                 trans('plugins/products::base.short_code_description'),
    //                 [$this, 'renderBlogPosts']
    //             )
    //             ->setAdminConfig(
    //                 $shortcodeName,
    //                 function (array $attributes) {
    //                     $categories = ProductCategory::query()
    //                         ->wherePublished()
    //                         ->pluck('name', 'id')
    //                         ->all();

    //                     return ShortcodeForm::createFromArray($attributes)
    //                         ->withLazyLoading()
    //                         ->add('paginate', 'number', [
    //                             'label' => trans('plugins/products::base.number_posts_per_page'),
    //                             'attr' => [
    //                                 'placeholder' => trans('plugins/products::base.number_posts_per_page'),
    //                             ],
    //                         ])
    //                         ->add(
    //                             'category_ids[]',
    //                             SelectField::class,
    //                             SelectFieldOption::make()
    //                                 ->label(__('Select categories'))
    //                                 ->choices($categories)
    //                                 ->when(Arr::get($attributes, 'category_ids'), function (SelectFieldOption $option, $categoriesIds) {
    //                                     $option->selected(explode(',', $categoriesIds));
    //                                 })
    //                                 ->multiple()
    //                                 ->searchable()
    //                                 ->helperText(__('Leave categories empty if you want to show posts from all categories.'))
    //                                 ->toArray()
    //                         );
    //                 }
    //             );
    //     }

    //     $this->app['events']->listen(RenderingThemeOptionSettings::class, function () {
    //         add_action(RENDERING_THEME_OPTIONS_PAGE, [$this, 'addThemeOptions'], 35);
    //     });

    // }

    public function registerMenuOptions(): void
    {
        if (Auth::guard()->user()->hasPermission('categories.index')) {
            Menu::registerMenuOptions(ProductCategory::class, trans('plugins/products::categories.menu'));
        }
    }

    public function addAdditionNameToPageName(?string $name, Page $page): ?string
    {
        if ($page->getKey() == $this->getBlogPageId()) {
            $subTitle = Html::tag('span', trans('plugins/products::base.blog_page'), ['class' => 'additional-page-name'])
                ->toHtml();

            if (Str::contains($name, ' —')) {
                return $name . ', ' . $subTitle;
            }

            return $name . ' —' . $subTitle;
        }

        return $name;
    }

}
