<?php

namespace App\Data;

use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class SelfRegistrationSettingsData
{
    public const SMTP_AUTH_MODE_NONE = 'none';
    public const SMTP_AUTH_MODE_PASSWORD = 'smtp_password';
    public const SMTP_AUTH_MODE_GOOGLE_OAUTH2 = 'google_oauth2';

    public $enabled;
    public $smtpHost;

    /**
     * @Assert\Positive()
     */
    public $smtpPort;

    public $smtpUsername;
    public $smtpPassword;
    public $smtpAuthMode;
    public $googleClientId;
    public $googleClientSecret;
    public $googleRefreshToken;

    /**
     * @Assert\Email()
     */
    public $smtpFrom;

    public $emailSubject;
    public $emailBody;

    private $settingsUtils;

    public function __construct(SettingsUtils $settingsUtils)
    {
        $this->settingsUtils = $settingsUtils;
        $this->load();
    }

    public function load()
    {
        $this->enabled = (bool) $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_ENABLED);
        $this->smtpHost = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_HOST);
        $this->smtpPort = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PORT);
        $this->smtpUsername = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME);
        $this->smtpPassword = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PASSWORD);
        $this->smtpAuthMode = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_AUTH_MODE) ?: self::SMTP_AUTH_MODE_PASSWORD;
        $this->googleClientId = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_GOOGLE_CLIENT_ID);
        $this->googleClientSecret = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_GOOGLE_CLIENT_SECRET);
        $this->googleRefreshToken = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_GOOGLE_REFRESH_TOKEN);
        $this->smtpFrom = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);
        $this->emailSubject = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_EMAIL_SUBJECT);
        $this->emailBody = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_EMAIL_BODY);
    }

    /**
     * @Assert\Callback
     */
    public function validateEnabledConfiguration(ExecutionContextInterface $context)
    {
        if (!$this->enabled) {
            return;
        }

        if (!in_array($this->smtpAuthMode, $this->getValidSmtpAuthModes(), true)) {
            $context->buildViolation('SMTP authentication mode is invalid.')
                ->atPath('smtpAuthMode')
                ->addViolation();
        }

        $requiredFields = [
            'smtpHost' => 'SMTP host is required when self registration is enabled.',
            'smtpPort' => 'SMTP port is required when self registration is enabled.',
            'smtpFrom' => 'From email address is required when self registration is enabled.',
            'emailSubject' => 'Verification email subject is required when self registration is enabled.',
            'emailBody' => 'Verification email body is required when self registration is enabled.',
        ];

        if (self::SMTP_AUTH_MODE_PASSWORD === $this->smtpAuthMode) {
            $requiredFields['smtpUsername'] = 'SMTP username is required when SMTP password authentication is selected.';
            $requiredFields['smtpPassword'] = 'SMTP password is required when SMTP password authentication is selected.';
        }

        if (self::SMTP_AUTH_MODE_GOOGLE_OAUTH2 === $this->smtpAuthMode) {
            $requiredFields['smtpUsername'] = 'Gmail address is required when Google OAuth2 authentication is selected.';
            $requiredFields['googleClientId'] = 'Google OAuth2 client ID is required when Google OAuth2 authentication is selected.';
            $requiredFields['googleClientSecret'] = 'Google OAuth2 client secret is required when Google OAuth2 authentication is selected.';
            $requiredFields['googleRefreshToken'] = 'Google OAuth2 refresh token is required when Google OAuth2 authentication is selected.';
        }

        foreach ($requiredFields as $field => $message) {
            if ($this->isEmptyValue($this->$field)) {
                $context->buildViolation($message)
                    ->atPath($field)
                    ->addViolation();
            }
        }
    }

    public function save()
    {
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_ENABLED, (bool) $this->enabled);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_SMTP_HOST, $this->smtpHost);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_SMTP_PORT, (int) $this->smtpPort);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_SMTP_USERNAME, $this->smtpUsername);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_SMTP_PASSWORD, $this->smtpPassword);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_SMTP_AUTH_MODE, $this->smtpAuthMode ?: self::SMTP_AUTH_MODE_PASSWORD);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_GOOGLE_CLIENT_ID, $this->googleClientId);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_GOOGLE_CLIENT_SECRET, $this->googleClientSecret);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_GOOGLE_REFRESH_TOKEN, $this->googleRefreshToken);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_SMTP_FROM, $this->smtpFrom);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_EMAIL_SUBJECT, $this->emailSubject);
        $this->settingsUtils->updateSettingByName(Setting::SELF_REGISTRATION_EMAIL_BODY, $this->emailBody);
    }

    public static function getValidSmtpAuthModes()
    {
        return [
            self::SMTP_AUTH_MODE_NONE,
            self::SMTP_AUTH_MODE_PASSWORD,
            self::SMTP_AUTH_MODE_GOOGLE_OAUTH2,
        ];
    }

    private function isEmptyValue($value)
    {
        return null === $value || '' === trim((string) $value);
    }
}
