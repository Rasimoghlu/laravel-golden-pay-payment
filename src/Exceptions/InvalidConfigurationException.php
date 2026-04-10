<?php

namespace Sarkhanrasimoghlu\GoldenPay\Exceptions;

class InvalidConfigurationException extends GoldenPayException
{
    public static function missingKey(string $key): self
    {
        return new self("Golden Pay configuration key [{$key}] is required but missing or empty.");
    }

    public static function invalidValue(string $key, string $reason): self
    {
        return new self("Golden Pay configuration key [{$key}] is invalid: {$reason}");
    }
}
