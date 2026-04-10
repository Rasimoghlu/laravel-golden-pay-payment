<?php

namespace Sarkhanrasimoghlu\GoldenPay\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Sarkhanrasimoghlu\GoldenPay\Contracts\ConfigurationInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\GoldenPayServiceInterface;

class ReturnController extends Controller
{
    /**
     * Handle client return from Golden Pay after payment.
     *
     * Golden Pay appends the paymentKey to the redirect URL:
     *   - As path segment: https://example.com/{paymentKey}
     *   - As query param: https://example.com?paymentKey={paymentKey}
     *
     * This controller calls getPaymentResult to verify the outcome
     * and redirects the user to the appropriate success/error URL.
     */
    public function handle(
        Request $request,
        GoldenPayServiceInterface $service,
        ConfigurationInterface $configuration,
    ): RedirectResponse {
        $paymentKey = $request->query('payment_key')
            ?? $request->route('paymentKey')
            ?? '';

        $paymentKey = substr(trim((string) $paymentKey), 0, 36);

        if (empty($paymentKey)) {
            Log::warning('Golden Pay: Return callback with empty payment_key');

            return redirect($configuration->getErrorUrl());
        }

        $transaction = DB::table('golden_pay_transactions')
            ->where('payment_key', $paymentKey)
            ->first();

        if (!$transaction) {
            Log::warning('Golden Pay: Return callback with unknown payment_key', [
                'payment_key' => $paymentKey,
            ]);

            return redirect($configuration->getErrorUrl());
        }

        try {
            $result = $service->getPaymentResult($paymentKey);

            if ($result->isSuccessful()) {
                return redirect(
                    $configuration->getSuccessUrl() . '?payment_key=' . urlencode($paymentKey)
                );
            }

            Log::info('Golden Pay: Payment not successful', [
                'payment_key' => $paymentKey,
                'status_code' => $result->statusCode->value,
                'message' => $result->statusMessage,
            ]);

            return redirect(
                $configuration->getErrorUrl() . '?payment_key=' . urlencode($paymentKey)
            );
        } catch (\Throwable $e) {
            Log::error('Golden Pay: Error getting payment result', [
                'payment_key' => $paymentKey,
                'error' => $e->getMessage(),
            ]);

            return redirect($configuration->getErrorUrl());
        }
    }
}
