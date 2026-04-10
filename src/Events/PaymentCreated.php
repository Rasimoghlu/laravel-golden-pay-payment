<?php

namespace Sarkhanrasimoghlu\GoldenPay\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly string $paymentKey,
        public readonly string $orderId,
        public readonly float $amount,
        public readonly string $status = 'pending',
        public readonly string $payPageUrl = '',
        public readonly array $rawResponse = [],
    ) {}
}
