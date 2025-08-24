<?php

namespace App\Repositories;

use App\Models\CarModel;
use Illuminate\Database\Eloquent\Collection;

class CarModelRepository extends BaseRepository
{
    public function __construct(CarModel $model)
    {
        $this->model = $model;
    }

    public function findByApiCode(string $apiCode): ?CarModel
    {
        return $this->model->where('api_code', $apiCode)->first();
    }

    public function getByBrandId(int $brandId): Collection
    {
        return $this->model->where('brand_id', $brandId)->get();
    }

    public function createMany(array $models): void
    {
        $now = now();

        $models = array_map(function ($model) use ($now) {
            $model['created_at'] = $now;
            $model['updated_at'] = $now;
            return $model;
        }, $models);

        $this->model->insert($models);
    }
}
