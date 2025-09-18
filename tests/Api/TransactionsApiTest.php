<?php

namespace Cryptoenter\TronIndexer\Tests\Api;

use Cryptoenter\TronIndexer\Api\TransactionsApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use PHPUnit\Framework\TestCase;

class TransactionsApiTest extends TestCase
{
    private function mockHttp(): HttpClient
    {
        return $this->getMockBuilder(HttpClient::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get'])
            ->getMock();
    }

    public function testGetTransactionByHash(): void
    {
        $http = $this->mockHttp();
        $hash = 'aa451147';
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/transactions/' . $hash)
            ->willReturn(['tx_id' => $hash]);

        $api = new TransactionsApi($http);
        $this->assertSame(['tx_id' => $hash], $api->getTransactionByHash($hash));
    }
}
