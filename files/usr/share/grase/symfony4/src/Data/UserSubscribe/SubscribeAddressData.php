<?php

namespace App\Data\UserSubscribe;

use Symfony\Component\Validator\Constraints as Assert;

class SubscribeAddressData
{
    /** @Assert\NotBlank() */
    public $firstName = '';

    /** @Assert\NotBlank() */
    public $lastName = '';

    /**
     * @Assert\NotBlank()
     * @Assert\Email()
     */
    public $email = '';

    /** @Assert\NotBlank() */
    public $addressLine1 = '';

    public $addressLine2 = '';

    /** @Assert\NotBlank() */
    public $city = '';

    /** @Assert\NotBlank() */
    public $stateRegion = '';

    /** @Assert\NotBlank() */
    public $postalCode = '';

    /** @Assert\NotBlank() */
    public $country = '';
}
