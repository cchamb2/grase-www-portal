<?php

namespace App\Service;

use App\Data\SelfRegistrationSettingsData;
use App\Entity\SelfRegistration;
use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

class SelfRegistrationMailer
{
    /** @var SettingsUtils */
    private $settingsUtils;

    public function __construct(SettingsUtils $settingsUtils)
    {
        $this->settingsUtils = $settingsUtils;
    }

    public function sendVerificationCode(SelfRegistration $registration, string $code)
    {
        $transport = Transport::fromDsn($this->buildDsn());
        $mailer = new Mailer($transport);

        $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);
        $subject = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_EMAIL_SUBJECT);
        $body = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_EMAIL_BODY);
        $body = str_replace('{{ code }}', $code, $body);

        $email = (new Email())
            ->from($from)
            ->to($registration->getEmail())
            ->subject($subject)
            ->text($body);

        $mailer->send($email);
    }

    private function buildDsn()
    {
        $authMode = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_AUTH_MODE);
        $host = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_HOST);
        $port = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PORT) ?: 587;
        $username = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME);
        $password = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PASSWORD);
        $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);

        if (!$authMode) {
            $authMode = SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD;
        }

        if (!$host || !$from) {
            throw new \RuntimeException('Self registration SMTP settings are incomplete.');
        }

        if (SelfRegistrationSettingsData::SMTP_AUTH_MODE_GOOGLE_OAUTH2 === $authMode) {
            throw new \RuntimeException('Google OAuth2 SMTP authentication is not implemented yet.');
        }

        if (SelfRegistrationSettingsData::SMTP_AUTH_MODE_NONE === $authMode) {
            return sprintf('smtp://%s:%d', $host, $port);
        }

        if (SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD !== $authMode) {
            throw new \RuntimeException('Self registration SMTP authentication mode is invalid.');
        }

        if (!$username || !$password) {
            throw new \RuntimeException('Self registration SMTP username/password settings are incomplete.');
        }

        return sprintf(
            'smtp://%s:%s@%s:%d',
            rawurlencode((string) $username),
            rawurlencode((string) $password),
            $host,
            $port
        );
    }
}
