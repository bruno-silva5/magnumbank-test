<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FipeServiceAPI
{
    public function getBrandsFromApi(): array
    {
        $response = Http::get('https://parallelum.com.br/fipe/api/v1/carros/marcas');
        $data = $response->json();
        return $data;
    }

    public function getModelsByBrand(int $brandId): array
    {
        $response = Http::get("https://parallelum.com.br/fipe/api/v1/carros/marcas/{$brandId}/modelos");
        $data = $response->json();
        return $data['modelos'];
    }
}
