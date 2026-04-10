<?php

namespace Sarkhanrasimoghlu\GoldenPay\Exceptions;

use RuntimeException;

class GoldenPayException extends RuntimeException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly array $context = [],
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function fromApiError(int $code, string $message): self
    {
        return new self(
            message: "Golden Pay API error [{$code}]: {$message}",
            code: $code,
            context: ['api_code' => $code, 'api_message' => $message],
        );
    }
}
