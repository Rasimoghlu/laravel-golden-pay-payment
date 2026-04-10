<?php

namespace Sarkhanrasimoghlu\GoldenPay\Enums;

enum DataStatus: string
{
    case Active = 'ACTIVE';
    case Inactive = 'INACTIVE';
    case Deleted = 'DELETED';
}
