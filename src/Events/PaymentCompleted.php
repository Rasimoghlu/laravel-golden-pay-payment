<?php

namespace Sarkhanrasimoghlu\GoldenPay\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly string $paymentKey,
        public readonly string $merchantName,
        public readonly int $amount,
        public readonly ?string $cardNumber = null,
        public readonly ?string $rrn = null,
        public readonly ?string $paymentDate = null,
        public readonly array $rawResponse = [],
    ) {}
}
