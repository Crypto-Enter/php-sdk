<?php

namespace Cryptoenter\TronIndexer\Tests;

use Cryptoenter\TronIndexer\Exceptions\ApiException;
use Cryptoenter\TronIndexer\Http\HttpClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class HttpClientTest extends TestCase
{
    private function makeClientMock(): ClientInterface
    {
        return $this->createMock(ClientInterface::class);
    }

    public function testGetReturnsDecodedJsonAndSetsHeaders(): void
    {
        $mock = $this->makeClientMock();
        $capturedOptions = null;
        $mock->expects($this->once())
            ->method('request')
            ->with(
                $this->equalTo('GET'),
                $this->equalTo('/endpoint'),
                $this->callback(function ($options) use (&$capturedOptions) {
                    $capturedOptions = $options;
                    return true;
                })
            )
            ->willReturn(new Response(200, [], json_encode(['ok' => true])));

        $client = new HttpClient('https://example.com', 'key123', $mock);
        $result = $client->get('/endpoint');

        $this->assertSame(['ok' => true], $result);
        $this->assertIsArray($capturedOptions);
        $this->assertArrayHasKey('headers', $capturedOptions);
        $this->assertSame('application/json', $capturedOptions['headers']['Accept'] ?? null);
        $this->assertSame('key123', $capturedOptions['headers']['X-API-Key'] ?? null);
    }

    public function test204NoContentReturnsEmptyArray(): void
    {
        $mock = $this->makeClientMock();
        $mock->method('request')->willReturn(new Response(204));

        $client = new HttpClient('https://example.com', null, $mock);
        $this->assertSame([], $client->get('/anything'));
    }

    public function testEmptyBodyReturnsEmptyArray(): void
    {
        $mock = $this->makeClientMock();
        $mock->method('request')->willReturn(new Response(200, [], ''));

        $client = new HttpClient('https://example.com', null, $mock);
        $this->assertSame([], $client->get('/anything'));
    }

    public function testNonJsonReturnsRawBody(): void
    {
        $mock = $this->makeClientMock();
        $mock->method('request')->willReturn(new Response(200, ['Content-Type' => 'text/plain'], 'Hello'));

        $client = new HttpClient('https://example.com', null, $mock);
        $this->assertSame(['raw' => 'Hello'], $client->get('/anything'));
    }

    public function testBadResponseExceptionIsConvertedToApiException(): void
    {
        $mock = $this->makeClientMock();
        $request = new Request('GET', '/err');
        $response = new Response(400, [], json_encode(['error' => 'invalid']));
        $mock->method('request')->willThrowException(new BadResponseException('Bad', $request, $response));

        $client = new HttpClient('https://example.com', null, $mock);

        try {
            $client->get('/err');
            $this->fail('Expected ApiException was not thrown');
        } catch (ApiException $e) {
            $this->assertSame(400, $e->getStatusCode());
            $this->assertSame(['error' => 'invalid'], $e->getResponseBody());
        }
    }

    public function testOtherGuzzleExceptionIsConvertedToApiException(): void
    {
        $mock = $this->makeClientMock();
        $mock->method('request')->willThrowException(new TransferException('Network error'));

        $client = new HttpClient('https://example.com', null, $mock);

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Network error');
        $client->get('/err');
    }
}
