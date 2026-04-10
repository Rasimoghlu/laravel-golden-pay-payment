<?php

namespace Sarkhanrasimoghlu\GoldenPay\Exceptions;

class HttpException extends GoldenPayException
{
    public static function connectionFailed(string $url, ?\Throwable $previous = null): self
    {
        return new self(
            message: "Failed to connect to Golden Pay API at [{$url}].",
            previous: $previous,
        );
    }

    public static function serverError(int $statusCode, string $body): self
    {
        return new self(
            message: "Golden Pay API returned HTTP [{$statusCode}]: {$body}",
            code: $statusCode,
            context: ['status_code' => $statusCode, 'body' => $body],
        );
    }

    public static function invalidResponse(string $reason): self
    {
        return new self("Invalid response from Golden Pay API: {$reason}");
    }
}
