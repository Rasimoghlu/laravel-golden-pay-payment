<?php

namespace Sarkhanrasimoghlu\GoldenPay\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentFailed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly string $paymentKey,
        public readonly int $statusCode,
        public readonly string $statusMessage,
        public readonly array $rawResponse = [],
    ) {}
}
