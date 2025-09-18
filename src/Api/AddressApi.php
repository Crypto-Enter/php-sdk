<?php

namespace Cryptoenter\TronIndexer\Api;

use Cryptoenter\TronIndexer\Http\HttpClient;

class AddressApi
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * GET /api/v1/trx/address/{address}/transactions
     * Query params: page, per_page, currency
     */
    public function getTransactionsByAddress(string $address, int $page = 1, int $perPage = 20, string $currency = 'all'): array
    {
        $query = [
            'page' => $page,
            'per_page' => $perPage,
            'currency' => $currency,
        ];
        return $this->http->get('/api/v1/trx/address/' . $address . '/transactions', $query);
    }
}
