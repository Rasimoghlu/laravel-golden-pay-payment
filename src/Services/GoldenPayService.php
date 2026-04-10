<?php

namespace Sarkhanrasimoghlu\GoldenPay\Services;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\DB;
use Psr\Log\LoggerInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\ConfigurationInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\GoldenPayServiceInterface;
use Sarkhanrasimoghlu\GoldenPay\Contracts\HttpClientInterface;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\CardPayRequest;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\CardPayResponse;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\CardSaveRequest;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\CardSaveResponse;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\PaymentRequest;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\PaymentResponse;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\PaymentResult;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\ReverseRequest;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\ReverseResponse;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\SubscriptionRequest;
use Sarkhanrasimoghlu\GoldenPay\DataTransferObjects\SubscriptionResponse;
use Sarkhanrasimoghlu\GoldenPay\Events\PaymentCompleted;
use Sarkhanrasimoghlu\GoldenPay\Events\PaymentCreated;
use Sarkhanrasimoghlu\GoldenPay\Events\PaymentFailed;

class GoldenPayService implements GoldenPayServiceInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly ConfigurationInterface $configuration,
        private readonly LoggerInterface $logger,
        private readonly ?Dispatcher $events = null,
    ) {}

    public function createPayment(PaymentRequest $request): PaymentResponse
    {
        $merchantName = $this->configuration->getMerchantName();
        $amount = (string) $request->getAmountInMinorUnits();
        $description = $request->description;

        $hashParts = [$this->configuration->getAuthKey(), $merchantName, $amount, $description];
        if ($request->cardType !== null) {
            $hashParts = [
                $this->configuration->getAuthKey(),
                $merchantName,
                $request->cardType->value,
                $amount,
                $description,
            ];
        }

        $data = [
            'merchantName' => $merchantName,
            'amount' => $amount,
            'lang' => $request->language->value,
            'hashCode' => $this->configuration->generateHashCode(...$hashParts),
            'redirectUrl' => $this->configuration->getRedirectUrl(),
        ];

        if (!empty($description)) {
            $data['description'] = $description;
        }

        if ($request->cardType !== null) {
            $data['cardType'] = $request->cardType->value;
        }

        $this->logger->info('Golden Pay: Creating payment', [
            'amount' => $request->amount,
            'order_id' => $request->orderId,
        ]);

        $response = $this->httpClient->post('getPaymentKey', $data);
        $paymentResponse = PaymentResponse::fromApiResponse($response, $this->configuration->getBaseUrl());

        if ($paymentResponse->isSuccessful()) {
            $this->events?->dispatch(new PaymentCreated(
                paymentKey: $paymentResponse->paymentKey,
                orderId: $request->orderId,
                amount: $request->amount,
                status: 'pending',
                payPageUrl: $paymentResponse->payPageUrl,
                rawResponse: $response,
            ));

            $this->logger->info('Golden Pay: Payment created', [
                'payment_key' => $paymentResponse->paymentKey,
                'pay_page_url' => $paymentResponse->payPageUrl,
            ]);
        } else {
            $this->logger->error('Golden Pay: Payment creation failed', [
                'status_code' => $paymentResponse->statusCode->value,
                'message' => $paymentResponse->statusMessage,
            ]);
        }

        return $paymentResponse;
    }

    public function getPaymentResult(string $paymentKey): PaymentResult
    {
        $hashCode = $this->configuration->generateHashCode(
            $this->configuration->getAuthKey(),
            $paymentKey,
        );

        $this->logger->info('Golden Pay: Getting payment result', [
            'payment_key' => $paymentKey,
        ]);

        $response = $this->httpClient->get('getPaymentResult', [
            'payment_key' => $paymentKey,
            'hash_code' => $hashCode,
        ]);

        $result = PaymentResult::fromApiResponse($response);

        $this->syncTransactionStatus(
            $paymentKey,
            $result->isSuccessful() ? 'succeeded' : 'failed',
            $response,
            $result->cardNumber,
        );

        if ($result->isSuccessful()) {
            $this->events?->dispatch(new PaymentCompleted(
                paymentKey: $paymentKey,
                merchantName: $result->merchantName,
                amount: $result->amount,
                cardNumber: $result->cardNumber,
                rrn: $result->rrn,
                paymentDate: $result->paymentDate,
                rawResponse: $response,
            ));
        } else {
            $this->events?->dispatch(new PaymentFailed(
                paymentKey: $paymentKey,
                statusCode: $result->statusCode->value,
                statusMessage: $result->statusMessage,
                rawResponse: $response,
            ));
        }

        $this->logger->info('Golden Pay: Payment result', [
            'payment_key' => $paymentKey,
            'status_code' => $result->statusCode->value,
            'message' => $result->statusMessage,
        ]);

        return $result;
    }

    public function reversePayment(ReverseRequest $request): ReverseResponse
    {
        $hashCode = $this->configuration->generateHashCode(
            $this->configuration->getAuthKey(),
            $request->paymentKey,
        );

        $amount = (string) $request->getAmountInMinorUnits();
        $secretKey = $this->configuration->generateHashCode($hashCode, $amount);

        $data = [
            'paymentKey' => $request->paymentKey,
            'hashCode' => $hashCode,
            'amount' => (int) $amount,
            'secretKey' => $secretKey,
        ];

        $this->logger->info('Golden Pay: Reversing payment', [
            'payment_key' => $request->paymentKey,
            'amount' => $request->amount,
        ]);

        $response = $this->httpClient->post('reversePaymentKey', $data);
        $result = ReverseResponse::fromApiResponse($response);

        if ($result->isSuccessful()) {
            $this->syncTransactionStatus($request->paymentKey, 'reversed', $response);
        }

        $this->logger->info('Golden Pay: Reverse result', [
            'payment_key' => $request->paymentKey,
            'status_code' => $result->statusCode->value,
        ]);

        return $result;
    }

    // ---- Card Save ----

    public function saveCard(CardSaveRequest $request): CardSaveResponse
    {
        $data = [
            'lang' => $request->language->value,
            'pin' => $request->pin,
            'phone' => $request->phone,
            'fullName' => $request->fullName,
            'description' => $request->description,
            'redirectUrl' => $request->redirectUrl ?: $this->configuration->getRedirectUrl(),
        ];

        $this->logger->info('Golden Pay: Saving card', ['pin' => $request->pin]);

        $response = $this->httpClient->postWithBasicAuth('api/1.0/card-save/cards', $data);

        return CardSaveResponse::fromApiResponse($response);
    }

    public function createCardPayment(CardPayRequest $request): CardPayResponse
    {
        $data = [
            'amount' => $request->getAmountInMinorUnits(),
            'merchantName' => $this->configuration->getMerchantName(),
            'lang' => $request->language->value,
            'description' => $request->description,
        ];

        $this->logger->info('Golden Pay: Creating card payment', [
            'amount' => $request->amount,
        ]);

        $response = $this->httpClient->postWithBasicAuth('api/1.0/card-save/payments', $data);

        return CardPayResponse::fromApiResponse($response);
    }

    public function cardPay(string $paymentId, string $cardToken): CardPayResponse
    {
        $endpoint = 'api/1.0/card-save/payments/' . urlencode($paymentId) . '/pay';

        $this->logger->info('Golden Pay: Executing card payment', [
            'payment_id' => $paymentId,
        ]);

        $response = $this->httpClient->postWithBasicAuth($endpoint, [
            'cardToken' => $cardToken,
        ]);

        return CardPayResponse::fromApiResponse($response);
    }

    public function getUserCards(string $pin): array
    {
        $response = $this->httpClient->getWithBasicAuth('api/1.0/card-save/cards/user-cards', [
            'pin' => $pin,
        ]);

        return $response;
    }

    public function getMerchantCards(): array
    {
        return $this->httpClient->getWithBasicAuth('api/1.0/card-save/cards/merchant-cards');
    }

    public function getCardPaymentStatus(string $paymentKey): CardPayResponse
    {
        $endpoint = 'api/1.0/card-save/payments/' . urlencode($paymentKey);

        $response = $this->httpClient->getWithBasicAuth($endpoint);

        return CardPayResponse::fromApiResponse($response);
    }

    public function deleteCard(string $paymentKey): bool
    {
        $endpoint = 'api/1.0/card-save/cards/' . urlencode($paymentKey);

        $this->logger->info('Golden Pay: Deleting card', [
            'payment_key' => $paymentKey,
        ]);

        $this->httpClient->deleteWithBasicAuth($endpoint);

        return true;
    }

    // ---- Subscription ----

    public function createSubscriber(SubscriptionRequest $request): SubscriptionResponse
    {
        $hashCode = $this->configuration->generateHashCode(
            $this->configuration->getMerchantName(),
            (string) $request->getAmountInMinorUnits(),
            $request->description,
            $request->identifierKey,
            $this->configuration->getAuthKey(),
        );

        $data = [
            'lang' => $request->language->value,
            'amount' => $request->getAmountInMinorUnits(),
            'callbackUrl' => $request->callbackUrl,
            'description' => $request->description,
            'identifierKey' => $request->identifierKey,
            'hashcode' => $hashCode,
            'phone' => $request->phone,
            'fullName' => $request->fullName,
            'merchantName' => $this->configuration->getMerchantName(),
        ];

        if ($request->cardToken !== null) {
            $data['cardToken'] = $request->cardToken;
        }

        $this->logger->info('Golden Pay: Creating subscriber', [
            'identifier_key' => $request->identifierKey,
            'amount' => $request->amount,
        ]);

        $response = $this->httpClient->postWithBasicAuth('api/1.0/subscribers/create', $data);

        return SubscriptionResponse::fromApiResponse($response);
    }

    public function getSubscriber(int $subscriberId): SubscriptionResponse
    {
        $endpoint = 'api/1.0/subscribers/' . $subscriberId;

        $response = $this->httpClient->getWithBasicAuth($endpoint);

        return SubscriptionResponse::fromApiResponse($response);
    }

    public function cancelSubscriber(int $subscriberId): SubscriptionResponse
    {
        $endpoint = 'api/v1/subscribers/' . $subscriberId . '/cancel';

        $this->logger->info('Golden Pay: Canceling subscriber', [
            'subscriber_id' => $subscriberId,
        ]);

        $response = $this->httpClient->patchWithBasicAuth($endpoint);

        return SubscriptionResponse::fromApiResponse($response);
    }

    private function syncTransactionStatus(
        string $paymentKey,
        string $status,
        array $response,
        ?string $cardNumber = null,
    ): void {
        try {
            DB::transaction(function () use ($paymentKey, $status, $response, $cardNumber) {
                $transaction = DB::table('golden_pay_transactions')
                    ->where('payment_key', $paymentKey)
                    ->lockForUpdate()
                    ->first();

                if (!$transaction) {
                    return;
                }

                $terminalStatuses = ['succeeded', 'reversed', 'refunded'];
                if (in_array($transaction->status, $terminalStatuses, true)) {
                    return;
                }

                $data = $response['paymentResult'] ?? $response;

                $update = [
                    'status' => $status,
                    'rrn' => $data['rrn'] ?? $transaction->rrn,
                    'raw_response' => json_encode($response),
                    'updated_at' => now(),
                ];

                if ($cardNumber) {
                    $update['card_number'] = $cardNumber;
                }

                if (isset($data['paymentDate'])) {
                    $update['payment_date'] = $data['paymentDate'];
                }

                if ($status === 'succeeded') {
                    $update['paid_at'] = now();
                }

                DB::table('golden_pay_transactions')
                    ->where('payment_key', $paymentKey)
                    ->update($update);
            });
        } catch (\Throwable $e) {
            $this->logger->error('Golden Pay: Failed to sync transaction status', [
                'payment_key' => $paymentKey,
                'status' => $status,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
