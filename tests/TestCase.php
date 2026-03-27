<?php

declare(strict_types=1);

namespace Zislogic\Ebay\Model\Fulfillment\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Zislogic\Ebay\Connector\EbayConnectorServiceProvider;
use Zislogic\Ebay\Connector\Models\EbayCredential;
use Zislogic\Ebay\Model\Fulfillment\EbayFulfillmentServiceProvider;
use Zislogic\Ebay\Model\Fulfillment\Models\FulfillmentOrder;
use Zislogic\Ebay\Model\Fulfillment\Models\FulfillmentOrderLine;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $connectorMigrationsPath = dirname(__DIR__) . '/vendor/zislogic/ebay-connector/database/migrations';

        if (is_dir($connectorMigrationsPath)) {
            $this->loadMigrationsFrom($connectorMigrationsPath);
        }

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            EbayConnectorServiceProvider::class,
            EbayFulfillmentServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        $app['config']->set('cache.default', 'array');

        $app['config']->set('ebay.environment', 'sandbox');
        $app['config']->set('ebay.credentials.sandbox', [
            'client_id' => 'test-client-id',
            'client_secret' => 'test-client-secret',
            'redirect_uri' => 'http://localhost/ebay/oauth/callback',
        ]);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function createCredential(array $attributes = []): EbayCredential
    {
        return EbayCredential::query()->create(array_merge([
            'name' => 'Test Seller',
            'environment' => 'sandbox',
            'ebay_user_id' => 'test-seller-' . uniqid(),
            'refresh_token' => 'test-refresh-token-' . uniqid(),
            'refresh_token_expires_at' => now()->addDays(30),
            'is_active' => true,
        ], $attributes));
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function createOrder(int $credentialId, array $attributes = []): FulfillmentOrder
    {
        return FulfillmentOrder::query()->create(array_merge([
            'ebay_credential_id' => $credentialId,
            'order_id' => 'ORDER-' . uniqid(),
            'buyer_user_id' => 'buyer-' . uniqid(),
            'buyer_email' => 'buyer@example.com',
            'total_price' => '99.99',
            'currency' => 'GBP',
        ], $attributes));
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function createOrderLine(int $orderId, array $attributes = []): FulfillmentOrderLine
    {
        return FulfillmentOrderLine::query()->create(array_merge([
            'fulfillment_order_id' => $orderId,
            'line_item_id' => 'LINE-' . uniqid(),
            'item_id' => 'ITEM-' . uniqid(),
            'sku' => 'SKU-' . uniqid(),
            'title' => 'Test Product',
            'quantity' => 1,
            'unit_price' => '49.99',
            'currency' => 'GBP',
        ], $attributes));
    }
}
