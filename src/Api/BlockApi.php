<?php

namespace Cryptoenter\TronIndexer\Api;

use Cryptoenter\TronIndexer\Http\HttpClient;

class BlockApi
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * GET /api/v1/trx/block/last
     */
    public function getLastBlock(): array
    {
        return $this->http->get('/api/v1/trx/block/last');
    }

    /**
     * GET /api/v1/trx/block/{blockNumber}
     */
    public function getBlockByNumber(int $blockNumber): array
    {
        return $this->http->get('/api/v1/trx/block/' . $blockNumber);
    }

    /**
     * GET /api/v1/trx/block/hash/{blockHash}
     */
    public function getBlockByHash(string $blockHash): array
    {
        return $this->http->get('/api/v1/trx/block/hash/' . $blockHash);
    }

    /**
     * GET /api/v1/trx/block/latest/{num}
     */
    public function getBlockByLatestNum(int $num): array
    {
        return $this->http->get('/api/v1/trx/block/latest/' . $num);
    }
}
