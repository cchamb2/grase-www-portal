<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints\Json;
use Symfony\Component\Validator\Mapping\ClassMetadata;

/**
 * @ORM\Table(name="settings")
 * @ORM\Entity
 */
class Setting
{
    /**
     * @var string
     *
     * @ORM\Id
     * @ORM\Column(name="setting", type="string", length=30, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="value", type="string", length=2000, nullable=false)
     */
    private $value;

    public const MB_OPTIONS = 'mbOptions';
    public const TIME_OPTIONS = 'timeOptions';
    public const PREMIUM_PRICE_PER_HOUR = 'premPriceHour';
    public const PREMIUM_PRICE_PER_MB = 'premPriceMb';
    public const PREMIUM_LOCATION_CURRENCY = 'premLocationCurr';
    public const PREMIUM_DISCOUNT_BOTH = 'premDiscountBoth';
    public const PREMIUM_FREE_DAILY_HOURS = 'premFreeHours';
    public const PREMIUM_FREE_BANDWIDTH_MB = 'premFreeMb';
    public const PREMIUM_PAYMENT_VENDOR = 'premPayVendor';
    public const PREMIUM_STRIPE_PUBLIC_KEY = 'premStripePubKey';
    public const PREMIUM_STRIPE_SECRET_KEY = 'premStripeSecret';
    public const PREMIUM_STRIPE_WEBHOOK_SECRET = 'premStripeWebhook';
    public const PREMIUM_PAYPAL_CLIENT_ID = 'premPaypalClient';
    public const PREMIUM_PAYPAL_SECRET = 'premPaypalSecret';
    public const PREMIUM_SQUARE_APP_ID = 'premSquareAppId';
    public const PREMIUM_SQUARE_ACCESS_TOKEN = 'premSquareToken';
    public const PREMIUM_SQUARE_LOCATION_ID = 'premSquareLocationId';
    public const PREMIUM_AUTHORIZE_LOGIN_ID = 'premAuthNetLogin';
    public const PREMIUM_AUTHORIZE_TRANSACTION_KEY = 'premAuthNetTrans';
    public const PREMIUM_AUTHORIZE_SIGNATURE_KEY = 'premAuthNetSig';
    public const PREMIUM_AUTHORIZE_PUBLIC_CLIENT_KEY = 'premAuthNetPublicKey';
    public const PREMIUM_AUTHORIZE_SANDBOX = 'premAuthNetSandbox';
    public const PREMIUM_MANUAL_PAY_INSTRUCTIONS = 'premManualPay';

    public const PASSWORD_LENGTH = 'passwordLength';
    public const USERNAME_LENGTH = 'usernameLength';

    public const AUTO_CREATE_GROUP = 'autocreategroup';
    public const AUTO_CREATE_PASSWORD = 'autocreatepassword';

    public const SELF_REGISTRATION_ENABLED = 'selfRegistrationEnabled';
    public const SELF_REGISTRATION_GROUP = 'selfRegistrationGroup';
    public const SELF_REGISTRATION_SMTP_HOST = 'selfRegistrationSmtpHost';
    public const SELF_REGISTRATION_SMTP_PORT = 'selfRegistrationSmtpPort';
    public const SELF_REGISTRATION_SMTP_USERNAME = 'selfRegistrationSmtpUsername';
    public const SELF_REGISTRATION_SMTP_PASSWORD = 'selfRegistrationSmtpPassword';
    public const SELF_REGISTRATION_SMTP_FROM = 'selfRegistrationSmtpFrom';
    public const SELF_REGISTRATION_SMTP_AUTH_MODE = 'selfRegistrationSmtpAuthMode';
    public const SELF_REGISTRATION_GOOGLE_CLIENT_ID = 'selfRegGoogleClientId';
    public const SELF_REGISTRATION_GOOGLE_CLIENT_SECRET = 'selfRegGoogleClientSecret';
    public const SELF_REGISTRATION_GOOGLE_REFRESH_TOKEN = 'selfRegGoogleRefreshToken';
    public const SELF_REGISTRATION_EMAIL_SUBJECT = 'selfRegistrationEmailSubject';
    public const SELF_REGISTRATION_EMAIL_BODY = 'selfRegistrationEmailBody';
    public const SUPPORT_CONTACT_LINK = 'supportContactLink';
    public const SUPPORT_CONTACT_NAME = 'supportContactName';
    public const WEBSITE_LINK = 'websiteLink';
    public const WEBSITE_NAME = 'websiteName';

