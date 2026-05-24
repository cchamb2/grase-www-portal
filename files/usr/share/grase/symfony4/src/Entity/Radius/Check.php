<?php

namespace App\Entity\Radius;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'radcheck')]
#[ORM\Index(columns: ['UserName', 'Attribute', 'op'], name: 'userattribute_check')]
#[ORM\Entity(repositoryClass: 'App\Entity\Radius\CheckRepository')]
class Check
{
    public const GRASE_EXPIRE_AFTER = 'GRASE-ExpireAfter';
    public const EXPIRATION = 'Expiration';
    public const MAX_OCTETS = 'Max-Octets';
    public const MAX_ALL_SESSION = 'Max-All-Session';
    public const AUTH_TYPE = 'Auth-Type';
    public const AUTH_TYPE_VALUE_REJECT = 'Reject';

    #[ORM\Column(name: 'id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'radiusCheck')]
    #[ORM\JoinColumn(name: 'UserName', referencedColumnName: 'username', nullable: false)]
    private ?User $user = null;

    #[ORM\Column(name: 'Attribute', type: 'string', length: 64)]
    private ?string $attribute = null;

    #[ORM\Column(name: 'op', type: 'string', length: 2)]
    private ?string $op = ':=';

    #[ORM\Column(name: 'Value', type: 'string', length: 255)]
    private ?string $value = null;

    public function getId(): ?int { return $this->id; }
    public function setAttribute(?string $attribute): self { $this->attribute = $attribute; return $this; }
    public function getAttribute(): ?string { return $this->attribute; }
    public function setOp(?string $op): self { $this->op = $op; return $this; }
    public function getOp(): ?string { return $this->op; }
    public function setValue(?string $value): self { $this->value = $value; return $this; }
    public function getValue(): ?string { return $this->value; }
    public function setUser(?User $user): self { $this->user = $user; return $this; }
    public function getUser(): ?User { return $this->user; }
}
