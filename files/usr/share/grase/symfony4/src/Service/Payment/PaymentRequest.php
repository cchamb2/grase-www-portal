<?php

namespace App\Service\Payment;

use App\Entity\Radius\User;
use App\Service\Subscribe\SubscribePricingResult;

class PaymentRequest
{
    private $user;
    private $pricingResult;
    private $billingProfile;
    private $providerPayload;

    public function __construct(
        User $user,
        SubscribePricingResult $pricingResult,
        array $billingProfile,
        array $providerPayload = []
    ) {
        $this->user = $user;
        $this->pricingResult = $pricingResult;
        $this->billingProfile = $billingProfile;
        $this->providerPayload = $providerPayload;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getPricingResult(): SubscribePricingResult
    {
        return $this->pricingResult;
    }

    public function getBillingProfile(): array
    {
        return $this->billingProfile;
    }

    public function getProviderPayload(): array
    {
        return $this->providerPayload;
    }
}
