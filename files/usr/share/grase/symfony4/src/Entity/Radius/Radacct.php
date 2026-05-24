<?php

namespace App\Entity\Radius;

use DateTime;
use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'radacct')]
#[ORM\Entity]
class Radacct
{
    #[ORM\Column(name: 'radacctid', type: 'bigint')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?string $radacctid = null;

    #[ORM\Column(name: 'AcctSessionId', type: 'string', length: 32, nullable: false)]
    private string $acctsessionid;

    #[ORM\Column(name: 'AcctUniqueId', type: 'string', length: 32, nullable: true)]
    private ?string $acctuniqueid = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'radiusAccounting')]
    #[ORM\JoinColumn(name: 'UserName', referencedColumnName: 'username')]
    private ?User $user = null;

    #[ORM\Column(name: 'Groupname', type: 'string', length: 64, nullable: false)]
    private string $groupname;

    #[ORM\Column(name: 'Realm', type: 'string', length: 64, nullable: true)]
    private ?string $realm = null;

    #[ORM\Column(name: 'NASIPAddress', type: 'string', length: 15, nullable: false)]
    private string $nasipaddress;

    #[ORM\Column(name: 'NASPortId', type: 'string', length: 32, nullable: true)]
    private ?string $nasportid = null;

    #[ORM\Column(name: 'NASPortType', type: 'string', length: 32, nullable: true)]
    private ?string $nasporttype = null;

    #[ORM\Column(name: 'AcctStartTime', type: 'datetime', nullable: true)]
    private ?DateTimeInterface $acctstarttime = null;

    #[ORM\Column(name: 'acctupdatetime', type: 'datetime', nullable: true)]
    private ?DateTimeInterface $acctUpdateTime = null;

    #[ORM\Column(name: 'AcctStopTime', type: 'datetime', nullable: true)]
    private ?DateTimeInterface $acctstoptime = null;

    #[ORM\Column(name: 'acctinterval', type: 'integer', nullable: true)]
    private ?int $acctInterval = null;

    #[ORM\Column(name: 'AcctSessionTime', type: 'integer', nullable: true)]
    private ?int $acctsessiontime = null;

    #[ORM\Column(name: 'AcctAuthentic', type: 'string', length: 32, nullable: true)]
    private ?string $acctauthentic = null;

    #[ORM\Column(name: 'ConnectInfo_start', type: 'string', length: 50, nullable: true)]
    private ?string $connectinfoStart = null;

    #[ORM\Column(name: 'ConnectInfo_stop', type: 'string', length: 50, nullable: true)]
    private ?string $connectinfoStop = null;

    #[ORM\Column(name: 'AcctInputOctets', type: 'bigint', nullable: true)]
    private ?string $acctinputoctets = null;

    #[ORM\Column(name: 'AcctOutputOctets', type: 'bigint', nullable: true)]
    private ?string $acctoutputoctets = null;

    #[ORM\Column(name: 'CalledStationId', type: 'string', length: 50, nullable: false)]
    private string $calledstationid;

    #[ORM\Column(name: 'CallingStationId', type: 'string', length: 50, nullable: false)]
    private string $callingstationid;

    #[ORM\Column(name: 'AcctTerminateCause', type: 'string', length: 32, nullable: false)]
    private string $acctterminatecause;

    #[ORM\Column(name: 'ServiceType', type: 'string', length: 32, nullable: true)]
    private ?string $servicetype = null;

    #[ORM\Column(name: 'FramedProtocol', type: 'string', length: 32, nullable: true)]
    private ?string $framedprotocol = null;

    #[ORM\Column(name: 'FramedIPAddress', type: 'string', length: 15, nullable: false)]
    private string $framedipaddress;

    // Getters and setters – we can add them as needed, but for schema update, the properties are enough.
    // Let's add minimal getters to avoid issues.
    public function getRadacctid(): ?string { return $this->radacctid; }
    public function getAcctsessionid(): string { return $this->acctsessionid; }
    public function getAcctuniqueid(): ?string { return $this->acctuniqueid; }
    public function getUser(): ?User { return $this->user; }
    public function getGroupname(): string { return $this->groupname; }
    public function getRealm(): ?string { return $this->realm; }
    public function getNasipaddress(): string { return $this->nasipaddress; }
    public function getNasportid(): ?string { return $this->nasportid; }
    public function getNasporttype(): ?string { return $this->nasporttype; }
    public function getAcctstarttime(): ?DateTimeInterface { return $this->acctstarttime; }
    public function getAcctUpdateTime(): ?DateTimeInterface { return $this->acctUpdateTime; }
    public function getAcctstoptime(): ?DateTimeInterface { return $this->acctstoptime; }
    public function getAcctInterval(): ?int { return $this->acctInterval; }
    public function getAcctsessiontime(): ?int { return $this->acctsessiontime; }
    public function getAcctauthentic(): ?string { return $this->acctauthentic; }
    public function getConnectinfoStart(): ?string { return $this->connectinfoStart; }
    public function getConnectinfoStop(): ?string { return $this->connectinfoStop; }
    public function getAcctinputoctets(): ?string { return $this->acctinputoctets; }
    public function getAcctoutputoctets(): ?string { return $this->acctoutputoctets; }
    public function getCalledstationid(): string { return $this->calledstationid; }
    public function getCallingstationid(): string { return $this->callingstationid; }
    public function getAcctterminatecause(): string { return $this->acctterminatecause; }
    public function getServicetype(): ?string { return $this->servicetype; }
    public function getFramedprotocol(): ?string { return $this->framedprotocol; }
    public function getFramedipaddress(): string { return $this->framedipaddress; }

    // Setters omitted for brevity – they are not needed for schema update.
}
