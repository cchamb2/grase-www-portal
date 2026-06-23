<?php

namespace App\Service\Payment;

use App\Data\PremiumPricingSettingsData;
use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class PaymentGatewayFactory
{
    private $settingsUtils;
    private $httpClient;

    public function __construct(SettingsUtils $settingsUtils, HttpClientInterface $httpClient)
    {
        $this->settingsUtils = $settingsUtils;
        $this->httpClient = $httpClient;
    }

    public function create(): PaymentGatewayInterface
    {
        $vendor = $this->getVendor();

        switch ($vendor) {
            case PremiumPricingSettingsData::PAYMENT_VENDOR_TEST_SUCCESS:
                return new TestSuccessPaymentGateway($this->settingsUtils, $this->httpClient);
            case PremiumPricingSettingsData::PAYMENT_VENDOR_STRIPE:
                return new StripePaymentGateway($this->settingsUtils, $this->httpClient);
            case PremiumPricingSettingsData::PAYMENT_VENDOR_PAYPAL:
                return new PayPalPaymentGateway($this->settingsUtils, $this->httpClient);
            case PremiumPricingSettingsData::PAYMENT_VENDOR_SQUARE:
                return new SquarePaymentGateway($this->settingsUtils, $this->httpClient);
            case PremiumPricingSettingsData::PAYMENT_VENDOR_AUTHORIZE_NET:
                return new AuthorizeNetPaymentGateway($this->settingsUtils, $this->httpClient);
            case PremiumPricingSettingsData::PAYMENT_VENDOR_EXTERNAL:
                return new ExternalPaymentGateway($this->settingsUtils, $this->httpClient);
            case PremiumPricingSettingsData::PAYMENT_VENDOR_NONE:
            default:
                return new NoPaymentGateway($this->settingsUtils, $this->httpClient);
        }
    }

    private function getVendor(): string
    {
        try {
            $vendor = $this->settingsUtils->getSettingValue(Setting::PREMIUM_PAYMENT_VENDOR);

            file_put_contents(
                '/tmp/payment-vendor-debug.log',
                date('c').' vendor=['.var_export($vendor, true).']'.PHP_EOL,
                FILE_APPEND
            );
        } catch (\Throwable $exception) {
            file_put_contents(
                '/tmp/payment-vendor-debug.log',
                date('c').' exception=['.$exception->getMessage().']'.PHP_EOL,
                FILE_APPEND
            );

            return PremiumPricingSettingsData::PAYMENT_VENDOR_NONE;
        }

        return $vendor ?: PremiumPricingSettingsData::PAYMENT_VENDOR_NONE;
    }
}
