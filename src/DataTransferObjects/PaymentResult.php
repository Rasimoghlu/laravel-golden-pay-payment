<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\StatusCode;

final readonly class PaymentResult
{
    public function __construct(
        public StatusCode $statusCode,
        public string $statusMessage,
        public string $paymentKey,
        public string $merchantName,
        public int $amount,
        public int $checkCount,
        public ?string $paymentDate,
        public ?string $cardNumber,
        public ?string $language,
        public ?string $description,
        public ?string $rrn,
        public array $rawResponse = [],
    ) {}

    public static function fromApiResponse(array $response): self
    {
        $data = $response['paymentResult'] ?? $response;
        $status = $data['status'] ?? [];

        return new self(
            statusCode: StatusCode::tryFrom((int) ($status['code'] ?? 0)) ?? StatusCode::InternalException,
            statusMessage: $status['message'] ?? '',
            paymentKey: trim($data['paymentKey'] ?? ''),
            merchantName: $data['merchantName'] ?? '',
            amount: (int) ($data['amount'] ?? 0),
            checkCount: (int) ($data['checkCount'] ?? 0),
            paymentDate: $data['paymentDate'] ?? null,
            cardNumber: $data['cardNumber'] ?? null,
            language: $data['language'] ?? null,
            description: $data['description'] ?? null,
            rrn: $data['rrn'] ?? null,
            rawResponse: $response,
        );
    }

    public function isSuccessful(): bool
    {
        return $this->statusCode === StatusCode::Success;
    }

    /**
     * Amount in major currency units (e.g. AZN).
     */
    public function getAmountInMajorUnits(): float
    {
        return $this->amount / 100;
    }
}
