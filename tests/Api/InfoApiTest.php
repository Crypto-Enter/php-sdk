<?php

namespace Cryptoenter\TronIndexer\Tests\Api;

use Cryptoenter\TronIndexer\Api\InfoApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use PHPUnit\Framework\TestCase;

class InfoApiTest extends TestCase
{
    private function mockHttp(): HttpClient
    {
        return $this->getMockBuilder(HttpClient::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get'])
            ->getMock();
    }

    public function testHealthCallsCorrectEndpoint(): void
    {
        $http = $this->mockHttp();
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/health')
            ->willReturn(['status' => 'ok']);

        $api = new InfoApi($http);
        $this->assertSame(['status' => 'ok'], $api->health());
    }

    public function testGetNodeInfoCallsCorrectEndpoint(): void
    {
        $http = $this->mockHttp();
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/info')
            ->willReturn(['node' => 'info']);

        $api = new InfoApi($http);
        $this->assertSame(['node' => 'info'], $api->getNodeInfo());
    }
}
