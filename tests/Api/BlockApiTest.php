<?php

namespace Cryptoenter\TronIndexer\Tests\Api;

use Cryptoenter\TronIndexer\Api\BlockApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use PHPUnit\Framework\TestCase;

class BlockApiTest extends TestCase
{
    private function mockHttp(): HttpClient
    {
        return $this->getMockBuilder(HttpClient::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get'])
            ->getMock();
    }

    public function testGetLastBlock(): void
    {
        $http = $this->mockHttp();
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/block/last')
            ->willReturn(['number' => 1]);

        $api = new BlockApi($http);
        $this->assertSame(['number' => 1], $api->getLastBlock());
    }

    public function testGetBlockByNumber(): void
    {
        $http = $this->mockHttp();
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/block/123')
            ->willReturn(['id' => 'block123']);

        $api = new BlockApi($http);
        $this->assertSame(['id' => 'block123'], $api->getBlockByNumber(123));
    }

    public function testGetBlockByHash(): void
    {
        $http = $this->mockHttp();
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/block/hash/abc')
            ->willReturn(['id' => 'blockhash']);

        $api = new BlockApi($http);
        $this->assertSame(['id' => 'blockhash'], $api->getBlockByHash('abc'));
    }

    public function testGetBlockByLatestNum(): void
    {
        $http = $this->mockHttp();
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/block/latest/3')
            ->willReturn(['block' => []]);

        $api = new BlockApi($http);
        $this->assertSame(['block' => []], $api->getBlockByLatestNum(3));
    }
}
