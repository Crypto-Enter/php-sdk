<?php

namespace Cryptoenter\TronIndexer\Http;

use Cryptoenter\TronIndexer\Exceptions\ApiException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\GuzzleException;

class HttpClient
{
    private ClientInterface $client;
    private ?string $apiKey;

    public function __construct(string $baseUri, ?string $apiKey = null, ?ClientInterface $client = null)
    {
        $this->apiKey = $apiKey;
        $this->client = $client ?? new GuzzleClient([
            'base_uri' => rtrim($baseUri, '/'),
            'http_errors' => true,
            'timeout' => 30.0,
        ]);
    }

    public function get(string $uri, array $query = []): array
    {
        return $this->request('GET', $uri, ['query' => $query]);
    }

    public function post(string $uri, array $body = []): array
    {
        return $this->request('POST', $uri, ['json' => $body]);
    }

    public function put(string $uri, array $body = []): array
    {
        return $this->request('PUT', $uri, ['json' => $body]);
    }

    public function delete(string $uri, array $query = []): array
    {
        return $this->request('DELETE', $uri, ['query' => $query]);
    }

    /**
     * @throws ApiException
     */
    public function request(string $method, string $uri, array $options = []): array
    {
        $headers = [
            'Accept' => 'application/json',
        ];
        if ($this->apiKey) {
            $headers['X-API-Key'] = $this->apiKey;
        }
        $options['headers'] = ($options['headers'] ?? []) + $headers;

        try {
            $response = $this->client->request($method, $uri, $options);
            $status = $response->getStatusCode();
            if ($status === 204) {
                return [];
            }
            $body = (string) $response->getBody();
            if ($body === '') {
                return [];
            }
            $decoded = json_decode($body, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return ['raw' => $body];
            }
            return is_array($decoded) ? $decoded : [];
        } catch (BadResponseException $e) {
            $response = $e->getResponse();
            if ($response) {
                throw ApiException::fromResponse($response, 'API responded with an error');
            }
            throw new ApiException($e->getMessage());
        } catch (GuzzleException $e) {
            throw new ApiException($e->getMessage());
        }
    }
}
