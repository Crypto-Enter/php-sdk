<?php

namespace Cryptoenter\TronIndexer;

use Cryptoenter\TronIndexer\Api\AccountApi;
use Cryptoenter\TronIndexer\Api\AddressApi;
use Cryptoenter\TronIndexer\Api\BlockApi;
use Cryptoenter\TronIndexer\Api\InfoApi;
use Cryptoenter\TronIndexer\Api\TransactionsApi;
use Cryptoenter\TronIndexer\Api\WebhooksApi;
use Cryptoenter\TronIndexer\Http\HttpClient;
use GuzzleHttp\ClientInterface;

class Client
{
    public const DEFAULT_BASE_URI = 'https://cryptoenter.io';

    private HttpClient $http;
    private InfoApi $infoApi;
    private BlockApi $blockApi;
    private TransactionsApi $transactionsApi;
    private AccountApi $accountApi;
    private AddressApi $addressApi;
    private WebhooksApi $webhooksApi;

    public function __construct(?string $baseUri = null, ?string $apiKey = null, ?ClientInterface $guzzleClient = null)
    {
        $baseUri = $baseUri ? rtrim($baseUri, '/') : self::DEFAULT_BASE_URI;
        $this->http = new HttpClient($baseUri, $apiKey, $guzzleClient);

        $this->infoApi = new InfoApi($this->http);
        $this->blockApi = new BlockApi($this->http);
        $this->transactionsApi = new TransactionsApi($this->http);
        $this->accountApi = new AccountApi($this->http);
        $this->addressApi = new AddressApi($this->http);
        $this->webhooksApi = new WebhooksApi($this->http);
    }

    public function info(): InfoApi
    {
        return $this->infoApi;
    }

    public function block(): BlockApi
    {
        return $this->blockApi;
    }

    public function transactions(): TransactionsApi
    {
        return $this->transactionsApi;
    }

    public function account(): AccountApi
    {
        return $this->accountApi;
    }

    public function address(): AddressApi
    {
        return $this->addressApi;
    }

    public function webhooks(): WebhooksApi
    {
        return $this->webhooksApi;
    }
}
