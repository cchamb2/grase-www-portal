<?php

namespace App\Data\UserSubscribe;

use Symfony\Component\Validator\Constraints as Assert;

class SubscribePurchaseData
{
    /**
     * @Assert\GreaterThanOrEqual(0)
     */
    public $timeHoursPerDay = 0;

    /**
     * @Assert\GreaterThanOrEqual(0)
     */
    public $bandwidthMb = 0;

    /**
     * Display-only currency used to reassure the guest.
     * Settlement currency remains the sysop configured currency.
     *
     * @Assert\NotBlank()
     * @Assert\Choice({"USD", "CNY", "EUR", "INR", "BRL", "JPY"})
     */
    public $displayCurrency = 'USD';
}
