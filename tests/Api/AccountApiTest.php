<?php

namespace Cryptoenter\TronIndexer\Tests\Api;

use Cryptoenter\TronIndexer\Api\AccountApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use PHPUnit\Framework\TestCase;

class AccountApiTest extends TestCase
{
    private function mockHttp(array $methods = ['get','post']): HttpClient
    {
        return $this->getMockBuilder(HttpClient::class)
            ->disableOriginalConstructor()
            ->onlyMethods($methods)
            ->getMock();
    }

    public function testValidateAddress(): void
    {
        $http = $this->mockHttp(['get']);
        $address = 'TLWKe...';
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/account/' . $address . '/validate')
            ->willReturn(['address' => $address, 'is_valid' => true]);

        $api = new AccountApi($http);
        $this->assertSame(['address' => $address, 'is_valid' => true], $api->validateAddress($address));
    }

    public function testGetAccount(): void
    {
        $http = $this->mockHttp(['get']);
        $address = 'TLWKe...';
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/account/' . $address)
            ->willReturn(['address' => $address]);

        $api = new AccountApi($http);
        $this->assertSame(['address' => $address], $api->getAccount($address));
    }

    public function testGetAccountBalance(): void
    {
        $http = $this->mockHttp(['get']);
        $address = 'TLWKe...';
        $http->expects($this->once())
            ->method('get')
            ->with('/api/v1/trx/account/' . $address . '/balance')
            ->willReturn(['address' => $address, 'balance' => 0]);

        $api = new AccountApi($http);
        $this->assertSame(['address' => $address, 'balance' => 0], $api->getAccountBalance($address));
    }

    public function testCreateAddressWithoutMnemonic(): void
    {
        $http = $this->mockHttp(['post']);
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/account/', [])
            ->willReturn(['address' => 'T...']);

        $api = new AccountApi($http);
        $this->assertSame(['address' => 'T...'], $api->createAddress());
    }

    public function testCreateAddressWithMnemonic(): void
    {
        $http = $this->mockHttp(['post']);
        $mnemonic = 'abandon ... about';
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/account/', ['mnemonic' => $mnemonic])
            ->willReturn(['address' => 'T...']);

        $api = new AccountApi($http);
        $this->assertSame(['address' => 'T...'], $api->createAddress($mnemonic));
    }

    public function testGeneratePrivateKey(): void
    {
        $http = $this->mockHttp(['post']);
        $mnemonic = 'abandon ... about';
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/account/privatekey', ['mnemonic' => $mnemonic])
            ->willReturn(['private_key' => '0x...']);

        $api = new AccountApi($http);
        $this->assertSame(['private_key' => '0x...'], $api->generatePrivateKey($mnemonic));
    }

    public function testSendTRX(): void
    {
        $http = $this->mockHttp(['post']);
        $payload = ['private_key' => 'k','to_address' => 'TTo...','amount' => 1000000];
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/account/send', $payload)
            ->willReturn(['success' => true]);

        $api = new AccountApi($http);
        $this->assertSame(['success' => true], $api->sendTRX($payload['private_key'], $payload['to_address'], $payload['amount']));
    }

    public function testSendUsdtWithoutFeeLimit(): void
    {
        $http = $this->mockHttp(['post']);
        $payload = ['private_key' => 'k','to_address' => 'TTo...','amount' => 5.75];
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/account/send/usdt', $payload)
            ->willReturn(['success' => true]);

        $api = new AccountApi($http);
        $this->assertSame(['success' => true], $api->sendUsdt($payload['private_key'], $payload['to_address'], $payload['amount']));
    }

    public function testSendUsdtWithFeeLimit(): void
    {
        $http = $this->mockHttp(['post']);
        $payload = ['private_key' => 'k','to_address' => 'TTo...','amount' => 5.75,'fee_limit' => 30000000];
        $http->expects($this->once())
            ->method('post')
            ->with('/api/v1/trx/account/send/usdt', $payload)
            ->willReturn(['success' => true]);

        $api = new AccountApi($http);
        $this->assertSame(['success' => true], $api->sendUsdt($payload['private_key'], $payload['to_address'], $payload['amount'], $payload['fee_limit']));
    }
}
