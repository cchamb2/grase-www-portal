<?php

namespace App\Service\Payment;

use App\Entity\Setting;

class SquarePaymentGateway extends AbstractPaymentGateway
{
    public function getName(): string
    {
        return 'Square';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        try {
            $applicationId = trim((string) $this->setting(Setting::PREMIUM_SQUARE_APP_ID, 'Square Application ID'));
            $accessToken = $this->setting(Setting::PREMIUM_SQUARE_ACCESS_TOKEN, 'Square Access Token');
            $locationId = $this->setting(Setting::PREMIUM_SQUARE_LOCATION_ID, 'Square Location ID');
            $sourceId = trim((string) ($request->getProviderPayload()['source_id'] ?? ''));

            if ('' === $sourceId) {
                return $this->fail('Square payment source token is missing.');
            }

            $endpoint = 0 === strpos($applicationId, 'sandbox')
                ? 'https://connect.squareupsandbox.com/v2/payments'
                : 'https://connect.squareup.com/v2/payments';

            $data = $this->jsonRequest('POST', $endpoint, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                    'Square-Version' => '2025-01-23',
                ],
                'json' => [
                    'source_id' => $sourceId,
                    'idempotency_key' => $this->idempotencyKey($request),
                    'location_id' => $locationId,
                    'amount_money' => [
                        'amount' => $this->settlementAmountCents($request),
                        'currency' => $this->settlementCurrency($request),
                    ],
                    'buyer_email_address' => $request->getBillingProfile()['email'] ?? null,
                    'note' => 'GRASE Hotspot subscription for ' . $request->getUser()->getUsername(),
                ],
            ]);

            $payment = $data['payment'] ?? [];
            $status = (string) ($payment['status'] ?? '');

            if (in_array($status, ['COMPLETED', 'APPROVED'], true)) {
                $cardDetails = $payment['card_details'] ?? [];
                $card = is_array($cardDetails) ? ($cardDetails['card'] ?? []) : [];

                $approvalCode = is_array($cardDetails)
                    ? trim((string) ($cardDetails['auth_result_code'] ?? ''))
                    : '';

                $cardLastFour = is_array($card)
                    ? preg_replace('/\D+/', '', (string) ($card['last_4'] ?? ''))
                    : '';

                return $this->success(
                    (string) ($payment['id'] ?? ''),
                    'Square payment accepted.',
                    '' !== $approvalCode ? $approvalCode : null,
                    '' !== $cardLastFour ? substr($cardLastFour, -4) : null
                );
            }

            return $this->fail('Square payment was not completed. Status: ' . ($status ?: 'unknown'));
        } catch (\Throwable $exception) {
            return $this->fail($exception->getMessage());
        }
    }
}
