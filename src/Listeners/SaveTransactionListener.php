<?php

namespace Sarkhanrasimoghlu\GoldenPay\Listeners;

use Illuminate\Support\Facades\DB;
use Sarkhanrasimoghlu\GoldenPay\Events\PaymentCreated;

class SaveTransactionListener
{
    public function handle(PaymentCreated $event): void
    {
        DB::table('golden_pay_transactions')->insertOrIgnore([
            'payment_key' => $event->paymentKey,
            'order_id' => $event->orderId,
            'amount' => $event->amount,
            'status' => $event->status,
            'pay_page_url' => $event->payPageUrl,
            'raw_response' => json_encode($event->rawResponse),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
