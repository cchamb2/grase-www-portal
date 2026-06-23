<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="password_reset")
 * @ORM\Entity
 */
class PasswordReset
{
    /**
     * @ORM\Column(type="string", length=16)
     * @ORM\Id
     */
    private $username;

    /** @ORM\Column(type="string", length=255) */
    private $email;

    /** @ORM\Column(name="verification_code", type="string", length=6, nullable=true) */
    private $verificationCode;

    /** @ORM\Column(name="mfa_expires_at", type="datetime", nullable=true) */
    private $mfaExpiresAt;

    /** @ORM\Column(name="verified_at", type="datetime", nullable=true) */
    private $verifiedAt;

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

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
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

    public function getVerifiedAt()
    {
        return $this->verifiedAt;
    }

    public function setVerifiedAt(?\DateTimeInterface $verifiedAt)
    {
        $this->verifiedAt = $verifiedAt;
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
