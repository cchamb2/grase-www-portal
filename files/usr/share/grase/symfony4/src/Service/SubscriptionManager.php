<?php

namespace App\Service;

use App\Entity\Radius\Check;
use App\Entity\Radius\Group;
use App\Entity\Radius\User;
use App\Entity\Radius\UserGroup;
use App\Entity\SubscriptionPurchase;
use Doctrine\ORM\EntityManagerInterface;

class SubscriptionManager
{
    private const PREMIUM_GROUP_NAME = 'Premium';
    private const TIME_ONLY_DURATION_DAYS = 30;

    /** @var EntityManagerInterface */
    private $em;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->em = $entityManager;
    }

    public function createResourcePurchaseForUser(
        User $user,
        int $timeSeconds,
        int $dataOctets,
        $paymentReference = null,
        ?int $priceCents = null,
        ?string $currency = null,
        ?string $paymentApprovalCode = null,
        ?string $paymentCardLastFour = null
    ): SubscriptionPurchase {
        if ($timeSeconds <= 0 && $dataOctets <= 0) {
            throw new \InvalidArgumentException('A subscription purchase must include time, bandwidth, or both.');
        }

        $now = new \DateTimeImmutable();

        $purchase = new SubscriptionPurchase();
        $purchase->setUsername($user->getUsername());
        $purchase->setPlanCode($this->buildResourcePurchaseCode($timeSeconds, $dataOctets));
        $purchase->setDataOctetsPurchased($dataOctets > 0 ? $dataOctets : null);
        $purchase->setTimeSecondsPurchased($timeSeconds > 0 ? $timeSeconds : null);
        $purchase->setPriceCents($priceCents);
        $purchase->setCurrency($currency ? strtoupper($currency) : null);
        $purchase->setPaymentReference($paymentReference);
        $purchase->setPaymentApprovalCode($paymentApprovalCode);
        $purchase->setPaymentCardLastFour($paymentCardLastFour);
        $purchase->setCreatedAt($now);
        $purchase->setUpdatedAt($now);
        $purchase->setStatus(SubscriptionPurchase::STATUS_QUEUED);
        $purchase->setStartsAt(null);
        $purchase->setEndsAt(null);
        $purchase->setNotes($this->buildResourcePurchaseNotes($timeSeconds, $dataOctets));

        $this->em->persist($purchase);
        $this->em->flush();

        $this->activatePurchase($purchase);

        return $purchase;
    }

    public function activatePurchase(SubscriptionPurchase $purchase)
    {
        if (SubscriptionPurchase::STATUS_QUEUED !== $purchase->getStatus()) {
            throw new \RuntimeException('Only queued subscription purchases can be activated.');
        }

        /** @var User|null $user */
        $user = $this->em->getRepository(User::class)->find($purchase->getUsername());

        if (!$user) {
            throw new \RuntimeException(sprintf('Radius user "%s" was not found.', $purchase->getUsername()));
        }

        $now = new \DateTimeImmutable();

        $dataOctets = $purchase->getDataOctetsPurchased();
        $timeSeconds = $purchase->getTimeSecondsPurchased();

        $hasData = null !== $dataOctets && (int) $dataOctets > 0;
        $hasTime = null !== $timeSeconds && (int) $timeSeconds > 0;

        $this->moveUserToPremiumGroup($user);

        if ($hasData) {
            $this->removeExpiration($user);
            $this->addRemainingDataOctets($user, (int) $dataOctets);
        }

        if ($hasTime) {
            if ($hasData) {
                $this->removeExpiration($user);
                $this->setTimeSeconds($user, (int) $timeSeconds);
                $purchase->setEndsAt(null);
            } else {
                $this->setTimeSeconds($user, (int) $timeSeconds);
                $purchase->setEndsAt($this->setExpirationDays($user, $now, self::TIME_ONLY_DURATION_DAYS));
            }
        } else {
            $purchase->setEndsAt(null);
        }

        if (!$hasData && $hasTime) {
            // Time-only accounts expire after 30 days.
        } elseif ($hasData) {
            // Bandwidth-only and time+bandwidth accounts do not expire.
            $this->removeExpiration($user);
            $purchase->setEndsAt(null);
        }

        $purchase->setStartsAt($now);
        $purchase->setStatus(SubscriptionPurchase::STATUS_ACTIVE);
        $purchase->setUpdatedAt($now);

        $this->em->persist($purchase);
        $this->em->flush();
    }

    public function addRemainingDataOctets(User $user, int $octets)
    {
        if ($octets <= 0) {
            return;
        }

        $existing = $user->getDataLimit();
        $newValue = (null === $existing) ? $octets : ((int) $existing + $octets);

        $this->setCheckValue($user, Check::MAX_OCTETS, (string) $newValue);
    }

    public function addRemainingTimeSeconds(User $user, int $seconds)
    {
        if ($seconds <= 0) {
            return;
        }

        $existing = $user->getTimeLimitSeconds();
        $newValue = (null === $existing) ? $seconds : ((int) $existing + $seconds);

        $this->setCheckValue($user, Check::MAX_ALL_SESSION, (string) $newValue);
    }

    public function isActiveTimeOnlySubscription(User $user, ?\DateTimeInterface $now = null)
    {
        $expiry = $user->getExpiry();

        if (!$expiry) {
            return false;
        }

        $now = $now ?: new \DateTimeImmutable();

        return $expiry > $now
            && null !== $user->getTimeLimitSeconds()
            && null === $user->getDataLimit();
    }

    private function moveUserToPremiumGroup(User $user): void
    {
        /** @var Group|null $premiumGroup */
        $premiumGroup = $this->em->getRepository(Group::class)->findOneBy([
            'name' => self::PREMIUM_GROUP_NAME,
        ]);

        if (!$premiumGroup) {
            return;
        }

        $primaryUserGroup = $user->getPrimaryUserGroup();

        if ($primaryUserGroup) {
            $primaryUserGroup->setGroup($premiumGroup);
            $this->em->persist($primaryUserGroup);
            return;
        }

        $userGroup = new UserGroup();
        $userGroup->setUser($user);
        $userGroup->setGroup($premiumGroup);
        $userGroup->setPriority(1);

        $user->addUserGroup($userGroup);

        $this->em->persist($userGroup);
    }

    private function buildResourcePurchaseCode(int $timeSeconds, int $dataOctets): string
    {
        $timePart = $timeSeconds > 0
            ? 'time-' . $this->formatHoursForCode($timeSeconds)
            : 'time-0';

        $dataPart = $dataOctets > 0
            ? 'data-' . $this->formatDataForCode($dataOctets)
            : 'data-0';

        return 'custom-' . $timePart . '-' . $dataPart;
    }

    private function buildResourcePurchaseNotes(int $timeSeconds, int $dataOctets): string
    {
        $parts = [];

        if ($timeSeconds > 0) {
            $parts[] = 'Time allowance: ' . $this->formatHours($timeSeconds) . ' per day';
        } else {
            $parts[] = 'Time allowance: none';
        }

        if ($dataOctets > 0) {
            $parts[] = 'Bandwidth allowance: ' . $this->formatData($dataOctets);
        } else {
            $parts[] = 'Bandwidth allowance: none';
        }

        if ($timeSeconds > 0 && $dataOctets <= 0) {
            $parts[] = 'Expiration: 30 days';
        } else {
            $parts[] = 'Expiration: none';
        }

        return implode('; ', $parts);
    }

    private function formatHours(int $seconds): string
    {
        $hours = $seconds / 3600;

        if (abs($hours - round($hours)) < 0.001) {
            return sprintf('%d hour%s', (int) round($hours), 1 === (int) round($hours) ? '' : 's');
        }

        return number_format($hours, 1) . ' hours';
    }

    private function formatHoursForCode(int $seconds): string
    {
        $hours = $seconds / 3600;

        return str_replace('.', '_', number_format($hours, 1)) . 'h';
    }

    private function formatData(int $octets): string
    {
        $mebibytes = (int) round($octets / 1024 / 1024);

        if ($mebibytes >= 1024 && 0 === $mebibytes % 1024) {
            return (int) ($mebibytes / 1024) . ' GB';
        }

        return $mebibytes . ' MB';
    }

    private function formatDataForCode(int $octets): string
    {
        $mebibytes = (int) round($octets / 1024 / 1024);

        if ($mebibytes >= 1024 && 0 === $mebibytes % 1024) {
            return (int) ($mebibytes / 1024) . 'gb';
        }

        return $mebibytes . 'mb';
    }

    private function setExpirationDays(User $user, \DateTimeInterface $startsAt, int $days): \DateTimeInterface
    {
        $expiresAt = new \DateTimeImmutable('@' . $startsAt->getTimestamp());
        $expiresAt = $expiresAt->modify('+' . $days . ' days');

        $this->setCheckValue($user, Check::EXPIRATION, $expiresAt->format('Y-m-d H:i:s'));

        return $expiresAt;
    }

    private function setTimeSeconds(User $user, int $seconds)
    {
        if ($seconds <= 0) {
            return;
        }

        $this->setCheckValue($user, Check::MAX_ALL_SESSION, (string) $seconds);
    }

    private function removeExpiration(User $user)
    {
        $expiryCheck = $user->getExpiryCheck();

        if (!$expiryCheck) {
            return;
        }

        $user->removeRadiuscheck($expiryCheck);
        $this->em->remove($expiryCheck);
    }

    private function setCheckValue(User $user, string $attribute, string $value)
    {
        $check = null;

        foreach ($user->getRadiuscheck() as $candidate) {
            if ($candidate->getAttribute() === $attribute) {
                $check = $candidate;
                break;
            }
        }

        if (!$check) {
            $check = new Check();
            $check->setUser($user);
            $check->setAttribute($attribute);
            $check->setOp(':=');
            $user->addRadiuscheck($check);
        }

        $check->setValue($value);

        $this->em->persist($check);
    }
}
