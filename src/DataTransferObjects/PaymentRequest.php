<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\CardType;
use Sarkhanrasimoghlu\GoldenPay\Enums\Language;
use Sarkhanrasimoghlu\GoldenPay\Exceptions\InvalidPaymentException;

final readonly class PaymentRequest
{
    /**
     * @param float $amount Transaction amount (e.g. 10.50)
     * @param string $description Additional data (product_id, order_id, etc.)
     * @param Language $language Language for payment page
     * @param CardType|null $cardType Payment method (null for regular, ap for Apple Pay, gp for Google Pay)
     * @param string $orderId Application-side order identifier for tracking
     */
    public function __construct(
        public float $amount,
        public string $description = '',
        public Language $language = Language::AZ,
        public ?CardType $cardType = null,
        public string $orderId = '',
    ) {
        if ($this->amount <= 0) {
            throw InvalidPaymentException::invalidAmount($this->amount);
        }

        if (strlen($this->description) > 500) {
            throw InvalidPaymentException::descriptionTooLong();
        }
    }

    /**
     * Golden Pay expects amount in minor units (qepik).
     * 1 AZN = 100, 12.23 AZN = 1223
     */
    public function getAmountInMinorUnits(): int
    {
        return (int) round((float) bcmul((string) $this->amount, '100', 2));
    }
}
