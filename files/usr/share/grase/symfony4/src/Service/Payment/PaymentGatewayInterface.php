<?php

namespace App\Service\Payment;

interface PaymentGatewayInterface
{
    public function getName(): string;

    public function process(PaymentRequest $request): PaymentResult;
}
