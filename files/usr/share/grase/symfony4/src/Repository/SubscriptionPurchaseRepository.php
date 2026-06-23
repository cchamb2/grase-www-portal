<?php

namespace App\Repository;

use App\Entity\SubscriptionPurchase;
use Doctrine\ORM\EntityRepository;

class SubscriptionPurchaseRepository extends EntityRepository
{
    /**
     * @return SubscriptionPurchase[]
     */
    public function findQueuedForUser($username)
    {
        return $this->createQueryBuilder('p')
            ->where('p.username = :username')
            ->andWhere('p.status = :status')
            ->setParameter('username', $username)
            ->setParameter('status', SubscriptionPurchase::STATUS_QUEUED)
            ->orderBy('p.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return SubscriptionPurchase|null
     */
    public function findActiveForUser($username)
    {
        return $this->createQueryBuilder('p')
            ->where('p.username = :username')
            ->andWhere('p.status = :status')
            ->setParameter('username', $username)
            ->setParameter('status', SubscriptionPurchase::STATUS_ACTIVE)
            ->orderBy('p.startsAt', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return SubscriptionPurchase[]
     */
    public function findQueuedReadyToActivate(\DateTimeInterface $now)
    {
        return $this->createQueryBuilder('p')
            ->where('p.status = :status')
            ->andWhere('p.startsAt IS NULL OR p.startsAt <= :now')
            ->setParameter('status', SubscriptionPurchase::STATUS_QUEUED)
            ->setParameter('now', $now)
            ->orderBy('p.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
