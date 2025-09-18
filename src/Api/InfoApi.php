<?php

namespace Cryptoenter\TronIndexer\Api;

use Cryptoenter\TronIndexer\Http\HttpClient;

class InfoApi
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * GET /api/v1/trx/health
     */
    public function health(): array
    {
        return $this->http->get('/api/v1/trx/health');
    }

    /**
     * GET /api/v1/trx/info
     */
    public function getNodeInfo(): array
    {
        return $this->http->get('/api/v1/trx/info');
    }
}
