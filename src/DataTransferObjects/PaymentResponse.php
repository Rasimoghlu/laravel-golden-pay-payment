<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\StatusCode;

final readonly class PaymentResponse
{
    public function __construct(
        public StatusCode $statusCode,
        public string $statusMessage,
        public string $paymentKey,
        public string $payPageUrl,
        public array $rawResponse = [],
    ) {}

    public static function fromApiResponse(array $response, string $baseUrl): self
    {
        $status = $response['response']['status'] ?? [];
        $code = StatusCode::tryFrom((int) ($status['code'] ?? 0));
        $paymentKey = trim($response['response']['paymentKey'] ?? '');

        $payPageUrl = '';
        if (!empty($paymentKey)) {
            $payPageUrl = rtrim($baseUrl, '/') . '/pay/' . $paymentKey;
        }

        return new self(
            statusCode: $code ?? StatusCode::InternalException,
            statusMessage: $status['message'] ?? '',
            paymentKey: $paymentKey,
            payPageUrl: $payPageUrl,
            rawResponse: $response,
        );
    }

    public function isSuccessful(): bool
    {
        return $this->statusCode->isSuccessful() && !empty($this->paymentKey);
    }

    public static function failure(array $rawResponse = []): self
    {
        $status = $rawResponse['response']['status'] ?? $rawResponse['status'] ?? [];

        return new self(
            statusCode: StatusCode::tryFrom((int) ($status['code'] ?? 0)) ?? StatusCode::InternalException,
            statusMessage: $status['message'] ?? 'Unknown error',
            paymentKey: '',
            payPageUrl: '',
            rawResponse: $rawResponse,
        );
    }
}
