<?php

namespace Cryptoenter\TronIndexer\Exceptions;

use Exception;
use Psr\Http\Message\ResponseInterface;

class ApiException extends Exception
{
    private ?int $statusCode;
    private ?array $responseBody;

    public function __construct(string $message, ?int $statusCode = null, ?array $responseBody = null, ?Exception $previous = null)
    {
        $this->statusCode = $statusCode;
        $this->responseBody = $responseBody;
        parent::__construct($message, 0, $previous);
    }

    public static function fromResponse(ResponseInterface $response, string $message = 'API request failed'): self
    {
        $body = (string) $response->getBody();
        $decoded = null;
        if ($body !== '') {
            try {
                $decoded = json_decode($body, true);
            } catch (\Throwable $e) {
                $decoded = null;
            }
        }
        return new self($message, $response->getStatusCode(), is_array($decoded) ? $decoded : null);
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getResponseBody(): ?array
    {
        return $this->responseBody;
    }
}
