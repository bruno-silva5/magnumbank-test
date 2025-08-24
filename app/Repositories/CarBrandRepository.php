<?php

namespace App\Repositories;

use App\Models\CarBrand;
use Illuminate\Database\Eloquent\Collection;

class CarBrandRepository extends BaseRepository
{
    public function __construct(CarBrand $model)
    {
        $this->model = $model;
    }

    public function findByApiCode(string $apiCode): ?CarBrand
    {
        return $this->model->where('api_code', $apiCode)->first();
    }

    public function getAllWithModels(): Collection
    {
        return $this->model->with('models')->get();
    }
}
