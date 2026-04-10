<?php

namespace Sarkhanrasimoghlu\GoldenPay\Enums;

enum StatusCode: int
{
    case Success = 1;
    case PaymentKeyEmpty = 811;
    case InvalidPaymentKey = 812;
    case PaymentNotFinished = 813;
    case PaymentCanceled = 814;
    case PaymentError = 815;
    case PaymentFailed = 816;
    case PaymentReversed = 817;
    case PaymentInProgress = 818;
    case PaymentTimeout = 819;
    case HashCodeEmpty = 803;
    case InternalException = 900;
    case InvalidRequestData = 901;

    public function description(): string
    {
        return match ($this) {
            self::Success => 'Success',
            self::PaymentKeyEmpty => 'Payment key cannot be empty',
            self::InvalidPaymentKey => 'Invalid payment key',
            self::PaymentNotFinished => 'Payment not finished, waiting for payment',
            self::PaymentCanceled => 'Payment canceled',
            self::PaymentError => 'Payment error, contact Golden Pay',
            self::PaymentFailed => 'Payment failed',
            self::PaymentReversed => 'Payment reversed',
            self::PaymentInProgress => 'Payment is in progress',
            self::PaymentTimeout => 'Payment timeout',
            self::HashCodeEmpty => 'Hashcode cannot be empty or does not match',
            self::InternalException => 'Internal exception',
            self::InvalidRequestData => 'Invalid request data',
        };
    }

    public function isSuccessful(): bool
    {
        return $this === self::Success;
    }
}
