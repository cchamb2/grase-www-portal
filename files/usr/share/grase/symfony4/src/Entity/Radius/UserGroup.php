<?php

namespace App\Entity\Radius;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * UserGroup
 *
 * @ORM\Table(name="radusergroup")
 * @ORM\Entity(repositoryClass="App\Entity\Radius\UserGroupRepository")
 */
class UserGroup
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer",  options={"unsigned":true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private ?int $id = null;

    /**
     * @ORM\ManyToOne(targetEntity="User", inversedBy="userGroups")
     * @ORM\JoinColumn(name="UserName", referencedColumnName="username")
     */
    private ?User $user = null;

    /**
     * @var string
     *
     * @ORM\ManyToOne(targetEntity="Group", inversedBy="userGroups")
     * @ORM\JoinColumn(name="GroupName", referencedColumnName="id")
     *
     * @Groups({"user_get"})
     */
    private ?Group $group = null;

    /**
     * @ORM\Column(type="integer")
     *
     * @Groups({"user_get"})
     */
    private ?int $priority = 1;

    /**
     * Set priority
     *
     * @param int $priority
     *
     * @return UserGroup
     */
    public function setPriority($priority)
    {
        $this->priority = $priority;

        return $this;
    }

    /**
     * Get priority
     *
     * @return int
     */
    public function getPriority()
    {
        return $this->priority;
    }

    /**
     * Set user
     *
     * @param User $user
     *
     * @return UserGroup
     */
    public function setUser(User $user)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * Get user
     *
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * Set group
     *
     * @param Group $group
     *
     * @return UserGroup
     */
    public function setGroup(Group $group)
    {
        $this->group = $group;

        return $this;
    }

    /**
     * Get group
     *
     * @return Group
     */
    public function getGroup()
    {
        return $this->group;
    }
}
