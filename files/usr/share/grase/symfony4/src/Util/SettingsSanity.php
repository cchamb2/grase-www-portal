<?php

namespace App\Util;

use App\Data\SelfRegistrationSettingsData;
use App\Entity\Setting;
use App\Repository\SettingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Logger;
use Psr\Log\LoggerInterface;

/**
 * Class SettingsSanity
 *
 * Perform some sanity checks on the settings
 */
class SettingsSanity
{
    /** @var SettingRepository */
    private $settingsRepository;

    /** @var EntityManagerInterface */
    private $em;

    /** @var LoggerInterface */
    private $auditLogger;

    /** @var SettingsUtils */
    private $settingsUtils;

    private $booleanDefaults = [
        Setting::SELF_REGISTRATION_ENABLED => false,
    ];

    private $numericDefaults = [
        Setting::PASSWORD_LENGTH => 6,
        Setting::USERNAME_LENGTH => 5,
        Setting::SELF_REGISTRATION_SMTP_PORT => 587,
    ];

    private $stringDefaults = [
        Setting::SELF_REGISTRATION_GROUP => '',
        Setting::SELF_REGISTRATION_SMTP_HOST => '',
        Setting::SELF_REGISTRATION_SMTP_USERNAME => '',
        Setting::SELF_REGISTRATION_SMTP_PASSWORD => '',
        Setting::SELF_REGISTRATION_SMTP_FROM => '',
        Setting::SELF_REGISTRATION_SMTP_AUTH_MODE => SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD,
        Setting::SELF_REGISTRATION_GOOGLE_CLIENT_ID => '',
        Setting::SELF_REGISTRATION_GOOGLE_CLIENT_SECRET => '',
        Setting::SELF_REGISTRATION_GOOGLE_REFRESH_TOKEN => '',
        Setting::SELF_REGISTRATION_EMAIL_SUBJECT => 'Your GRASE Hotspot verification code',
        Setting::SELF_REGISTRATION_EMAIL_BODY => "Your verification code is: {{ code }}",
        Setting::PREMIUM_SQUARE_LOCATION_ID => '',
        Setting::PREMIUM_AUTHORIZE_PUBLIC_CLIENT_KEY => '',
        'locationName' => 'Default',
        Setting::SUPPORT_CONTACT_NAME => 'Tim White',
        Setting::SUPPORT_CONTACT_LINK => 'https://grasehotspot.com/',
        Setting::WEBSITE_LINK => 'https://grasehotspot.org/',
        Setting::WEBSITE_NAME => 'GRASE Hotspot Project',
        'locale' => 'en_AU',
    ];

    private $oldStringDefaults = [
        Setting::SUPPORT_CONTACT_LINK => ['http://grasehotspot.com/', 'http://grasehotspot.org/', 'http://grasehotspot.org', 'http://grasehotspot.com'],
        'websiteLink' => ['http://grasehotspot.org/', 'http://grasehotspot.org'],
    ];

    private $arrayDefaults = [
        'mbOptions' => [
            10,
            50,
            100,
            250,
            500,
            1024,
            2048,
            4096,
            10240,
            102400,
        ],
        'timeOptions' => [
            5,
            10,
            20,
            30,
            45,
            60,
            90,
            120,
            180,
            240,
            600,
            6000,
        ],
        'kBitOptions' => [
            64,
            128,
            256,
            512,
            1024,
            1536,
            2048,
            4096,
            8192,
        ],
    ];

    public function __construct(SettingRepository $settingsRepository, EntityManagerInterface $em, LoggerInterface $auditLogger, SettingsUtils $settingsUtils)
    {
        $this->settingsRepository = $settingsRepository;
        $this->em = $em;
        $this->auditLogger = $auditLogger;
        $this->settingsUtils = $settingsUtils;
    }

    public function sanityCheckSettings()
    {
        $allSettings = $this->settingsRepository->findAll();
        $removedSettingsCount = $this->removeOldSettings($allSettings);

        $this->settingsUtils->convertSettingsJson();

        $this->defaultInvalidSettings();
        $this->upgradeDefaultSettings();

        return [
            'changedSettings' => $this->settingsUtils->flushChangedSettings(),
            'removedSettings' => $removedSettingsCount,
        ];
    }

    private function removeOldSettings($allSettings)
    {
        $removedSettingsCount = 0;

        $oldSettings = [
            'priceMB',
            'priceMinute',
            'currency',
            'sellableData',
            'userableData',
            'groups',
            'DBVersion',
            'DBSchemaVersion',
            'disablejavascript',
        ];

        $existingSettings = array_map(
            function (Setting $setting) {
                return $setting->getName();
            },
            $allSettings
        );

        foreach ($oldSettings as $setting) {
            if (in_array($setting, $existingSettings)) {
                $oldSetting = $this->settingsRepository->find($setting);
                $this->em->remove($oldSetting);
                $removedSettingsCount++;
                $this->auditLogger->info('settings.sanity.removed_setting', ['setting' => $setting]);
            }
        }

        if ($removedSettingsCount) {
            $this->em->flush();
        }

        return $removedSettingsCount;
    }

    private function getSetting($name, $defaultValue)
    {
        $setting = $this->settingsRepository->find($name);

        if (!$setting) {
            $setting = new Setting($name);
            $this->settingsUtils->updateSetting($setting, $defaultValue);
            $this->auditLogger->info('settings.sanity.created_missing_setting', ['setting' => $name]);
        }

        return $setting;
    }

    private function upgradeDefaultSettings()
    {
        foreach ($this->oldStringDefaults as $settingName => $oldDefaults) {
            $setting = $this->getSetting($settingName, $this->stringDefaults[$settingName]);

            if (in_array($setting->getValue(), $oldDefaults)) {
                $this->settingsUtils->updateSetting($setting, $this->stringDefaults[$settingName]);
            }
        }
    }

    private function defaultInvalidSettings()
    {
        foreach ($this->booleanDefaults as $settingName => $default) {
            $this->getSetting($settingName, $default);
        }

        foreach ($this->numericDefaults as $settingName => $default) {
            $setting = $this->getSetting($settingName, $default);

            if (!is_numeric($setting->getValue()) || $setting->getValue() < 1) {
                $this->settingsUtils->updateSetting($setting, $default);
            }
        }

        foreach ($this->stringDefaults as $settingName => $default) {
            $setting = $this->getSetting($settingName, $default);

            if (Setting::SELF_REGISTRATION_SMTP_AUTH_MODE === $settingName) {
                if (!in_array($setting->getValue(), $this->getValidSmtpAuthModes(), true)) {
                    $this->settingsUtils->updateSetting($setting, $default);
                }

                continue;
            }

            if (empty($setting->getValue()) && '' !== $default) {
                $this->settingsUtils->updateSetting($setting, $default);
            }
        }

        foreach ($this->arrayDefaults as $settingName => $default) {
            $setting = $this->getSetting($settingName, $default);

            if (empty($setting->getValue())) {
                $this->settingsUtils->updateSetting($setting, $default);
            }
        }
    }

    private function getValidSmtpAuthModes()
    {
        return [
            SelfRegistrationSettingsData::SMTP_AUTH_MODE_NONE,
            SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD,
            SelfRegistrationSettingsData::SMTP_AUTH_MODE_GOOGLE_OAUTH2,
        ];
    }
}
