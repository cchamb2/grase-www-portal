<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="user_billing_profile")
 * @ORM\Entity
 */
class UserBillingProfile
{
    /** @ORM\Column(name="username", type="string", length=64) @ORM\Id */
    private $username;

    /** @ORM\Column(name="address_line1", type="string", length=255, nullable=true) */
    private $addressLine1;

    /** @ORM\Column(name="address_line2", type="string", length=255, nullable=true) */
    private $addressLine2;

    /** @ORM\Column(name="city", type="string", length=255, nullable=true) */
    private $city;

    /** @ORM\Column(name="state_region", type="string", length=255, nullable=true) */
    private $stateRegion;

    /** @ORM\Column(name="postal_code", type="string", length=32, nullable=true) */
    private $postalCode;

    /** @ORM\Column(name="country", type="string", length=2, nullable=true) */
    private $country;

    /** @ORM\Column(name="created_at", type="datetime") */
    private $createdAt;

    /** @ORM\Column(name="updated_at", type="datetime") */
    private $updatedAt;

    public function getUsername() { return $this->username; }
    public function setUsername($username) { $this->username = $username; return $this; }
    public function getAddressLine1() { return $this->addressLine1; }
    public function setAddressLine1($addressLine1) { $this->addressLine1 = $addressLine1 ?: null; return $this; }
    public function getAddressLine2() { return $this->addressLine2; }
    public function setAddressLine2($addressLine2) { $this->addressLine2 = $addressLine2 ?: null; return $this; }
    public function getCity() { return $this->city; }
    public function setCity($city) { $this->city = $city ?: null; return $this; }
    public function getStateRegion() { return $this->stateRegion; }
    public function setStateRegion($stateRegion) { $this->stateRegion = $stateRegion ?: null; return $this; }
    public function getPostalCode() { return $this->postalCode; }
    public function setPostalCode($postalCode) { $this->postalCode = $postalCode ?: null; return $this; }
    public function getCountry() { return $this->country; }
    public function setCountry($country) { $this->country = $country ? strtoupper($country) : null; return $this; }
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt(\DateTimeInterface $createdAt) { $this->createdAt = $createdAt; return $this; }
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt(\DateTimeInterface $updatedAt) { $this->updatedAt = $updatedAt; return $this; }
}
