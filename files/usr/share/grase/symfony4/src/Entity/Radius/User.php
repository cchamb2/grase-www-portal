<?php

namespace App\Entity\Radius;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use DateTime;
use DateInterval;

#[ORM\Table(name: 'users')]
#[ORM\Entity(repositoryClass: 'App\Entity\Radius\UserRepository')]
class User
{
    public const RADIUS_CONFIG_USER = 'CoovaChilli';

    #[ORM\Column(type: 'string', length: 64)]
    #[ORM\Id]
    #[Groups(['user_get'])]
    private ?string $username = null;

    #[ORM\Column(type: 'string', nullable: true)]
    #[Groups(['user_get'])]
    private ?string $comment = null;

    #[ORM\OneToMany(targetEntity: Check::class, mappedBy: 'user', fetch: 'EAGER')]
    private Collection $radiusCheck;

    #[ORM\OneToMany(targetEntity: Reply::class, mappedBy: 'user', fetch: 'EAGER')]
    private Collection $radiusReply;

    #[ORM\OneToMany(targetEntity: UserGroup::class, mappedBy: 'user', fetch: 'EAGER', cascade: ['persist', 'remove'])]
    #[Groups(['user_get'])]
    private Collection $userGroups;

    #[ORM\OneToMany(targetEntity: Radacct::class, mappedBy: 'user', fetch: 'LAZY')]
    private Collection $radiusAccounting;

    private ?DateInterval $currentSessionTime = null;
    private ?int $currentDataUsage = null;
    private ?int $currentDataUsageIn = null;
    private ?int $currentDataUsageOut = null;
    private ?DateTime $lastLogout = null;

    public function __construct()
    {
        $this->radiusCheck = new ArrayCollection();
        $this->radiusReply = new ArrayCollection();
        $this->userGroups = new ArrayCollection();
        $this->radiusAccounting = new ArrayCollection();
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;
        return $this;
    }

    #[Groups(['user_get'])]
    public function getPassword(): ?string
    {
        $check = $this->getPasswordCheck();
        return $check ? $check->getValue() : null;
    }

