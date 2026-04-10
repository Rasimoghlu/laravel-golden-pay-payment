<?php

namespace Sarkhanrasimoghlu\GoldenPay\Contracts;

interface ConfigurationInterface
{
    public function getBaseUrl(): string;

    public function getAuthKey(): string;

    public function getMerchantName(): string;

    public function getBasicAuthUsername(): string;

    public function getBasicAuthPassword(): string;

    public function getLanguage(): string;

    public function getRedirectUrl(): string;

    public function getSuccessUrl(): string;

    public function getErrorUrl(): string;

    public function getTimeout(): int;

    public function getLogChannel(): string;

    public function getLogLevel(): string;

    /**
     * Generate MD5 hashCode from concatenated values.
     *
     * @param string ...$parts
     */
    public function generateHashCode(string ...$parts): string;

    public function validate(): void;
}
