<?php

namespace App\Services;

use App\Jobs\BrandsJob;
use App\Repositories\CarBrandRepository;
use App\Repositories\CarModelRepository;

class FipeService
{
    function __construct(
        private FipeServiceAPI $fipeServiceAPI,
        private CarBrandRepository $brandRepository,
        private CarModelRepository $modelRepository
    ) {}

    public function getBrandsFromApi()
    {
        $brands = $this->fipeServiceAPI->getBrandsFromApi();
        BrandsJob::dispatch($brands);
        return $brands;
    }

    public function getBrandsFromQueue()
    {
        return BrandsJob::getBrands();
    }

    public function getModelsFromQueueBrands()
    {
        $brands = BrandsJob::getBrands();

        foreach ($brands as $key => $brand) {
            $brands[$key]['models'] = $this->fipeServiceAPI->getModelsByBrand($brand['codigo']);
        }

        return $brands;
    }

    public function storeBrandModelsFromQueueBrands()
    {
        $brandWithModels = $this->getModelsFromQueueBrands();
        \Log::info('Brand with models:', $brandWithModels);

        foreach ($brandWithModels as $brandData) {
            \Log::info('Processing brand:', $brandData);
            $brand = $this->brandRepository->findByApiCode($brandData['codigo']);

            if (!$brand) {
                \Log::info('Creating new brand:', [
                    'api_code' => $brandData['codigo'],
                    'name' => $brandData['nome']
                ]);
                $brand = $this->brandRepository->create([
                    'api_code' => $brandData['codigo'],
                    'name' => $brandData['nome']
                ]);
            }

            $existingModels = $this->modelRepository->getByBrandId($brand->id)
                ->pluck('api_code')
                ->toArray();

            $models = collect($brandData['models'])
                ->filter(function ($model) use ($existingModels) {
                    return !in_array($model['codigo'], $existingModels);
                })
                ->map(function ($model) use ($brand) {
                    return [
                        'api_code' => $model['codigo'],
                        'name' => $model['nome'],
                        'brand_id' => $brand->id
                    ];
                })
                ->toArray();

            if (!empty($models)) {
                $this->modelRepository->createMany($models);
            }
        }
    }

    public function getBrandsFromDatabase()
    {
        return $this->brandRepository->all();
    }

    public function getModelsFromDatabase($brandId)
    {
        $cacheKey = "brand_models_{$brandId}";
        
        return cache()->remember($cacheKey, now()->addHours(24), function () use ($brandId) {
            return $this->modelRepository->getByBrandId($brandId);
        });
    }

    public function updateBrandModel($modelId, $data)
    {
        $model = $this->modelRepository->find($modelId);
        if ($model) {
            $this->modelRepository->update($model->id, $data);
            
            cache()->forget("brand_models_{$model->brand_id}");
            
            return $model;
        }
        return null;
    }
}