    public function getPasswordCheck(): ?Check
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', 'Cleartext-Password'));
        return $this->radiusCheck->matching($criteria)->first() ?: null;
    }

    #[Groups(['user_get'])]
    public function getTimeLimit(): string
    {
        $check = $this->getTimeLimitCheck();
        if ($check) {
            $seconds = (int) $check->getValue();
            $interval = new DateInterval("PT{$seconds}S");
            return $interval->format('%H:%I:%S');
        }
        return '∞';
    }

    public function getTimeLimitCheck(): ?Check
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', 'Max-All-Session'));
        return $this->radiusCheck->matching($criteria)->first() ?: null;
    }

    public function getTimeLimitMinutes(): float|int
    {
        $seconds = $this->getTimeLimitSeconds();
        return $seconds ? $seconds / 60 : 0;
    }

    public function getTimeLimitSeconds(): ?string
    {
        $check = $this->getTimeLimitCheck();
        return $check ? $check->getValue() : null;
    }

    public function getDataLimitMebibyte(): ?float
    {
        $bytes = $this->getDataLimit();
        return $bytes ? $bytes / 1024 / 1024 : null;
    }

    #[Groups(['user_get'])]
    public function getDataLimit(): ?string
    {
        $check = $this->getDataLimitCheck();
        return $check ? $check->getValue() : null;
    }

    public function getDataLimitCheck(): ?Check
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', 'Max-Octets'));
        return $this->radiusCheck->matching($criteria)->first() ?: null;
    }

    #[Groups(['user_get'])]
    public function getExpiry(): ?DateTime
    {
        $check = $this->getExpiryCheck();
        return $check ? new DateTime($check->getValue()) : null;
    }

    public function getExpiryCheck(): ?Check
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', 'Expiration'));
        return $this->radiusCheck->matching($criteria)->first() ?: null;
    }

    public function getExpireAfterCheck(): ?Check
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', Check::GRASE_EXPIRE_AFTER));
        return $this->radiusCheck->matching($criteria)->first() ?: null;
    }

    public function getExpireAfter(): ?string
    {
        $check = $this->getExpireAfterCheck();
        return $check ? $check->getValue() : null;
    }

    public function addRadiuscheck(Check $radiuscheck): self
    {
        $this->radiusCheck[] = $radiuscheck;
        return $this;
    }

    public function removeRadiuscheck(Check $radiuscheck): void
    {
        $this->radiusCheck->removeElement($radiuscheck);
    }

    public function getRadiuscheck(): Collection
    {
        return $this->radiusCheck;
    }

    public function addRadiusReply(Reply $radiusReply): self
    {
        $this->radiusReply[] = $radiusReply;
        return $this;
    }

    public function removeRadiusReply(Reply $radiusReply): void
    {
        $this->radiusReply->removeElement($radiusReply);
    }

    public function getRadiusReply(): Collection
    {
        return $this->radiusReply;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): void
    {
        $this->comment = $comment;
    }

    public function addUserGroup(UserGroup $userGroup): self
    {
        $this->userGroups[] = $userGroup;
        return $this;
    }

    public function removeUserGroup(UserGroup $userGroup): void
    {
        $this->userGroups->removeElement($userGroup);
    }

    public function getAllUserGroupsNames(): string
    {
        $groupnames = [];
        foreach ($this->getUserGroups() as $usergroup) {
            $groupnames[] = $usergroup->getGroup()->getName();
        }
        return implode(',', $groupnames);
    }

    public function getUserGroups(): Collection
    {
        return $this->userGroups;
    }

    public function getPrimaryGroupName(): string
    {
        $primary = $this->getUserGroups()->first();
        return $primary ? $primary->getGroup()->getName() : '';
    }

    public function getPrimaryGroup(): ?Group
    {
        $primaryUserGroup = $this->getPrimaryUserGroup();
        return $primaryUserGroup ? $primaryUserGroup->getGroup() : null;
    }

    public function getPrimaryUserGroup(): ?UserGroup
    {
        return $this->getUserGroups()->first() ?: null;
    }

    public function addRadiusAccounting(Radacct $radiusAccounting): self
    {
        $this->radiusAccounting[] = $radiusAccounting;
        return $this;
    }

    public function removeRadiusAccounting(Radacct $radiusAccounting): void
    {
        $this->radiusAccounting->removeElement($radiusAccounting);
    }

    #[Groups(['user_get_2'])]
    public function getTotalSessionTime(): string
    {
        if ($this->currentSessionTime === null) {
            $sum = 0;
            foreach ($this->getRadiusAccounting() as $radactt) {
                $sum += $radactt->getAcctsessiontime();
            }
            $this->currentSessionTime = new DateInterval("PT{$sum}S");
        }
        return $this->currentSessionTime->format('%H:%I:%S');
    }

    public function getRadiusAccounting(): Collection
    {
        return $this->radiusAccounting;
    }

    #[Groups(['user_get_2'])]
    public function getDataUsageTotal(): int
    {
        if ($this->currentDataUsage === null) {
            $this->currentDataUsageOut = 0;
            $this->currentDataUsageIn = 0;
            foreach ($this->getRadiusAccounting() as $radactt) {
                $this->currentDataUsageOut += $radactt->getAcctoutputoctets();
                $this->currentDataUsageIn += $radactt->getAcctinputoctets();
            }
            $this->currentDataUsage = $this->currentDataUsageIn + $this->currentDataUsageOut;
        }
        return $this->currentDataUsage;
    }

    public function hydrateRadiusAccountingData(array $data): void
    {
        $this->currentDataUsageIn = $data['currentAcctInputOctets'];
        $this->currentDataUsageOut = $data['currentAcctOutputOctets'];
        $seconds = (int) $data['currentAcctSessionTime'];
        $this->currentSessionTime = new DateInterval("PT{$seconds}S");
        $this->currentDataUsage = $this->currentDataUsageIn + $this->currentDataUsageOut;
        $this->lastLogout = isset($data['lastLogout']) && $data['lastLogout'] ? new DateTime($data['lastLogout']) : null;
    }

    public function getLastLogout(): ?DateTime
    {
        return $this->lastLogout;
    }

    public function getLockCheck(): ?Check
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', Check::AUTH_TYPE));
        return $this->radiusCheck->matching($criteria)->first() ?: null;
    }

    public function isLocked(): bool
    {
        $check = $this->getLockCheck();
        return $check && $check->getValue() === Check::AUTH_TYPE_VALUE_REJECT;
    }

    public function getReplyMessageReply(): ?Reply
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq('attribute', Reply::REPLY_MESSAGE));
        return $this->radiusReply->matching($criteria)->first() ?: null;
    }

    public function getReplyMessage(): ?string
    {
        $reply = $this->getReplyMessageReply();
        return $reply ? $reply->getValue() : null;
    }
}
