<?php

namespace Cryptoenter\TronIndexer\Api;

use Cryptoenter\TronIndexer\Http\HttpClient;

class AccountApi
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * GET /api/v1/trx/account/{address}/validate
     */
    public function validateAddress(string $address): array
    {
        return $this->http->get('/api/v1/trx/account/' . $address . '/validate');
    }

    /**
     * GET /api/v1/trx/account/{address}
     */
    public function getAccount(string $address): array
    {
        return $this->http->get('/api/v1/trx/account/' . $address);
    }

    /**
     * GET /api/v1/trx/account/{address}/balance
     */
    public function getAccountBalance(string $address): array
    {
        return $this->http->get('/api/v1/trx/account/' . $address . '/balance');
    }

    /**
     * POST /api/v1/trx/account/
     * @param string|null $mnemonic Optional BIP39 mnemonic
     */
    public function createAddress(?string $mnemonic = null): array
    {
        $payload = [];
        if ($mnemonic !== null && $mnemonic !== '') {
            $payload['mnemonic'] = $mnemonic;
        }
        return $this->http->post('/api/v1/trx/account/', $payload);
    }

    /**
     * POST /api/v1/trx/account/privatekey
     */
    public function generatePrivateKey(string $mnemonic): array
    {
        return $this->http->post('/api/v1/trx/account/privatekey', [
            'mnemonic' => $mnemonic,
        ]);
    }

    /**
     * POST /api/v1/trx/account/send
     */
    public function sendTRX(string $privateKey, string $toAddress, int $amount): array
    {
        return $this->http->post('/api/v1/trx/account/send', [
            'private_key' => $privateKey,
            'to_address' => $toAddress,
            'amount' => $amount,
        ]);
    }

    /**
     * POST /api/v1/trx/account/send/usdt
     */
    public function sendUsdt(string $privateKey, string $toAddress, float $amount, ?int $feeLimit = null): array
    {
        $payload = [
            'private_key' => $privateKey,
            'to_address' => $toAddress,
            'amount' => $amount,
        ];
        if ($feeLimit !== null) {
            $payload['fee_limit'] = $feeLimit;
        }
        return $this->http->post('/api/v1/trx/account/send/usdt', $payload);
    }
}
