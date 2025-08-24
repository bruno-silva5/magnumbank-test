<?php

namespace Tests\Feature\Mocks;

use App\Services\FipeServiceAPI;

class MockFipeServiceAPI extends FipeServiceAPI
{
    public function getBrandsFromApi(): array
    {
        return [
            ['codigo' => 1, 'nome' => 'Test Brand 1'],
            ['codigo' => 2, 'nome' => 'Test Brand 2']
        ];
    }

    public function getModelsByBrand(int $brandId): array
    {
        return [
            ['codigo' => $brandId . '01', 'nome' => "Test Model 1 for Brand $brandId"],
            ['codigo' => $brandId . '02', 'nome' => "Test Model 2 for Brand $brandId"]
        ];
    }
}
