<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\PaymentStatus;

final readonly class SubscriptionResponse
{
    public function __construct(
        public int $id,
        public int $amount,
        public PaymentStatus $status,
        public string $identifierKey,
        public ?string $description,
        public ?string $callbackUrl,
        public ?string $payUrl,
        public ?string $csCardId,
        public ?string $lastPaidDate,
        public ?string $key,
        public array $rawResponse = [],
    ) {}

    public static function fromApiResponse(array $response): self
    {
        return new self(
            id: (int) ($response['id'] ?? 0),
            amount: (int) ($response['amount'] ?? 0),
            status: PaymentStatus::tryFrom($response['status'] ?? '') ?? PaymentStatus::Pending,
            identifierKey: $response['identifierKey'] ?? '',
            description: $response['description'] ?? null,
            callbackUrl: $response['callbackUrl'] ?? null,
            payUrl: $response['payUrl'] ?? null,
            csCardId: $response['csCardId'] ?? null,
            lastPaidDate: $response['lastPaidDate'] ?? null,
            key: $response['key'] ?? null,
            rawResponse: $response,
        );
    }

    public function isActive(): bool
    {
        return $this->status === PaymentStatus::Success
            || strtoupper($this->rawResponse['status'] ?? '') === 'ACTIVE';
    }
}
