<?php

namespace Botble\Products\Repositories\Eloquent;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Products\Repositories\Interfaces\BrandInterface;
use Botble\Support\Repositories\Eloquent\RepositoriesAbstract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BrandRepository extends RepositoriesAbstract implements BrandInterface
{
    public function getSearch(?string $keyword, int $limit = 10, int $paginate = 10): Collection|LengthAwarePaginator
    {
        $keyword = trim((string) $keyword);

        $query = $this->model
            ->newQuery()
            ->where('status', BaseStatusEnum::PUBLISHED);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'LIKE', '%' . $keyword . '%');
            });
        }

        if ($paginate > 0) {
            return $query->paginate($paginate);
        }

        return $query->limit($limit)->get();
    }
}
