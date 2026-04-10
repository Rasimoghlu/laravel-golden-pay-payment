<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\Language;
use Sarkhanrasimoghlu\GoldenPay\Exceptions\InvalidPaymentException;

final readonly class CardPayRequest
{
    /**
     * @param float $amount Amount in major units (e.g. 20.00)
     * @param Language $language Language for payment
     * @param string $description Payment description
     */
    public function __construct(
        public float $amount,
        public Language $language = Language::AZ,
        public string $description = '',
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
