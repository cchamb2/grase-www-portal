<?php

namespace App\Data;

use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Component\Validator\Constraints as Assert;

class PremiumPricingSettingsData
{
    public const PAYMENT_VENDOR_NONE = 'none';
    public const PAYMENT_VENDOR_STRIPE = 'stripe';
    public const PAYMENT_VENDOR_PAYPAL = 'paypal';
    public const PAYMENT_VENDOR_SQUARE = 'square';
    public const PAYMENT_VENDOR_AUTHORIZE_NET = 'authorize_net';
    public const PAYMENT_VENDOR_EXTERNAL = 'external';
    public const PAYMENT_VENDOR_TEST_SUCCESS = 'test_success';

    /**
     * @Assert\GreaterThanOrEqual(0)
     */
    public $pricePerHour;

    /**
     * @Assert\GreaterThanOrEqual(0)
     */
    public $pricePerMb;

    /**
     * @Assert\Range(min=0, max=100)
     */
    public $discountForBothPercent;

    /**
     * @Assert\GreaterThanOrEqual(0)
     */
    public $defaultFreeDailyTimeHours;

    /**
     * @Assert\GreaterThanOrEqual(0)
     */
    public $defaultFreeBandwidthMb;

    public $locationCurrency;
    public $paymentVendor;
    public $paymentPortalHostname;
    public $paymentTlsCertificatePath;
    public $paymentTlsPrivateKeyPath;
    public $paymentHttpsStatus;
    public $stripePublishableKey;
    public $stripeSecretKey;
    public $stripeWebhookSecret;
    public $paypalClientId;
    public $paypalClientSecret;
    public $squareApplicationId;
    public $squareAccessToken;
    public $squareLocationId;
    public $authorizeNetLoginId;
    public $authorizeNetTransactionKey;
    public $authorizeNetSignatureKey;
    public $authorizeNetPublicClientKey;
    public $authorizeNetSandbox;
    public $externalPaymentInstructions;

    private $settingsUtils;

    public function __construct(SettingsUtils $settingsUtils)
    {
        $this->settingsUtils = $settingsUtils;
        $this->load();
    }

    public function load()
    {
        $this->pricePerHour = $this->getValue(Setting::PREMIUM_PRICE_PER_HOUR, 0);
        $this->pricePerMb = $this->getValue(Setting::PREMIUM_PRICE_PER_MB, 0);
        $this->discountForBothPercent = $this->getValue(Setting::PREMIUM_DISCOUNT_BOTH, 0);
        $this->locationCurrency = $this->getValue(Setting::PREMIUM_LOCATION_CURRENCY, 'USD');
        $this->defaultFreeDailyTimeHours = $this->getValue(Setting::PREMIUM_FREE_DAILY_HOURS, 0);
        $this->defaultFreeBandwidthMb = $this->getValue(Setting::PREMIUM_FREE_BANDWIDTH_MB, 0);
        $this->paymentVendor = $this->getValue(Setting::PREMIUM_PAYMENT_VENDOR, self::PAYMENT_VENDOR_NONE);
        $this->paymentPortalHostname = $this->getValue(Setting::PREMIUM_PAYMENT_PORTAL_HOSTNAME, '');
        $this->paymentTlsCertificatePath = $this->getValue(Setting::PREMIUM_PAYMENT_TLS_CERTIFICATE_PATH, '');
        $this->paymentTlsPrivateKeyPath = $this->getValue(Setting::PREMIUM_PAYMENT_TLS_PRIVATE_KEY_PATH, '');
        $this->paymentHttpsStatus = $this->calculatePaymentHttpsStatus();
        $this->stripePublishableKey = $this->getValue(Setting::PREMIUM_STRIPE_PUBLIC_KEY, '');
        $this->stripeSecretKey = $this->getValue(Setting::PREMIUM_STRIPE_SECRET_KEY, '');
        $this->stripeWebhookSecret = $this->getValue(Setting::PREMIUM_STRIPE_WEBHOOK_SECRET, '');
        $this->paypalClientId = $this->getValue(Setting::PREMIUM_PAYPAL_CLIENT_ID, '');
        $this->paypalClientSecret = $this->getValue(Setting::PREMIUM_PAYPAL_SECRET, '');
        $this->squareApplicationId = $this->getValue(Setting::PREMIUM_SQUARE_APP_ID, '');
        $this->squareAccessToken = $this->getValue(Setting::PREMIUM_SQUARE_ACCESS_TOKEN, '');
        $this->squareLocationId = $this->getValue(Setting::PREMIUM_SQUARE_LOCATION_ID, '');
        $this->authorizeNetLoginId = $this->getValue(Setting::PREMIUM_AUTHORIZE_LOGIN_ID, '');
        $this->authorizeNetTransactionKey = $this->getValue(Setting::PREMIUM_AUTHORIZE_TRANSACTION_KEY, '');
        $this->authorizeNetSignatureKey = $this->getValue(Setting::PREMIUM_AUTHORIZE_SIGNATURE_KEY, '');
        $this->authorizeNetPublicClientKey = $this->getValue(Setting::PREMIUM_AUTHORIZE_PUBLIC_CLIENT_KEY, '');
        $this->authorizeNetSandbox = (bool) $this->getValue(Setting::PREMIUM_AUTHORIZE_SANDBOX, false);
        $this->externalPaymentInstructions = $this->getValue(Setting::PREMIUM_MANUAL_PAY_INSTRUCTIONS, '');
    }

