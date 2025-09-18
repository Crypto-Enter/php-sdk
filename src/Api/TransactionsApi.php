<?php

namespace Cryptoenter\TronIndexer\Api;

use Cryptoenter\TronIndexer\Http\HttpClient;

class TransactionsApi
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * GET /api/v1/trx/transactions/{hash}
     */
    public function getTransactionByHash(string $hash): array
    {
        return $this->http->get('/api/v1/trx/transactions/' . $hash);
    }
}
