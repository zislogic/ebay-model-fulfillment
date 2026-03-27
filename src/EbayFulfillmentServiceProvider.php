<?php

declare(strict_types=1);

namespace Zislogic\Ebay\Model\Fulfillment;

use Illuminate\Support\ServiceProvider;

final class EbayFulfillmentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'ebay-fulfillment-migrations');

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
