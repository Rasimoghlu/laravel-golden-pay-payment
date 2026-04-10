<?php

namespace Sarkhanrasimoghlu\GoldenPay\Configuration;

use Sarkhanrasimoghlu\GoldenPay\Contracts\ConfigurationInterface;
use Sarkhanrasimoghlu\GoldenPay\Exceptions\InvalidConfigurationException;

final readonly class GoldenPayConfiguration implements ConfigurationInterface
{
    public function __construct(
        private string $baseUrl,
        private string $authKey,
        private string $merchantName,
        private string $basicAuthUsername,
        private string $basicAuthPassword,
        private string $language,
        private string $redirectUrl,
        private string $successUrl,
        private string $errorUrl,
        private int $timeout,
        private string $logChannel,
        private string $logLevel,
    ) {}

    public static function fromArray(array $config): self
    {
        return new self(
            baseUrl: rtrim($config['base_url'] ?? '', '/'),
            authKey: $config['auth_key'] ?? '',
            merchantName: $config['merchant_name'] ?? '',
            basicAuthUsername: $config['basic_auth']['username'] ?? '',
            basicAuthPassword: $config['basic_auth']['password'] ?? '',
            language: $config['language'] ?? 'az',
            redirectUrl: $config['redirect_url'] ?? '',
            successUrl: $config['success_url'] ?? '',
            errorUrl: $config['error_url'] ?? '',
            timeout: (int) ($config['timeout'] ?? 30),
            logChannel: $config['logging']['channel'] ?? 'stack',
            logLevel: $config['logging']['level'] ?? 'info',
        );
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getAuthKey(): string
    {
        return $this->authKey;
    }

    public function getMerchantName(): string
    {
        return $this->merchantName;
    }

    public function getBasicAuthUsername(): string
    {
        return $this->basicAuthUsername;
    }

    public function getBasicAuthPassword(): string
    {
        return $this->basicAuthPassword;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function getRedirectUrl(): string
    {
        return $this->redirectUrl;
    }

    public function getSuccessUrl(): string
    {
        return $this->successUrl;
    }

    public function getErrorUrl(): string
    {
        return $this->errorUrl;
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getLogChannel(): string
    {
        return $this->logChannel;
    }

    public function getLogLevel(): string
    {
        return $this->logLevel;
    }

    public function generateHashCode(string ...$parts): string
    {
        return md5(implode('', $parts));
    }

    public function validate(): void
    {
        $required = [
            'base_url' => $this->baseUrl,
            'auth_key' => $this->authKey,
            'merchant_name' => $this->merchantName,
            'redirect_url' => $this->redirectUrl,
            'success_url' => $this->successUrl,
            'error_url' => $this->errorUrl,
        ];

        foreach ($required as $key => $value) {
            if (empty($value)) {
                throw InvalidConfigurationException::missingKey($key);
            }
        }
    }
}
