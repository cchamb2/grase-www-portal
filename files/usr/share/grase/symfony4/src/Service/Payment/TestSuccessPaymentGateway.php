<?php

namespace App\Service\Payment;

use App\Util\SettingsUtils;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class TestSuccessPaymentGateway extends AbstractPaymentGateway
{
    public function __construct(SettingsUtils $settingsUtils, HttpClientInterface $httpClient)
    {
        parent::__construct($settingsUtils, $httpClient);
    }

    public function getName(): string
    {
        return 'Test Success';
    }

    public function process(PaymentRequest $request): PaymentResult
    {
        return $this->success(
            'test-success-' . date('YmdHis') . '-' . $request->getUser()->getUsername(),
            'Test payment accepted.'
        );
    }
}
