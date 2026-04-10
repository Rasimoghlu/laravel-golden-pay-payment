<?php

namespace Sarkhanrasimoghlu\GoldenPay\Contracts;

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

interface GoldenPayServiceInterface
{
    /**
     * Create a regular payment. Calls /getPaymentKey.
     */
    public function createPayment(PaymentRequest $request): PaymentResponse;

    /**
     * Get payment result by paymentKey. Calls /getPaymentResult.
     */
    public function getPaymentResult(string $paymentKey): PaymentResult;

    /**
     * Reverse or refund a payment. Calls /reversePaymentKey.
     */
    public function reversePayment(ReverseRequest $request): ReverseResponse;

    // ---- Card Save ----

    /**
     * Save a card for future payments. Returns a pay page URL for card entry.
     */
    public function saveCard(CardSaveRequest $request): CardSaveResponse;

    /**
     * Create a payment key for card-save based payment.
     */
    public function createCardPayment(CardPayRequest $request): CardPayResponse;

    /**
     * Execute payment using a saved card token.
     */
    public function cardPay(string $paymentId, string $cardToken): CardPayResponse;

    /**
     * Get saved cards for a specific user by pin.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getUserCards(string $pin): array;

    /**
     * Get all saved cards for the merchant.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMerchantCards(): array;

    /**
     * Check payment status by paymentKey (card-save payments).
     */
    public function getCardPaymentStatus(string $paymentKey): CardPayResponse;

    /**
     * Delete a saved card by its paymentKey.
     */
    public function deleteCard(string $paymentKey): bool;

    // ---- Subscription ----

    /**
     * Create a new subscriber for recurring payments.
     */
    public function createSubscriber(SubscriptionRequest $request): SubscriptionResponse;

    /**
     * Get subscriber details.
     */
    public function getSubscriber(int $subscriberId): SubscriptionResponse;

    /**
     * Cancel a subscriber.
     */
    public function cancelSubscriber(int $subscriberId): SubscriptionResponse;
}
