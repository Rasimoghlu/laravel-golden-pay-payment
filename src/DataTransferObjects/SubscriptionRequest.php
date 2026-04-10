<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\Language;
use Sarkhanrasimoghlu\GoldenPay\Exceptions\InvalidPaymentException;

final readonly class SubscriptionRequest
{
    /**
     * @param float $amount Subscription amount (in major units, e.g. 10.00)
     * @param string $identifierKey Unique customer identifier
     * @param string $callbackUrl URL for receiving payment result callbacks
     * @param string $phone Subscriber phone in international format
     * @param string $fullName Subscriber full name
     * @param string $description Subscription description
     * @param string|null $cardToken Existing card token (null if card needs to be saved first)
     * @param Language $language Language
     */
    public function __construct(
        public float $amount,
        public string $identifierKey,
        public string $callbackUrl,
        public string $phone,
        public string $fullName,
        public string $description = '',
        public ?string $cardToken = null,
        public Language $language = Language::AZ,
    ) {
        if ($this->amount <= 0) {
            throw InvalidPaymentException::invalidAmount($this->amount);
        }
    }

    public function getAmountInMinorUnits(): int
    {
        return (int) round((float) bcmul((string) $this->amount, '100', 2));
    }
}
