<?php

namespace App\Entity\Radmin;

use Doctrine\ORM\Mapping as ORM;

/**
 * Ticket batch membership.
 *
 * @ORM\Table(name="batch")
 * @ORM\Entity
 */
class BatchMember
{
    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="App\Entity\Radmin\Batch", inversedBy="members")
     * @ORM\JoinColumn(name="batchID", referencedColumnName="batchID", nullable=false, onDelete="CASCADE")
     */
    private $batch;

    /**
     * @ORM\Id
     * @ORM\Column(name="UserName", type="string", length=64)
     */
    private $username;

    public function __construct(Batch $batch, $username)
    {
        $this->batch = $batch;
        $this->username = $username;
    }

    public function getBatch()
    {
        return $this->batch;
    }

    public function setBatch(Batch $batch): self
    {
        $this->batch = $batch;

        return $this;
    }

    public function getUsername()
    {
        return $this->username;
    }
}
