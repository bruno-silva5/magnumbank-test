<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Redis;

class BrandsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private array $data)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Redis::set('brands', json_encode($this->data));
    }

    /**
     * Get stored brands from Redis
     */
    public static function getBrands(): array
    {
        $brands = Redis::get('brands');
        return $brands ? json_decode($brands, true) : [];
    }
}
