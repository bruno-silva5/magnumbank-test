<?php

namespace App\Http\Controllers\Api2;

use App\Services\FipeService;

class Controller
{
    function __construct(private FipeService $fipeService) {}

    public function getBrandsFromQueue()
    {
        $brands = $this->fipeService->getBrandsFromQueue();
        return response()->json($brands);
    }

    public function getModelsFromQueueBrands()
    {
        $models = $this->fipeService->getModelsFromQueueBrands();
        return response()->json($models);
    }

    public function storeBrandModelsFromQueueBrands() 
    {
        $this->fipeService->storeBrandModelsFromQueueBrands();
        return response()->json(['message' => 'Marcas e modelos armazenados com sucesso']);
    }
}
