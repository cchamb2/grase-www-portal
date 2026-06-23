<?php

namespace App\Service\Payment;

use App\Util\SettingsUtils;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class NoPaymentGateway extends AbstractPaymentGateway
{
    public function __construct(SettingsUtils $settingsUtils, HttpClientInterface $httpClient)
    {
        parent::__construct($settingsUtils, $httpClient);
    }

    public function getName(): string
    {
        return 'No Payment Vendor';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        return $this->fail('Online payment is not available right now. Please contact the hotspot operator.');
    }
}
