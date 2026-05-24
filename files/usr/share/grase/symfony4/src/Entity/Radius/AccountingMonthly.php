<?php

namespace App\Entity\Radius;

use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'mtotacct')]
#[ORM\Entity]
class AccountingMonthly
{
    #[ORM\Column(name: 'MTotAcctId', type: 'bigint')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?string $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'UserName', referencedColumnName: 'username')]
    private ?User $user = null;

    #[ORM\Column(name: 'NASIPAddress', type: 'string', length: 15, nullable: false)]
    private string $nasIpAddress;

    #[ORM\Column(name: 'ConnTotDuration', type: 'integer', nullable: false)]
    private int $totalDuration;

    #[ORM\Column(name: 'ConnMaxDuration', type: 'integer', nullable: false)]
    private int $maxDuration;

    #[ORM\Column(name: 'ConnMinDuration', type: 'integer', nullable: false)]
    private int $minDuration;

    #[ORM\Column(name: 'InputOctets', type: 'bigint', nullable: false)]
    private string $inputOctets;

    #[ORM\Column(name: 'OutputOctets', type: 'bigint', nullable: false)]
    private string $outputOctets;

    #[ORM\Column(name: 'AcctDate', type: 'date', nullable: false)]
    private DateTimeInterface $month;

    #[ORM\Column(name: 'ConnNum', type: 'integer', nullable: false)]
    private int $numberOfConnections;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getNasIpAddress(): string
    {
        return $this->nasIpAddress;
    }

    public function setNasIpAddress(string $nasIpAddress): self
    {
        $this->nasIpAddress = $nasIpAddress;
        return $this;
    }

    public function getTotalDuration(): int
    {
        return $this->totalDuration;
    }

    public function setTotalDuration(int $totalDuration): self
    {
        $this->totalDuration = $totalDuration;
        return $this;
    }

    public function getMaxDuration(): int
    {
        return $this->maxDuration;
    }

    public function setMaxDuration(int $maxDuration): self
    {
        $this->maxDuration = $maxDuration;
        return $this;
    }

    public function getMinDuration(): int
    {
        return $this->minDuration;
    }

    public function setMinDuration(int $minDuration): self
    {
        $this->minDuration = $minDuration;
        return $this;
    }

    public function getInputOctets(): string
    {
        return $this->inputOctets;
    }

    public function setInputOctets(string $inputOctets): self
    {
        $this->inputOctets = $inputOctets;
        return $this;
    }

    public function getOutputOctets(): string
    {
        return $this->outputOctets;
    }

    public function setOutputOctets(string $outputOctets): self
    {
        $this->outputOctets = $outputOctets;
        return $this;
    }

    public function getMonth(): DateTimeInterface
    {
        return $this->month;
    }

    public function setMonth(DateTimeInterface $month): self
    {
        $this->month = $month;
        return $this;
    }

    public function getNumberOfConnections(): int
    {
        return $this->numberOfConnections;
    }

    public function setNumberOfConnections(int $numberOfConnections): self
    {
        $this->numberOfConnections = $numberOfConnections;
        return $this;
    }
}
