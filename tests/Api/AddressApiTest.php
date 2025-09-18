<?php

namespace Cryptoenter\TronIndexer\Tests\Api;

use Cryptoenter\TronIndexer\Api\AddressApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use PHPUnit\Framework\TestCase;

class AddressApiTest extends TestCase
{
    private function mockHttp(): HttpClient
    {
        return $this->getMockBuilder(HttpClient::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get'])
            ->getMock();
    }

    public function testGetTransactionsByAddressWithDefaults(): void
    {
        $http = $this->mockHttp();
        $address = 'TLWKe...';
        $expectedQuery = ['page' => 1, 'per_page' => 20, 'currency' => 'all'];
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/address/' . $address . '/transactions', $expectedQuery)
            ->willReturn(['transactions' => []]);

        $api = new AddressApi($http);
        $this->assertSame(['transactions' => []], $api->getTransactionsByAddress($address));
    }

    public function testGetTransactionsByAddressWithCustomParams(): void
    {
        $http = $this->mockHttp();
        $address = 'TLWKe...';
        $expectedQuery = ['page' => 2, 'per_page' => 50, 'currency' => 'trx'];
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/address/' . $address . '/transactions', $expectedQuery)
            ->willReturn(['transactions' => []]);

        $api = new AddressApi($http);
        $this->assertSame(['transactions' => []], $api->getTransactionsByAddress($address, 2, 50, 'trx'));
    }
}
