<?php

namespace App\Service\Payment;

class PaymentResult
{
    private $successful;
    private $reference;
    private $message;
    private $approvalCode;
    private $cardLastFour;

    public function __construct(
        bool $successful,
        ?string $reference,
        string $message,
        ?string $approvalCode = null,
        ?string $cardLastFour = null
    ) {
        $this->successful = $successful;
        $this->reference = $reference;
        $this->message = $message;
        $this->approvalCode = $approvalCode;
        $this->cardLastFour = $cardLastFour;
    }

    public function isSuccessful(): bool
    {
        return $this->successful;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getApprovalCode(): ?string
    {
        return $this->approvalCode;
    }

    public function getCardLastFour(): ?string
    {
        return $this->cardLastFour;
    }
}
