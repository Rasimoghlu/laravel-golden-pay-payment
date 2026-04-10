<?php

namespace Sarkhanrasimoghlu\GoldenPay\Contracts;

interface HttpClientInterface
{
    /**
     * Send a JSON POST request using hashCode authentication.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function post(string $endpoint, array $data): array;

    /**
     * Send a JSON POST request using Basic Auth.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function postWithBasicAuth(string $endpoint, array $data): array;

    /**
     * Send a GET request using query parameters.
     *
     * @param array<string, string> $params
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $params = []): array;

    /**
     * Send a GET request using Basic Auth.
     *
     * @param array<string, string> $params
     * @return array<string, mixed>
     */
    public function getWithBasicAuth(string $endpoint, array $params = []): array;

    /**
     * Send a DELETE request using Basic Auth.
     *
     * @return array<string, mixed>
     */
    public function deleteWithBasicAuth(string $endpoint): array;

    /**
     * Send a PATCH request using Basic Auth.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function patchWithBasicAuth(string $endpoint, array $data = []): array;
}
