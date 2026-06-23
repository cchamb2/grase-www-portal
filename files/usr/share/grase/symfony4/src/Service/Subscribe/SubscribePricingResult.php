<?php

namespace App\Service\Subscribe;

class SubscribePricingResult
{
    public $timeHoursPerDay;
    public $bandwidthMb;
    public $settlementCurrency;
    public $settlementAmountCents;
    public $displayCurrency;
    public $displayAmount;
    public $discountPercent;

    public function __construct(
        float $timeHoursPerDay,
        int $bandwidthMb,
        string $settlementCurrency,
        int $settlementAmountCents,
        string $displayCurrency,
        float $displayAmount,
        float $discountPercent
    ) {
        $this->timeHoursPerDay = $timeHoursPerDay;
        $this->bandwidthMb = $bandwidthMb;
        $this->settlementCurrency = $settlementCurrency;
        $this->settlementAmountCents = $settlementAmountCents;
        $this->displayCurrency = $displayCurrency;
        $this->displayAmount = $displayAmount;
        $this->discountPercent = $discountPercent;
    }
}
