<?php

namespace Sarkhanrasimoghlu\GoldenPay\Enums;

enum CardStatus: string
{
    case Pending = 'PENDING';
    case Active = 'ACTIVE';
    case Blocked = 'BLOCKED';
    case Deleted = 'DELETED';
}
