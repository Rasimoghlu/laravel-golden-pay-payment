<?php

namespace Sarkhanrasimoghlu\GoldenPay\Enums;

enum CardType: string
{
    case Visa = 'v';
    case MasterCard = 'm';
    case ApplePay = 'ap';
    case GooglePay = 'gp';
}
