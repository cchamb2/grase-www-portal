<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="self_registration")
 * @ORM\Entity
 */
class SelfRegistration
{
    /**
     * @ORM\Column(type="string", length=16)
     * @ORM\Id
     */
    private $username;

    /** @ORM\Column(name="password", type="string", length=255) */
    private $password;

    /** @ORM\Column(name="first_name", type="string", length=255, nullable=true) */
    private $firstName;

    /** @ORM\Column(name="last_name", type="string", length=255, nullable=true) */
    private $lastName;

    /** @ORM\Column(type="string", length=255, unique=true, nullable=true) */
    private $email;

    /** @ORM\Column(name="voucher_username", type="string", length=64, nullable=true) */
    private $voucherUsername;

    /** @ORM\Column(name="verification_code", type="string", length=6, nullable=true) */
    private $verificationCode;

    /** @ORM\Column(name="mfa_expires_at", type="datetime", nullable=true) */
    private $mfaExpiresAt;

    /** @ORM\Column(name="original_url", type="string", length=2048, nullable=true) */
    private $originalUrl;

    /** @ORM\Column(name="created_at", type="datetime") */
    private $createdAt;

    public function getUsername()
    {
        return $this->username;
    }

    public function setUsername($username)
    {
        $this->username = $username;
        return $this;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword($password)
    {
        $this->password = $password;
        return $this;
    }

    public function getFirstName()
    {
        return $this->firstName;
    }

    public function setFirstName($firstName)
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName()
    {
        return $this->lastName;
    }

    public function setLastName($lastName)
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getRealName()
    {
        return trim((string) $this->firstName . ' ' . (string) $this->lastName);
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    public function getVoucherUsername()
    {
        return $this->voucherUsername;
    }

    public function setVoucherUsername($voucherUsername)
    {
        $this->voucherUsername = $voucherUsername ?: null;
        return $this;
    }

    public function getVerificationCode()
    {
        return $this->verificationCode;
    }

    public function setVerificationCode($verificationCode)
    {
        $this->verificationCode = $verificationCode ?: null;
        return $this;
    }

    public function getMfaExpiresAt()
    {
        return $this->mfaExpiresAt;
    }

    public function setMfaExpiresAt(?\DateTimeInterface $mfaExpiresAt)
    {
        $this->mfaExpiresAt = $mfaExpiresAt;
        return $this;
    }

    public function getOriginalUrl()
    {
        return $this->originalUrl;
    }

    public function setOriginalUrl($originalUrl)
    {
        $this->originalUrl = $originalUrl ?: null;
        return $this;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt)
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
