<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="subscription_purchase", indexes={
 *     @ORM\Index(name="subscription_purchase_username_idx", columns={"username"}),
 *     @ORM\Index(name="subscription_purchase_status_idx", columns={"status"}),
 *     @ORM\Index(name="subscription_purchase_starts_at_idx", columns={"starts_at"}),
 *     @ORM\Index(name="subscription_purchase_ends_at_idx", columns={"ends_at"})
 * })
 * @ORM\Entity(repositoryClass="App\Repository\SubscriptionPurchaseRepository")
 */
class SubscriptionPurchase
{
    const STATUS_QUEUED = 'queued';
    const STATUS_ACTIVE = 'active';
    const STATUS_CONSUMED = 'consumed';
    const STATUS_CANCELLED = 'cancelled';

    /** @ORM\Column(name="id", type="integer") @ORM\Id @ORM\GeneratedValue(strategy="AUTO") */
    private $id;

    /** @ORM\Column(name="username", type="string", length=64) */
    private $username;

    /** @ORM\Column(name="plan_code", type="string", length=64) */
    private $planCode;

    /** @ORM\Column(name="status", type="string", length=32) */
    private $status = self::STATUS_QUEUED;

    /** @ORM\Column(name="starts_at", type="datetime", nullable=true) */
    private $startsAt;

    /** @ORM\Column(name="ends_at", type="datetime", nullable=true) */
    private $endsAt;

    /** @ORM\Column(name="data_octets_purchased", type="bigint", nullable=true) */
    private $dataOctetsPurchased;

    /** @ORM\Column(name="time_seconds_purchased", type="integer", nullable=true) */
    private $timeSecondsPurchased;

    /** @ORM\Column(name="price_cents", type="integer", nullable=true) */
    private $priceCents;

    /** @ORM\Column(name="currency", type="string", length=3, nullable=true) */
    private $currency;

    /** @ORM\Column(name="payment_reference", type="string", length=255, nullable=true) */
    private $paymentReference;

    /** @ORM\Column(name="payment_approval_code", type="string", length=128, nullable=true) */
    private $paymentApprovalCode;

    /** @ORM\Column(name="payment_card_last_four", type="string", length=4, nullable=true) */
    private $paymentCardLastFour;

    /** @ORM\Column(name="created_at", type="datetime") */
    private $createdAt;

    /** @ORM\Column(name="updated_at", type="datetime") */
    private $updatedAt;

    /** @ORM\Column(name="notes", type="text", nullable=true) */
    private $notes;

    public function getId() { return $this->id; }
    public function getUsername() { return $this->username; }
    public function setUsername($username) { $this->username = $username; return $this; }
    public function getPlanCode() { return $this->planCode; }
    public function setPlanCode($planCode) { $this->planCode = $planCode; return $this; }
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    public function getStartsAt() { return $this->startsAt; }
    public function setStartsAt(?\DateTimeInterface $startsAt) { $this->startsAt = $startsAt; return $this; }
    public function getEndsAt() { return $this->endsAt; }
    public function setEndsAt(?\DateTimeInterface $endsAt) { $this->endsAt = $endsAt; return $this; }
    public function getDataOctetsPurchased() { return $this->dataOctetsPurchased; }
    public function setDataOctetsPurchased($dataOctetsPurchased) { $this->dataOctetsPurchased = $dataOctetsPurchased; return $this; }
    public function getTimeSecondsPurchased() { return $this->timeSecondsPurchased; }
    public function setTimeSecondsPurchased($timeSecondsPurchased) { $this->timeSecondsPurchased = $timeSecondsPurchased; return $this; }
    public function getPriceCents() { return $this->priceCents; }
    public function setPriceCents($priceCents) { $this->priceCents = $priceCents; return $this; }
    public function getCurrency() { return $this->currency; }
    public function setCurrency($currency) { $this->currency = $currency; return $this; }
    public function getPaymentReference() { return $this->paymentReference; }
    public function setPaymentReference($paymentReference) { $this->paymentReference = $paymentReference; return $this; }
    public function getPaymentApprovalCode() { return $this->paymentApprovalCode; }
    public function setPaymentApprovalCode($paymentApprovalCode) { $this->paymentApprovalCode = $paymentApprovalCode; return $this; }
    public function getPaymentCardLastFour() { return $this->paymentCardLastFour; }
    public function setPaymentCardLastFour($paymentCardLastFour) { $this->paymentCardLastFour = $paymentCardLastFour; return $this; }
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt(\DateTimeInterface $createdAt) { $this->createdAt = $createdAt; return $this; }
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt(\DateTimeInterface $updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    public function getNotes() { return $this->notes; }
    public function setNotes($notes) { $this->notes = $notes; return $this; }
}
