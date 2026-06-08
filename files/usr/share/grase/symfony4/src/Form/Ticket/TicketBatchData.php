<?php

namespace App\Form\Ticket;

use App\Entity\Radius\Group;
use Symfony\Component\Validator\Constraints as Assert;

class TicketBatchData
{
    /**
     * @Assert\NotBlank()
     * @Assert\Range(min=1, max=1000)
     */
    public $numberOfTickets = 1;

    /**
     * @Assert\NotNull()
     */
    public $group;

    public $comment;

    public $dataLimit = [
        'dataLimitDropdown' => 'inherit',
        'dataLimitCustom' => null,
    ];

    public $timeLimit = [
        'timeLimitDropdown' => 'inherit',
        'timeLimitCustom' => null,
    ];
}
