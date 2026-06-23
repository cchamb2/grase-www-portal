<?php

namespace App\Service\Payment;

use App\Util\SettingsUtils;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

abstract class AbstractPaymentGateway implements PaymentGatewayInterface
{
    /** @var SettingsUtils */
    protected $settingsUtils;

    /** @var HttpClientInterface */
    protected $httpClient;

    public function __construct(SettingsUtils $settingsUtils, HttpClientInterface $httpClient)
    {
        $this->settingsUtils = $settingsUtils;
        $this->httpClient = $httpClient;
    }

    protected function setting(string $settingName, string $label, bool $required = true): ?string
    {
        $value = trim((string) $this->settingsUtils->getSettingValue($settingName));

        if ($required && '' === $value) {
            throw new \RuntimeException(sprintf('%s is not configured.', $label));
        }

        return '' === $value ? null : $value;
    }

    protected function settingBool(string $settingName, bool $default = false): bool
    {
        $value = $this->settingsUtils->getSettingValue($settingName);

        return null === $value ? $default : (bool) $value;
    }

    protected function settlementAmountCents(PaymentRequest $request): int
    {
        return $request->getPricingResult()->settlementAmountCents;
    }

    protected function settlementCurrency(PaymentRequest $request): string
    {
        return strtoupper($request->getPricingResult()->settlementCurrency);
    }

    protected function decimalAmount(PaymentRequest $request): string
    {
        return number_format($this->settlementAmountCents($request) / 100, 2, '.', '');
    }

    protected function idempotencyKey(PaymentRequest $request): string
    {
        return hash('sha256', implode('|', [
            $this->getName(),
            $request->getUser()->getUsername(),
            $this->settlementAmountCents($request),
            $this->settlementCurrency($request),
            json_encode($request->getProviderPayload()),
        ]));
    }

    protected function fail(string $message): PaymentResult
    {
        return new PaymentResult(false, null, $message);
    }

    protected function success(
        string $reference,
        string $message,
        ?string $approvalCode = null,
        ?string $cardLastFour = null
    ): PaymentResult {
        return new PaymentResult(true, $reference, $message, $approvalCode, $cardLastFour);
    }

    protected function jsonRequest(string $method, string $url, array $options): array
    {
        try {
            $response = $this->httpClient->request($method, $url, $options);
            $statusCode = $response->getStatusCode();
            $content = $response->getContent(false);
        } catch (TransportExceptionInterface $exception) {
            throw new \RuntimeException('Payment provider connection failed: ' . $exception->getMessage());
        }

        $data = json_decode($content, true);

        if (!is_array($data)) {
            $data = ['raw' => $content];
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new \RuntimeException($this->providerErrorMessage($data, $statusCode));
        }

        return $data;
    }

    protected function providerErrorMessage(array $data, int $statusCode): string
    {
        if (isset($data['error']['message'])) {
            return sprintf('Payment provider rejected the request: %s', $data['error']['message']);
        }

        if (isset($data['message'])) {
            return sprintf('Payment provider rejected the request: %s', $data['message']);
        }

        if (isset($data['errors']) && is_array($data['errors'])) {
            $messages = [];

            foreach ($data['errors'] as $error) {
                if (is_array($error)) {
                    $messages[] = $error['detail'] ?? $error['message'] ?? json_encode($error);
                } else {
                    $messages[] = (string) $error;
                }
            }

            return sprintf('Payment provider rejected the request: %s', implode('; ', $messages));
        }

        return sprintf('Payment provider rejected the request. HTTP status: %d.', $statusCode);
    }
}
