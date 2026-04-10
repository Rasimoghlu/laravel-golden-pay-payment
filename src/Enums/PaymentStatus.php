<?php

namespace Sarkhanrasimoghlu\GoldenPay\Enums;

enum PaymentStatus: string
{
    case Initial = 'INITIAL';
    case Pending = 'PENDING';
    case Success = 'SUCCESS';
    case Failed = 'FAILED';
    case Declined = 'DECLINED';

    public function isSuccessful(): bool
    {
        return $this === self::Success;
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Success, self::Failed, self::Declined], true);
    }
}