    public function save()
    {
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PRICE_PER_HOUR, (float) $this->pricePerHour);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PRICE_PER_MB, (float) $this->pricePerMb);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_DISCOUNT_BOTH, (float) $this->discountForBothPercent);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_LOCATION_CURRENCY, strtoupper((string) $this->locationCurrency));
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_FREE_DAILY_HOURS, (float) $this->defaultFreeDailyTimeHours);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_FREE_BANDWIDTH_MB, (int) $this->defaultFreeBandwidthMb);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PAYMENT_VENDOR, $this->paymentVendor ?: self::PAYMENT_VENDOR_NONE);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PAYMENT_PORTAL_HOSTNAME, trim((string) $this->paymentPortalHostname));
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PAYMENT_TLS_CERTIFICATE_PATH, trim((string) $this->paymentTlsCertificatePath));
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PAYMENT_TLS_PRIVATE_KEY_PATH, trim((string) $this->paymentTlsPrivateKeyPath));
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_STRIPE_PUBLIC_KEY, $this->stripePublishableKey);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_STRIPE_SECRET_KEY, $this->stripeSecretKey);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_STRIPE_WEBHOOK_SECRET, $this->stripeWebhookSecret);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PAYPAL_CLIENT_ID, $this->paypalClientId);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_PAYPAL_SECRET, $this->paypalClientSecret);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_SQUARE_APP_ID, $this->squareApplicationId);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_SQUARE_ACCESS_TOKEN, $this->squareAccessToken);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_SQUARE_LOCATION_ID, $this->squareLocationId);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_AUTHORIZE_LOGIN_ID, $this->authorizeNetLoginId);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_AUTHORIZE_TRANSACTION_KEY, $this->authorizeNetTransactionKey);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_AUTHORIZE_SIGNATURE_KEY, $this->authorizeNetSignatureKey);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_AUTHORIZE_PUBLIC_CLIENT_KEY, $this->authorizeNetPublicClientKey);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_AUTHORIZE_SANDBOX, (bool) $this->authorizeNetSandbox);
        $this->settingsUtils->updateSettingByName(Setting::PREMIUM_MANUAL_PAY_INSTRUCTIONS, $this->externalPaymentInstructions);
    }

    private function getValue($settingName, $default)
    {
        try {
            $value = $this->settingsUtils->getSettingValue($settingName);
        } catch (\Throwable $exception) {
            return $default;
        }

        return null === $value ? $default : $value;
    }
    private function calculatePaymentHttpsStatus(): string
    {
        $hostname = trim((string) $this->paymentPortalHostname);
        $certificatePath = trim((string) $this->paymentTlsCertificatePath);
        $privateKeyPath = trim((string) $this->paymentTlsPrivateKeyPath);

        if ('' === $hostname || '' === $certificatePath || '' === $privateKeyPath) {
            return 'Not configured';
        }

        if (!is_readable($certificatePath)) {
            return 'Certificate file is not readable';
        }

        if (!is_readable($privateKeyPath)) {
            return 'Private key file is not readable';
        }

        return 'Configured';
    }

}
