<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\PaymentStatus;

final readonly class CardPayResponse
{
    public function __construct(
        public int $amount,
        public string $key,
        public ?string $cardType,
        public string $merchantName,
        public ?string $cardNumber,
        public string $language,
        public ?string $description,
        public PaymentStatus $status,
        public array $rawResponse = [],
    ) {}

    public static function fromApiResponse(array $response): self
    {
        return new self(
            amount: (int) ($response['amount'] ?? 0),
            key: $response['key'] ?? '',
            cardType: $response['cardType'] ?? null,
            merchantName: $response['merchantName'] ?? '',
            cardNumber: $response['cardNumber'] ?? null,
            language: $response['lang'] ?? '',
            description: $response['description'] ?? null,
            status: PaymentStatus::tryFrom($response['status'] ?? '') ?? PaymentStatus::Failed,
            rawResponse: $response,
        );
    }

    public function isSuccessful(): bool
    {
        return $this->status->isSuccessful();
    }
}
