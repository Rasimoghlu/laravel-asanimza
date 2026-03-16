<?php

namespace Sarkhanrasimoghlu\AsanImza;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use Sarkhanrasimoghlu\AsanImza\Contracts\JsonRpcClientInterface;
use Sarkhanrasimoghlu\AsanImza\Exceptions\AsanImzaException;
use Sarkhanrasimoghlu\AsanImza\Exceptions\JsonRpcException;

class JsonRpcClient implements JsonRpcClientInterface
{
    public function __construct(
        private readonly ClientInterface $httpClient,
        private readonly string $baseUrl,
        private readonly LoggerInterface $logger,
        private readonly bool $loggingEnabled = true,
    ) {}

    public function call(string $method, array $params): mixed
    {
        $requestId = random_int(1, 999999);

        $payload = [
            'jsonrpc' => '2.0',
            'method' => $method,
            'params' => $params,
            'id' => $requestId,
        ];

        if ($this->loggingEnabled) {
            $this->logger->info('Asan İmza JSON-RPC request', [
                'method' => $method,
                'id' => $requestId,
            ]);
        }

        try {
            $response = $this->httpClient->request('POST', $this->baseUrl, [
                'json' => $payload,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);

            if (! is_array($body)) {
                throw new AsanImzaException(
                    message: 'Invalid JSON-RPC response: unable to parse response body',
                    context: ['raw_body' => (string) $response->getBody()],
                );
            }

            if (isset($body['error'])) {
                $exception = JsonRpcException::fromResponse($body['error']);

                if ($this->loggingEnabled) {
                    $this->logger->error('Asan İmza JSON-RPC error', [
                        'method' => $method,
                        'error_code' => $exception->getErrorCode(),
                        'error_message' => $exception->getErrorMessage(),
                    ]);
                }

                throw $exception;
            }

            if ($this->loggingEnabled) {
                $this->logger->info('Asan İmza JSON-RPC response', [
                    'method' => $method,
                    'id' => $requestId,
                ]);
            }

            return $body['result'] ?? null;
        } catch (GuzzleException $e) {
            if ($this->loggingEnabled) {
                $this->logger->error('Asan İmza HTTP error', [
                    'method' => $method,
                    'error' => $e->getMessage(),
                ]);
            }

            throw new AsanImzaException(
                message: "HTTP request failed: {$e->getMessage()}",
                previous: $e,
                context: ['method' => $method],
            );
        }
    }
}
