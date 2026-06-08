<?php

namespace App\Entity\Radmin;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Ticket batch header.
 *
 * @ORM\Table(name="batches")
 * @ORM\Entity
 */
class Batch
{
    /**
     * @ORM\Id
     * @ORM\Column(name="batchID", type="integer")
     */
    private $batchID;

    /**
     * @ORM\Column(name="createTime", type="datetime", nullable=true)
     */
    private $createTime;

    /**
     * @ORM\Column(name="createdBy", type="string", length=255, nullable=true)
     */
    private $createdBy;

    /**
     * @ORM\Column(name="Comment", type="string", length=255, nullable=true)
     */
    private $comment;

    /**
     * @ORM\OneToMany(targetEntity="App\Entity\Radmin\BatchMember", mappedBy="batch", cascade={"persist", "remove"})
     */
    private $members;

    public function __construct($batchID)
    {
        $this->batchID = $batchID;
        $this->members = new ArrayCollection();
    }

    public function getBatchID()
    {
        return $this->batchID;
    }

    public function getCreateTime()
    {
        return $this->createTime;
    }

    public function setCreateTime($createTime): self
    {
        $this->createTime = $createTime;

        return $this;
    }

    public function getCreatedBy()
    {
        return $this->createdBy;
    }

    public function setCreatedBy($createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function getComment()
    {
        return $this->comment;
    }

    public function setComment($comment): self
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * @return Collection
     */
    public function getMembers()
    {
        return $this->members;
    }

    public function addMember(BatchMember $member): self
    {
        if (!$this->members->contains($member)) {
            $this->members->add($member);
            $member->setBatch($this);
        }

        return $this;
    }

    public function getNumTickets()
    {
        return $this->members->count();
    }
}
