<?php

namespace App\Service\Payment;

use App\Entity\Setting;

class StripePaymentGateway extends AbstractPaymentGateway
{
    public function getName(): string
    {
        return 'Stripe';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        try {
            $secretKey = $this->setting(Setting::PREMIUM_STRIPE_SECRET_KEY, 'Stripe Secret Key');

            $payload = [
                'amount' => $this->settlementAmountCents($request),
                'currency' => strtolower($this->settlementCurrency($request)),
                'automatic_payment_methods[enabled]' => 'true',
                'metadata[username]' => $request->getUser()->getUsername(),
                'metadata[display_currency]' => $request->getPricingResult()->displayCurrency,
                'metadata[display_amount]' => (string) $request->getPricingResult()->displayAmount,
            ];

            $providerPayload = $request->getProviderPayload();
            $paymentMethod = trim((string) ($providerPayload['stripe_payment_method'] ?? ''));

            if ('' !== $paymentMethod) {
                $payload['payment_method'] = $paymentMethod;
                $payload['confirm'] = 'true';
            }

            $data = $this->jsonRequest('POST', 'https://api.stripe.com/v1/payment_intents', [
                'auth_basic' => [$secretKey, ''],
                'body' => $payload,
            ]);

            $status = (string) ($data['status'] ?? '');

            if (in_array($status, ['succeeded', 'requires_capture'], true)) {
                return $this->success((string) $data['id'], 'Stripe payment accepted.');
            }

            if (isset($data['client_secret'])) {
                return $this->fail('Stripe payment requires client confirmation.');
            }

            return $this->fail('Stripe payment was not completed. Status: ' . ($status ?: 'unknown'));
        } catch (\Throwable $exception) {
            return $this->fail($exception->getMessage());
        }
    }
}
