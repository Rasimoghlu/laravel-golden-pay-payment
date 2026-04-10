<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\StatusCode;

final readonly class ReverseResponse
{
    public function __construct(
        public StatusCode $statusCode,
        public string $statusMessage,
        public string $paymentKey,
        public string $merchantName,
        public int $amount,
        public ?string $cardNumber,
        public ?string $rrn,
        public ?string $paymentDate,
        public ?string $description,
        public array $rawResponse = [],
    ) {}

    public static function fromApiResponse(array $response): self
    {
        $status = $response['status'] ?? [];

        return new self(
            statusCode: StatusCode::tryFrom((int) ($status['code'] ?? 0)) ?? StatusCode::InternalException,
            statusMessage: $status['message'] ?? '',
            paymentKey: $response['paymentKey'] ?? '',
            merchantName: $response['merchantName'] ?? '',
            amount: (int) ($response['amount'] ?? 0),
            cardNumber: $response['cardNumber'] ?? null,
            rrn: $response['rrn'] ?? null,
            paymentDate: $response['paymentDate'] ?? null,
            description: $response['description'] ?? null,
            rawResponse: $response,
        );
    }

    public function isSuccessful(): bool
    {
        return $this->statusCode === StatusCode::PaymentReversed;
    }
}
