<?php

namespace App\Service\Payment;

use App\Entity\Setting;

class AuthorizeNetPaymentGateway extends AbstractPaymentGateway
{
    public function getName(): string
    {
        return 'Authorize.Net';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        try {
            $loginId = $this->setting(Setting::PREMIUM_AUTHORIZE_LOGIN_ID, 'Authorize.Net API Login ID');
            $transactionKey = $this->setting(Setting::PREMIUM_AUTHORIZE_TRANSACTION_KEY, 'Authorize.Net Transaction Key');
            $opaqueData = $request->getProviderPayload()['opaqueData'] ?? null;

            if (!is_array($opaqueData) || empty($opaqueData['dataDescriptor']) || empty($opaqueData['dataValue'])) {
                return $this->fail('Authorize.Net opaque payment data is missing.');
            }

            $data = $this->jsonRequest('POST', $this->baseUrl(), [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'createTransactionRequest' => [
                        'merchantAuthentication' => [
                            'name' => $loginId,
                            'transactionKey' => $transactionKey,
                        ],
                        'refId' => $this->idempotencyKey($request),
                        'transactionRequest' => [
                            'transactionType' => 'authCaptureTransaction',
                            'amount' => $this->decimalAmount($request),
                            'payment' => [
                                'opaqueData' => [
                                    'dataDescriptor' => $opaqueData['dataDescriptor'],
                                    'dataValue' => $opaqueData['dataValue'],
                                ],
                            ],
                            'billTo' => [
                                'firstName' => $request->getBillingProfile()['firstName'] ?? '',
                                'lastName' => $request->getBillingProfile()['lastName'] ?? '',
                                'address' => $request->getBillingProfile()['addressLine1'] ?? '',
                                'city' => $request->getBillingProfile()['city'] ?? '',
                                'state' => $request->getBillingProfile()['stateRegion'] ?? '',
                                'zip' => $request->getBillingProfile()['postalCode'] ?? '',
                                'country' => $request->getBillingProfile()['country'] ?? '',
                            ],
                        ],
                    ],
                ],
            ]);

            $transactionResponse = $data['transactionResponse'] ?? [];
            $responseCode = (string) ($transactionResponse['responseCode'] ?? '');

            if ('1' === $responseCode) {
                $approvalCode = trim((string) ($transactionResponse['authCode'] ?? ''));
                $accountNumber = preg_replace('/\D+/', '', (string) ($transactionResponse['accountNumber'] ?? ''));

                return $this->success(
                    (string) ($transactionResponse['transId'] ?? ''),
                    'Authorize.Net payment accepted.',
                    '' !== $approvalCode ? $approvalCode : null,
                    '' !== $accountNumber ? substr($accountNumber, -4) : null
                );
            }

            $message = $transactionResponse['errors'][0]['errorText']
                ?? $transactionResponse['messages'][0]['description']
                ?? 'Authorize.Net payment was not approved.';

            return $this->fail($message);
        } catch (\Throwable $exception) {
            return $this->fail($exception->getMessage());
        }
    }

    private function baseUrl(): string
    {
        $sandbox = $this->settingBool(Setting::PREMIUM_AUTHORIZE_SANDBOX, false);

        return $sandbox
            ? 'https://apitest.authorize.net/xml/v1/request.api'
            : 'https://api.authorize.net/xml/v1/request.api';
    }
}
