<?php

namespace App\Http\Controllers\Api1;

use App\Services\FipeService;

class Controller
{
    function __construct(private FipeService $fipeService) {}

    public function getBrandsFromApi() {
        $brands = $this->fipeService->getBrandsFromApi();
        return response()->json($brands);
    }

    public function getBrandsFromDatabase()
    {
        $brands = $this->fipeService->getBrandsFromDatabase();
        return response()->json($brands);
    }

    public function getBrandModelsFromDatabase($brandId)
    {
        $models = $this->fipeService->getModelsFromDatabase($brandId);
        return response()->json($models);
    }

    public function updateBrandModel(int $modelId)
    {
        $data = request()->validate([
            'name' => 'required|string|max:255',
            'observation' => 'nullable|string|max:255',
        ]);

        $updatedModel = $this->fipeService->updateBrandModel($modelId, $data);
        if (!$updatedModel) {
            return response()->json(['message' => 'Model not found'], 404);
        }

        return response()->json($updatedModel);
    }
}
