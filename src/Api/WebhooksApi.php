<?php

namespace Cryptoenter\TronIndexer\Api;

use Cryptoenter\TronIndexer\Http\HttpClient;

class WebhooksApi
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * GET /api/v1/trx/webhooks
     */
    public function listWebhooks(): array
    {
        return $this->http->get('/api/v1/trx/webhooks');
    }

    /**
     * POST /api/v1/trx/webhooks
     * @param array{coin:string,webhook_url:string,addresses:array,is_active?:bool} $payload
     */
    public function createWebhook(array $payload): array
    {
        return $this->http->post('/api/v1/trx/webhooks', $payload);
    }

    /**
     * GET /api/v1/trx/webhooks/{webhook}
     */
    public function getWebhook(int $id): array
    {
        return $this->http->get('/api/v1/trx/webhooks/' . $id);
    }

    /**
     * PUT /api/v1/trx/webhooks/{webhook}
     * @param array{coin:string,webhook_url:string,addresses:array,is_active?:bool} $payload
     */
    public function updateWebhook(int $id, array $payload): array
    {
        return $this->http->put('/api/v1/trx/webhooks/' . $id, $payload);
    }

    /**
     * DELETE /api/v1/trx/webhooks/{webhook}
     */
    public function deleteWebhook(int $id): bool
    {
        $result = $this->http->delete('/api/v1/trx/webhooks/' . $id);
        // API returns 204 No Content; our HttpClient returns [] for 204
        return $result === [] || (isset($result['success']) && $result['success'] === true);
    }
}
