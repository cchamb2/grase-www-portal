<?php

namespace App\Service\Payment;

use App\Entity\Setting;

class PayPalPaymentGateway extends AbstractPaymentGateway
{
    public function getName(): string
    {
        return 'PayPal';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        try {
            $orderId = trim((string) ($request->getProviderPayload()['paypal_order_id'] ?? ''));

            if ('' === $orderId) {
                return $this->fail('PayPal approved order ID is missing.');
            }

            $accessToken = $this->accessToken();

            $data = $this->jsonRequest(
                'POST',
                sprintf('%s/v2/checkout/orders/%s/capture', $this->baseUrl(), rawurlencode($orderId)),
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $accessToken,
                        'Content-Type' => 'application/json',
                    ],
                    'json' => new \stdClass(),
                ]
            );

            $status = (string) ($data['status'] ?? '');

            if ('COMPLETED' === $status) {
                return $this->success((string) ($data['id'] ?? $orderId), 'PayPal payment captured.');
            }

            return $this->fail('PayPal payment was not completed. Status: ' . ($status ?: 'unknown'));
        } catch (\Throwable $exception) {
            return $this->fail($exception->getMessage());
        }
    }

    public function createOrder(PaymentRequest $request): array
    {
        $accessToken = $this->accessToken();

        return $this->jsonRequest('POST', $this->baseUrl() . '/v2/checkout/orders', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => $request->getUser()->getUsername(),
                        'amount' => [
                            'currency_code' => $this->settlementCurrency($request),
                            'value' => $this->decimalAmount($request),
                        ],
                    ],
                ],
            ],
        ]);
    }

    private function accessToken(): string
    {
        $clientId = $this->setting(Setting::PREMIUM_PAYPAL_CLIENT_ID, 'PayPal Client ID');
        $clientSecret = $this->setting(Setting::PREMIUM_PAYPAL_SECRET, 'PayPal Client Secret');

        $data = $this->jsonRequest('POST', $this->baseUrl() . '/v1/oauth2/token', [
            'auth_basic' => [$clientId, $clientSecret],
            'headers' => [
                'Accept' => 'application/json',
                'Accept-Language' => 'en_US',
            ],
            'body' => [
                'grant_type' => 'client_credentials',
            ],
        ]);

        if (empty($data['access_token'])) {
            throw new \RuntimeException('PayPal did not return an access token.');
        }

        return (string) $data['access_token'];
    }

    private function baseUrl(): string
    {
        return 'https://api-m.paypal.com';
    }
}
