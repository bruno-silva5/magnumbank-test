<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Services\FipeServiceAPI;
use App\Jobs\BrandsJob;
use Tests\Feature\Mocks\MockFipeServiceAPI;
use Tests\Feature\Mocks\MockBrandsJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class Api2Test extends TestCase
{
    use RefreshDatabase;

    private $user;
    private $token;
    private $testBrands;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;

        // Bind our mock classes
        $this->app->bind(FipeServiceAPI::class, MockFipeServiceAPI::class);
        
        // Define test data
        $this->testBrands = [
            ['codigo' => 1, 'nome' => 'Test Brand 1'],
            ['codigo' => 2, 'nome' => 'Test Brand 2']
        ];

        // Mock Redis facade
        Redis::shouldReceive('set')->andReturn(true);
        Redis::shouldReceive('get')->andReturn(json_encode($this->testBrands));
    }

    protected function tearDown(): void
    {
        Cache::flush();
        parent::tearDown();
    }

    public function test_can_get_brands_from_queue(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/2/brands');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['codigo', 'nome']
            ])
            ->assertJson([
                ['codigo' => 1, 'nome' => 'Test Brand 1'],
                ['codigo' => 2, 'nome' => 'Test Brand 2']
            ]);
    }

    public function test_can_get_models_from_queue_brands(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/2/models');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'codigo',
                    'nome',
                    'models' => [
                        '*' => ['codigo', 'nome']
                    ]
                ]
            ]);
    }

    public function test_can_store_brand_models_from_queue_brands(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/2/store-brand-models');

        $response->assertStatus(200);
        
        // Verify that brands and models were stored in the database
        $this->assertDatabaseHas('car_brands', [
            'api_code' => 1,
            'name' => 'Test Brand 1'
        ]);
        
        $this->assertDatabaseHas('car_brands', [
            'api_code' => 2,
            'name' => 'Test Brand 2'
        ]);
    }

    public function test_unauthorized_access_is_rejected(): void
    {
        $response = $this->getJson('/api/2/brands');

        $response->assertStatus(401);
    }
}
