<?php

namespace Botble\Products\Http\Controllers\API;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Facades\BaseHelper;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Products\Http\Requests\BrandRequest;
use Botble\Products\Http\Requests\API\BrandApiRequest;
use Botble\Products\Http\Resources\BrandResource;
use Botble\Products\Http\Resources\ListBrandResource;
use Botble\Products\Models\Brand;
use Botble\Products\Repositories\Interfaces\BrandInterface;
use Botble\Slug\Facades\SlugHelper;
use Illuminate\Http\Request;
use Botble\ACL\Models\User;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BrandController extends BaseController
{
    public function __construct(protected BrandInterface $brandRepository)
    {
    }

    /**
     * List brands
     *
     * @group Products
     */
    public function index(Request $request)
    {
        $data = $this->brandRepository->advancedGet([
            'paginate' => [
                'per_page' => $request->integer('per_page', 10),
                'current_paged' => $request->integer('page', 1),
            ],
            'order_by' => ['order' => 'asc', 'id' => 'desc'],
        ]);

        return $this
            ->httpResponse()
            ->setData(ListBrandResource::collection($data))
            ->toApiResponse();
    }

    /**
     * Get brand by slug
     *
     * @group Products
     * @queryParam slug Find by slug of brand.
     */
    public function findBySlug(string $slug)
    {
        $brand = Brand::query()
            ->where('slug', $slug)
            ->first();

        if (! $brand) {
            return $this
                ->httpResponse()
                ->setError()
                ->setCode(404)
                ->setMessage('Not found');
        }

        return $this
            ->httpResponse()
            ->setData(new BrandResource($brand))
            ->toApiResponse();
    }

    /**
     * Store brand (API)
     *
     * @group Products
     */


    public function store(BrandApiRequest $request)
    {
        // ensure only admin user can store
        $userId = Auth::guard('web')->id(); // admin session
        if (! $userId) {
            return $this
                ->httpResponse()
                ->setError()
                ->setCode(Response::HTTP_UNAUTHORIZED)
                ->setMessage('Unauthorized');
        }

        $data = [
            ...$request->validated(),
            'author_id' => $userId,
            'author_type' => User::class,
        ];

        $brand = $this->brandRepository->createOrUpdate($data);

        return $this
            ->httpResponse()
            ->setData(new BrandResource($brand))
            ->setMessage(trans('core/base::notices.create_success_message'))
            ->toApiResponse();
    }

    /**
     * Update brand (API)
     *
     * @group Products
     */
    public function update(Brand $brand, BrandApiRequest $request)
    {
        $userId = Auth::guard('web')->id();
        if (! $userId) {
            return $this
                ->httpResponse()
                ->setError()
                ->setCode(401)
                ->setMessage('Unauthorized');
        }

        $brand->fill([
            ...$request->validated(),
            'author_id' => $userId,
            'author_type' => User::class,
        ]);

        $brand = $this->brandRepository->createOrUpdate($brand);

        return $this
            ->httpResponse()
            ->setData(new BrandResource($brand))
            ->setMessage(trans('core/base::notices.update_success_message'))
            ->toApiResponse();
    }

    public function getSearch(Request $request, BrandInterface $brandRepository)
    {
        $query = BaseHelper::stringify($request->input('q'));
        $brands = $brandRepository->getSearch($query);

        $data = [
            'items' => $brands,
            'query' => $query,
            'count' => $brands->count(),
        ];

        if ($data['count'] > 0) {
            return $this
                ->httpResponse()
                ->setData(apply_filters(BASE_FILTER_SET_DATA_SEARCH, $data));
        }

        return $this
            ->httpResponse()
            ->setError()
            ->setMessage(trans('core/base::layouts.no_search_result'));
    }

    public function getFilters(Request $request)
    {
        $filters = FilterBrand::setFilters($request->input());

        $data = $this->brandRepository->getFilters($filters);

        return $this
            ->httpResponse()
            ->setData(ListBrandResource::collection($data))
            ->toApiResponse();
    }
}
