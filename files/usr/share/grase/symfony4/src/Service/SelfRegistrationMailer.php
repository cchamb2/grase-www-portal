<?php

namespace App\Service;

use App\Data\SelfRegistrationSettingsData;
use App\Entity\SelfRegistration;
use App\Entity\Setting;
use App\Util\SettingsUtils;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Transport\Smtp\Auth\XOAuth2Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Email;

class SelfRegistrationMailer
{
    /** @var SettingsUtils */
    private $settingsUtils;

    /** @var GoogleOAuth2AccessTokenProvider */
    private $googleOAuth2AccessTokenProvider;

    /** @var LoggerInterface */
    private $logger;

    public function __construct(
        SettingsUtils $settingsUtils,
        GoogleOAuth2AccessTokenProvider $googleOAuth2AccessTokenProvider,
        LoggerInterface $logger
    ) {
        $this->settingsUtils = $settingsUtils;
        $this->googleOAuth2AccessTokenProvider = $googleOAuth2AccessTokenProvider;
        $this->logger = $logger;
    }

    public function sendVerificationCode(SelfRegistration $registration, string $code)
    {
        try {
            $mailer = new Mailer($this->buildTransport());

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
        } catch (\Throwable $exception) {
            $this->logger->error('Self-registration verification email failed.', [
                'username' => $registration->getUsername(),
                'email' => $registration->getEmail(),
                'auth_mode' => $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_AUTH_MODE),
                'smtp_host' => $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_HOST),
                'smtp_port' => $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PORT),
                'smtp_username' => $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME),
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    private function buildTransport()
    {
        $authMode = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_AUTH_MODE);

        if (!$authMode) {
            $authMode = SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD;
        }

        if (SelfRegistrationSettingsData::SMTP_AUTH_MODE_GOOGLE_OAUTH2 === $authMode) {
            return $this->buildGoogleOAuth2Transport();
        }

        return Transport::fromDsn($this->buildDsn($authMode));
    }

    private function buildGoogleOAuth2Transport()
    {
        $username = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME);
        $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);

        if (!$username || !$from) {
            throw new \RuntimeException('Google OAuth2 SMTP settings are incomplete.');
        }

        $transport = new EsmtpTransport('smtp.gmail.com', 465, true, null, null, null, [
            new XOAuth2Authenticator(),
        ]);

        $transport->setUsername((string) $username);
        $transport->setPassword($this->googleOAuth2AccessTokenProvider->getAccessToken());

        return $transport;
    }

    private function buildDsn($authMode)
    {
        $host = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_HOST);
        $port = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PORT) ?: 587;
        $username = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME);
        $password = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PASSWORD);
        $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);

        if (!$host || !$from) {
            throw new \RuntimeException('Self registration SMTP settings are incomplete.');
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
