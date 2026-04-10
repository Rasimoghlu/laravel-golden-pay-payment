<?php

namespace Sarkhanrasimoghlu\GoldenPay\Exceptions;

class InvalidPaymentException extends GoldenPayException
{
    public static function invalidAmount(float $amount): self
    {
        return new self("Payment amount must be greater than zero, [{$amount}] given.");
    }

    public static function descriptionTooLong(): self
    {
        return new self('Payment description must not exceed 500 characters.');
    }

    public static function emptyPaymentKey(): self
    {
        return new self('Payment key cannot be empty.');
    }

    public static function emptyCardToken(): self
    {
        return new self('Card token cannot be empty.');
    }
}
