<?php

namespace App\Entity\Radius;

use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use DateTime;
use App\Validator\Constraints as GraseAssert;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Table(name: 'groups')]
#[ORM\Entity(repositoryClass: 'App\Entity\Radius\GroupRepository')]
class Group
{
    #[ORM\Column(name: 'id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: 'string', length: 255)]
    #[Groups(['user_get'])]
    private ?string $name = null;

    #[ORM\Column(name: 'Expiry', type: 'string', length: 100, nullable: true)]
    #[GraseAssert\StrToTime]
    #[Groups(['user_get'])]
    private ?string $expiry = null;

    #[ORM\Column(name: 'ExpireAfter', type: 'string', length: 100, nullable: true)]
    #[GraseAssert\StrToTime]
    #[Groups(['user_get'])]
    private ?string $expireAfter = null;

    #[ORM\Column(name: 'MaxOctets', type: 'integer', nullable: true)]
    #[Groups(['user_get'])]
    private ?int $maxOctets = null;

    #[ORM\Column(name: 'MaxSeconds', type: 'integer', nullable: true)]
    #[Groups(['user_get'])]
    private ?int $maxSeconds = null;

    #[ORM\Column(name: 'Comment', type: 'string', length: 300, nullable: true)]
    #[Groups(['user_get'])]
    private ?string $comment = null;

    #[ORM\Column(name: 'lastUpdated', type: 'datetime')]
    #[ORM\Version]
    private ?DateTimeInterface $lastUpdated = null;

    #[ORM\OneToMany(targetEntity: UserGroup::class, mappedBy: 'group', fetch: 'EAGER')]
    private Collection $userGroups;

    public function __construct()
    {
        $this->userGroups = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function addUsergroup(UserGroup $userGroups): self
    {
        $this->userGroups[] = $userGroups;
        return $this;
    }

    public function removeUsergroup(UserGroup $userGroups): void
    {
        $this->userGroups->removeElement($userGroups);
    }

    public function getUsergroups(): Collection
    {
        return $this->userGroups;
    }

    public function setExpiry(?string $expiry): self
    {
        $this->expiry = $expiry;
        return $this;
    }

    public function getExpiry(): ?string
    {
        return $this->expiry;
    }

    public function setExpireAfter(?string $expireAfter): self
    {
        $this->expireAfter = $expireAfter;
        return $this;
    }

    public function getExpireAfter(): ?string
    {
        return $this->expireAfter;
    }

    public function setMaxOctets(?int $maxOctets): self
    {
        $this->maxOctets = $maxOctets;
        return $this;
    }

    public function getMaxOctets(): ?int
    {
        return $this->maxOctets;
    }

    public function setMaxSeconds(?int $maxSeconds): self
    {
        $this->maxSeconds = $maxSeconds;
        return $this;
    }

    public function getMaxSeconds(): ?int
    {
        return $this->maxSeconds;
    }

    public function setComment(?string $comment): self
    {
        $this->comment = $comment;
        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setLastUpdated(?DateTimeInterface $lastUpdated): self
    {
        $this->lastUpdated = $lastUpdated;
        return $this;
    }

    public function getLastUpdated(): ?DateTimeInterface
    {
        return $this->lastUpdated;
    }
}