    public const NETWORK_LAST_CHANGED = 'lastnetworkconf';
    public const NETWORK_LAN_INTERFACE = 'networkLanInterface';
    public const NETWORK_LAN_IP = 'networkLanIP';
    public const NETWORK_LAN_MASK = 'networkLanMask';
    public const NETWORK_WAN_INTERFACE = 'networkWanInterface';
    public const NETWORK_WAN_IP = 'networkWanIP';
    public const NETWORK_WAN_MASK = 'networkWanMask';
    public const NETWORK_WAN_GATEWAY = 'networkWanGateway';
    public const NETWORK_DNS_SERVERS = 'networkDNSServers';
    public const NETWORK_BOGUS_NX = 'networkBogusNX';

    public const FIRST_RUN_WIZARD_VERSION = 'firstRunWizard';

    public const BOOLEAN_SETTINGS = [
        self::SELF_REGISTRATION_ENABLED,
    ];

    public const STRING_SETTINGS = [
        self::AUTO_CREATE_GROUP,
        self::AUTO_CREATE_PASSWORD,
        self::SELF_REGISTRATION_GROUP,
        self::SELF_REGISTRATION_SMTP_HOST,
        self::SELF_REGISTRATION_SMTP_USERNAME,
        self::SELF_REGISTRATION_SMTP_PASSWORD,
        self::SELF_REGISTRATION_SMTP_FROM,
        self::SELF_REGISTRATION_SMTP_AUTH_MODE,
        self::SELF_REGISTRATION_GOOGLE_CLIENT_ID,
        self::SELF_REGISTRATION_GOOGLE_CLIENT_SECRET,
        self::SELF_REGISTRATION_GOOGLE_REFRESH_TOKEN,
        self::SELF_REGISTRATION_EMAIL_SUBJECT,
        self::SELF_REGISTRATION_EMAIL_BODY,
        self::SUPPORT_CONTACT_LINK,
        self::SUPPORT_CONTACT_NAME,
        self::WEBSITE_LINK,
        self::WEBSITE_NAME,
        self::NETWORK_WAN_INTERFACE,
        self::NETWORK_WAN_IP,
        self::NETWORK_WAN_MASK,
        self::NETWORK_WAN_GATEWAY,
        self::NETWORK_LAN_INTERFACE,
        self::NETWORK_LAN_IP,
        self::NETWORK_LAN_MASK,
    ];

    public const NUMERIC_SETTINGS = [
        self::USERNAME_LENGTH,
        self::PASSWORD_LENGTH,
        self::SELF_REGISTRATION_SMTP_PORT,
    ];

    public const ARRAY_SETTINGS = [
        self::NETWORK_BOGUS_NX,
        self::NETWORK_DNS_SERVERS,
        self::MB_OPTIONS,
        self::TIME_OPTIONS,
    ];

    public function __construct($name)
    {
        $this->setName($name);
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getValue()
    {
        return json_decode($this->getRawValue());
    }

    public function setValue($value)
    {
        $this->setRawValue(json_encode($value));
    }

    public function getRawValue()
    {
        return $this->value;
    }

    public function setRawValue($value)
    {
        $this->value = $value;
    }

    public static function loadValidatorMetadata(ClassMetadata $metadata)
    {
        $metadata->addPropertyConstraint('value', new Json());
    }
}
