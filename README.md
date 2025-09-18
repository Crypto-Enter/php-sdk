# CryptoEnter Tron Indexer PHP SDK

Lightweight PHP SDK for the CryptoEnter Tron Indexer API. Uses Guzzle under the hood.

- OpenAPI reference: see `api-docs.yml` (provided in this repository)
- HTTP authentication: header `X-API-Key`

## Requirements
- PHP >= 8.0
- guzzlehttp/guzzle ^7.8 or ^8.0

## Installation

```bash
composer require cryptoenter/tron-indexer-sdk
```

If using from this repository directly, run `composer dump-autoload` after cloning.

## Quick start

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use Cryptoenter\TronIndexer\Client;

$client = new Client('https://cryptoenter.io', 'YOUR_API_KEY');

// Info
$health = $client->info()->health();
$nodeInfo = $client->info()->getNodeInfo();

// Blocks
$lastBlock = $client->block()->getLastBlock();
$blockByNumber = $client->block()->getBlockByNumber(75788788);
$blockByHash = $client->block()->getBlockByHash('00000000048471f4f94914a0bf4d7c3f6395a6edfa22fdbc9a36eb6f6f9508a0');
$latestBlocks = $client->block()->getBlockByLatestNum(3);

// Transactions
$tx = $client->transactions()->getTransactionByHash('aa451147fe9bc4514ebc6adc58582eabd480c2869a649571a9262d2e95dae9cd');

// Address
$txsByAddress = $client->address()->getTransactionsByAddress('TLWKepDBC8RZjAhtWyNqASyzgyVyHUuS7o', page: 1, perPage: 20, currency: 'all');

// Account
$isValid = $client->account()->validateAddress('TLWKepDBC8RZjAhtWyNqASyzgyVyHUuS7o');
$account = $client->account()->getAccount('TLWKepDBC8RZjAhtWyNqASyzgyVyHUuS7o');
$balance = $client->account()->getAccountBalance('TLWKepDBC8RZjAhtWyNqASyzgyVyHUuS7o');
$new = $client->account()->createAddress();
$fromMnemonic = $client->account()->generatePrivateKey('abandon abandon abandon abandon abandon abandon abandon abandon abandon abandon abandon about');
$sendTrx = $client->account()->sendTRX('PRIVATE_KEY_HEX', 'TFPn7vYQckxhKxhHX5CaAzWCnbYJCgG2DF', 1000000);
$sendUsdt = $client->account()->sendUsdt('PRIVATE_KEY_HEX', 'TFPn7vYQckxhKxhHX5CaAzWCnbYJCgG2DF', 5.75, 30000000);

// Webhooks
$list = $client->webhooks()->listWebhooks();
$created = $client->webhooks()->createWebhook([
    'coin' => 'TRX',
    'webhook_url' => 'https://example.com/webhook',
    'addresses' => ['TLWKepDBC8RZjAhtWyNqASyzgyVyHUuS7o'],
    'is_active' => true,
]);
$single = $client->webhooks()->getWebhook(1);
$updated = $client->webhooks()->updateWebhook(1, [
    'coin' => 'TRX',
    'webhook_url' => 'https://example.com/webhook',
    'addresses' => ['TLWKepDBC8RZjAhtWyNqASyzgyVyHUuS7o'],
    'is_active' => true,
]);
$deleted = $client->webhooks()->deleteWebhook(1); // bool
```

## Error handling
All HTTP errors throw `Cryptoenter\TronIndexer\Exceptions\ApiException`. The exception contains `getStatusCode()` and (when available) decoded `getResponseBody()`.

## Configuration
- Base URI defaults to `https://cryptoenter.io` as per the OpenAPI servers list. For local development, pass `http://localhost` as the first argument to `Client`.
- Provide your API key as the second argument; it will be sent in the `X-API-Key` header.

## Testing
- Install dev dependencies: `composer install`
- Run tests: `composer test` (or `vendor/bin/phpunit`)

## License
MIT
