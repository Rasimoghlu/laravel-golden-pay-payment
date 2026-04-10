<?php

namespace Sarkhanrasimoghlu\GoldenPay\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Sarkhanrasimoghlu\GoldenPay\Contracts\ConfigurationInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\HttpClientInterface;
use Sarkhanrasimoghlu\GoldenPay\Exceptions\HttpException;

class GuzzleHttpClient implements HttpClientInterface
{
    private Client $client;

    public function __construct(
        private readonly ConfigurationInterface $configuration,
        ?Client $client = null,
    ) {
        $this->client = $client ?? new Client([
            'base_uri' => rtrim($this->configuration->getBaseUrl(), '/') . '/',
            'timeout' => $this->configuration->getTimeout(),
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function post(string $endpoint, array $data): array
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    public function postWithBasicAuth(string $endpoint, array $data): array
    {
        return $this->request('POST', $endpoint, [
            'json' => $data,
            'auth' => $this->basicAuthCredentials(),
        ]);
    }

    public function get(string $endpoint, array $params = []): array
    {
        return $this->request('GET', $endpoint, ['query' => $params]);
    }

    public function getWithBasicAuth(string $endpoint, array $params = []): array
    {
        return $this->request('GET', $endpoint, [
            'query' => $params,
            'auth' => $this->basicAuthCredentials(),
        ]);
    }

    public function deleteWithBasicAuth(string $endpoint): array
    {
        return $this->request('DELETE', $endpoint, [
            'auth' => $this->basicAuthCredentials(),
        ]);
    }

    public function patchWithBasicAuth(string $endpoint, array $data = []): array
    {
        return $this->request('PATCH', $endpoint, [
            'json' => $data,
            'auth' => $this->basicAuthCredentials(),
        ]);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function basicAuthCredentials(): array
    {
        return [
            $this->configuration->getBasicAuthUsername(),
            $this->configuration->getBasicAuthPassword(),
        ];
    }

    private function request(string $method, string $endpoint, array $options): array
    {
        $url = ltrim($endpoint, '/');

        try {
            $response = $this->client->request($method, $url, $options);
            $body = (string) $response->getBody();

            if (empty($body)) {
                return [];
            }

            $decoded = json_decode($body, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw HttpException::invalidResponse('Response is not valid JSON');
            }

            return $decoded;
        } catch (ConnectException $e) {
            throw HttpException::connectionFailed(
                $this->configuration->getBaseUrl() . '/' . $url,
                $e,
            );
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $statusCode = $e->getResponse()->getStatusCode();
                $body = (string) $e->getResponse()->getBody();

                $decoded = json_decode($body, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }

                throw HttpException::serverError($statusCode, $body);
            }

            throw HttpException::connectionFailed(
                $this->configuration->getBaseUrl() . '/' . $url,
                $e,
            );
        }
    }
}
