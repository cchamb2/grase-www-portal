<?php

namespace App\Entity\Radmin;

use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

class UserRepository extends EntityRepository implements PasswordUpgraderInterface
{
    /**
     * {@inheritdoc}
     *
     * @param PasswordAuthenticatedUserInterface $user
     * @param string                             $newHashedPassword
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws OptimisticLockException
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        $user->setPassword($newHashedPassword);

        $this->getEntityManager()->flush($user);
    }
}
