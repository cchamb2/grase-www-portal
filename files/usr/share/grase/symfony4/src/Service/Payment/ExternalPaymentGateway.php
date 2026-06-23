<?php

namespace App\Service\Payment;

use App\Util\SettingsUtils;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ExternalPaymentGateway extends AbstractPaymentGateway
{
    public function __construct(SettingsUtils $settingsUtils, HttpClientInterface $httpClient)
    {
        parent::__construct($settingsUtils, $httpClient);
    }

    public function getName(): string
    {
        return 'External Payment';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        return $this->fail('External payment requires manual operator confirmation.');
    }
}
