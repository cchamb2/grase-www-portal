<?php

namespace App\Data\UserSubscribe;

use Symfony\Component\Validator\Constraints as Assert;

class SubscribePaymentData
{
    /**
     * Final user confirmation. Vendor-specific details are handled by the
     * configured backend gateway, not exposed as provider-specific fields here.
     *
     * @Assert\IsTrue(message="Please confirm the purchase before continuing.")
     */
    public $confirmed = false;
}
