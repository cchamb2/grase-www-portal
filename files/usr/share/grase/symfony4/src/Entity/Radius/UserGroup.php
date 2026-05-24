<?php

namespace App\Entity\Radius;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Table(name: 'radusergroup')]
#[ORM\Entity(repositoryClass: 'App\Entity\Radius\UserGroupRepository')]
class UserGroup
{
    #[ORM\Column(name: 'id', type: 'integer', options: ['unsigned' => true])]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'userGroups')]
    #[ORM\JoinColumn(name: 'UserName', referencedColumnName: 'username')]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Group::class, inversedBy: 'userGroups')]
    #[ORM\JoinColumn(name: 'GroupName', referencedColumnName: 'id')]
    #[Groups(['user_get'])]
    private ?Group $group = null;

    #[ORM\Column(type: 'integer')]
    #[Groups(['user_get'])]
    private ?int $priority = 1;

    public function setPriority(int $priority): self
    {
        $this->priority = $priority;
        return $this;
    }

    public function getPriority(): ?int
    {
        return $this->priority;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setGroup(?Group $group): self
    {
        $this->group = $group;
        return $this;
    }

    public function getGroup(): ?Group
    {
        return $this->group;
    }
}
