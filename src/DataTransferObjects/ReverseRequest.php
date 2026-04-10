<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Exceptions\InvalidPaymentException;

final readonly class ReverseRequest
{
    /**
     * @param string $paymentKey Payment key of the transaction to reverse
     * @param float $amount Amount to reverse (in major units, e.g. 12.23)
     */
    public function __construct(
        public string $paymentKey,
        public float $amount,
    ) {
        if (empty($this->paymentKey)) {
            throw InvalidPaymentException::emptyPaymentKey();
        }

        if ($this->amount <= 0) {
            throw InvalidPaymentException::invalidAmount($this->amount);
        }
    }

    public function getAmountInMinorUnits(): int
    {
        return (int) round((float) bcmul((string) $this->amount, '100', 2));
    }
}
