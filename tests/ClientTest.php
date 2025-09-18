<?php

namespace Cryptoenter\TronIndexer\Tests;

use Cryptoenter\TronIndexer\Api\AccountApi;
use Cryptoenter\TronIndexer\Api\AddressApi;
use Cryptoenter\TronIndexer\Api\BlockApi;
use Cryptoenter\TronIndexer\Api\InfoApi;
use Cryptoenter\TronIndexer\Api\TransactionsApi;
use Cryptoenter\TronIndexer\Api\WebhooksApi;
use Cryptoenter\TronIndexer\Client;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{
    public function testApiAccessorsReturnInstances(): void
    {
        $client = new Client('https://example.com/', 'key');

        $this->assertInstanceOf(InfoApi::class, $client->info());
        $this->assertInstanceOf(BlockApi::class, $client->block());
        $this->assertInstanceOf(TransactionsApi::class, $client->transactions());
        $this->assertInstanceOf(AccountApi::class, $client->account());
        $this->assertInstanceOf(AddressApi::class, $client->address());
        $this->assertInstanceOf(WebhooksApi::class, $client->webhooks());
    }
}
