<?php

namespace Cryptoenter\TronIndexer\Tests\Api;

use Cryptoenter\TronIndexer\Api\WebhooksApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use PHPUnit\Framework\TestCase;

class WebhooksApiTest extends TestCase
{
    private function mockHttp(array $methods = ['get','post','put','delete']): HttpClient
    {
        return $this->getMockBuilder(HttpClient::class)
            ->disableOriginalConstructor()
            ->onlyMethods($methods)
            ->getMock();
    }

    public function testListWebhooks(): void
    {
        $http = $this->mockHttp(['get']);
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/webhooks')
            ->willReturn(['data' => []]);

        $api = new WebhooksApi($http);
        $this->assertSame(['data' => []], $api->listWebhooks());
    }

    public function testCreateWebhook(): void
    {
        $http = $this->mockHttp(['post']);
        $payload = ['coin' => 'TRX', 'webhook_url' => 'https://cb', 'addresses' => ['T1'], 'is_active' => true];
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/webhooks', $payload)
            ->willReturn(['data' => ['id' => 1]]);

        $api = new WebhooksApi($http);
        $this->assertSame(['data' => ['id' => 1]], $api->createWebhook($payload));
    }

    public function testGetWebhook(): void
    {
        $http = $this->mockHttp(['get']);
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/webhooks/2')
            ->willReturn(['data' => ['id' => 2]]);

        $api = new WebhooksApi($http);
        $this->assertSame(['data' => ['id' => 2]], $api->getWebhook(2));
    }

    public function testUpdateWebhook(): void
    {
        $http = $this->mockHttp(['put']);
        $payload = ['coin' => 'TRX', 'webhook_url' => 'https://cb', 'addresses' => ['T1'], 'is_active' => false];
        $http->expects($this->once())
            ->method('put')
            ->with('/api/v1/trx/webhooks/3', $payload)
            ->willReturn(['data' => ['id' => 3, 'is_active' => false]]);

        $api = new WebhooksApi($http);
        $this->assertSame(['data' => ['id' => 3, 'is_active' => false]], $api->updateWebhook(3, $payload));
    }

    public function testDeleteWebhookReturnsTrueOnNoContent(): void
    {
        $http = $this->mockHttp(['delete']);
        $http->expects($this->once())
            ->method('delete')
            ->with('/api/v1/trx/webhooks/4')
            ->willReturn([]);

        $api = new WebhooksApi($http);
        $this->assertTrue($api->deleteWebhook(4));
    }

    public function testDeleteWebhookReturnsTrueOnSuccessFlag(): void
    {
        $http = $this->mockHttp(['delete']);
        $http->expects($this->once())
            ->method('delete')
            ->with('/api/v1/trx/webhooks/5')
            ->willReturn(['success' => true]);

        $api = new WebhooksApi($http);
        $this->assertTrue($api->deleteWebhook(5));
    }
}
