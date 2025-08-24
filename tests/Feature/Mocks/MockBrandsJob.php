<?php

namespace Tests\Feature\Mocks;

use App\Jobs\BrandsJob;
use Illuminate\Support\Facades\Cache;

class MockBrandsJob extends BrandsJob
{
    public static function dispatch($brands)
    {
        Cache::put('brands', json_encode($brands), 3600);
    }

    public static function getBrands(): array
    {
        return json_decode(Cache::get('brands', '[]'), true);
    }
}
