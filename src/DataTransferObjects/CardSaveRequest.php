<?php

namespace Sarkhanrasimoghlu\GoldenPay\DataTransferObjects;

use Sarkhanrasimoghlu\GoldenPay\Enums\Language;

final readonly class CardSaveRequest
{
    public function __construct(
        public string $pin,
        public string $phone,
        public string $fullName,
        public Language $language = Language::AZ,
        public string $description = '',
        public string $redirectUrl = '',
    ) {}
}
