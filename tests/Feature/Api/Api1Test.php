<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Services\FipeServiceAPI;
use App\Jobs\BrandsJob;
use Tests\Feature\Mocks\MockFipeServiceAPI;
use Tests\Feature\Mocks\MockBrandsJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class Api1Test extends TestCase
{
    use RefreshDatabase;

    private $user;
    private $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;

        // Bind our mock classes
        $this->app->bind(FipeServiceAPI::class, MockFipeServiceAPI::class);
        
        // Mock Redis facade
        Redis::shouldReceive('set')->andReturn(true);
        Redis::shouldReceive('get')->andReturn(json_encode([
            ['codigo' => 1, 'nome' => 'Test Brand 1'],
            ['codigo' => 2, 'nome' => 'Test Brand 2']
        ]));

        // Clear the cache
        Cache::flush();
    }

    protected function tearDown(): void
    {
        Cache::flush();
        parent::tearDown();
    }

    public function test_can_get_brands_from_api(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/1/api-brands');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['codigo', 'nome']
            ])
            ->assertJson([
                ['codigo' => 1, 'nome' => 'Test Brand 1'],
                ['codigo' => 2, 'nome' => 'Test Brand 2']
            ]);
    }

    public function test_can_get_brands_from_database(): void
    {
        $brands = CarBrand::factory()->count(3)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/1/brands');

        $response->assertStatus(200)
            ->assertJsonCount(3)
            ->assertJsonStructure([
                '*' => ['id', 'api_code', 'name']
            ]);
    }

    public function test_can_get_brand_models_from_database(): void
    {
        $brand = CarBrand::factory()->create();
        $models = CarModel::factory()->count(3)->create(['brand_id' => $brand->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/1/brands/{$brand->id}/models");

        $response->assertStatus(200)
            ->assertJsonCount(3)
            ->assertJsonStructure([
                '*' => ['id', 'api_code', 'name', 'observation']
            ]);
    }

    public function test_can_update_brand_model(): void
    {
        $brand = CarBrand::factory()->create();
        $model = CarModel::factory()->create(['brand_id' => $brand->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson("/api/1/brand-models/{$model->id}", [
            'name' => 'Updated Model Name',
            'observation' => 'Test observation'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('car_models', [
            'id' => $model->id,
            'name' => 'Updated Model Name',
            'observation' => 'Test observation'
        ]);
    }
}
