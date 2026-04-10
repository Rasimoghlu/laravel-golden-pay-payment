<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\CardStatus;

final readonly class CardSaveResponse
{
    public function __construct(
        public string $cardKey,
        public ?string $cardToken,
        public ?string $payPage,
        public CardStatus $cardStatus,
        public ?string $pin,
        public ?string $phone,
        public ?string $fullName,
        public ?string $description,
        public array $rawResponse = [],
    ) {}

    public static function fromApiResponse(array $response): self
    {
        return new self(
            cardKey: $response['cardKey'] ?? '',
            cardToken: $response['cardToken'] ?? null,
            payPage: $response['payPage'] ?? null,
            cardStatus: CardStatus::tryFrom($response['cardStatus'] ?? '') ?? CardStatus::Pending,
            pin: $response['pin'] ?? null,
            phone: $response['phone'] ?? null,
            fullName: $response['fullName'] ?? null,
            description: $response['description'] ?? null,
            rawResponse: $response,
        );
    }
}
