<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints\Json;

#[ORM\Table(name: 'settings')]
#[ORM\Entity]
class Setting
{
    #[ORM\Id]
    #[ORM\Column(name: 'setting', type: 'string', length: 30, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'value', type: 'string', length: 2000, nullable: false)]
    #[Json]
    private string $value;

    public const MB_OPTIONS = 'mbOptions';
    public const TIME_OPTIONS = 'timeOptions';

    public const PASSWORD_LENGTH = 'passwordLength';
    public const USERNAME_LENGTH = 'usernameLength';

    public const AUTO_CREATE_GROUP = 'autocreategroup';
    public const AUTO_CREATE_PASSWORD = 'autocreatepassword';
    public const SUPPORT_CONTACT_LINK = 'supportContactLink';
    public const SUPPORT_CONTACT_NAME = 'supportContactName';
    public const WEBSITE_LINK = 'websiteLink';
    public const WEBSITE_NAME = 'websiteName';

    public const NETWORK_LAST_CHANGED = 'lastnetworkconf';
    public const NETWORK_LAN_INTERFACE = 'networkLanInterface';
    public const NETWORK_LAN_IP = 'networkLanIP';
    public const NETWORK_LAN_MASK = 'networkLanMask';
    public const NETWORK_WAN_INTERFACE = 'networkWanInterface';
    public const NETWORK_DNS_SERVERS = 'networkDNSServers';
    public const NETWORK_BOGUS_NX = 'networkBogusNX';

    public const FIRST_RUN_WIZARD_VERSION = 'firstRunWizard';

    public const BOOLEAN_SETTINGS = [];

    public const STRING_SETTINGS = [
        self::AUTO_CREATE_GROUP,
        self::AUTO_CREATE_PASSWORD,
        self::SUPPORT_CONTACT_LINK,
        self::SUPPORT_CONTACT_NAME,
        self::WEBSITE_LINK,
        self::WEBSITE_NAME,
        self::NETWORK_WAN_INTERFACE,
        self::NETWORK_LAN_INTERFACE,
        self::NETWORK_LAN_IP,
        self::NETWORK_LAN_MASK,
    ];

    public const NUMERIC_SETTINGS = [
        self::USERNAME_LENGTH,
        self::PASSWORD_LENGTH,
    ];

    public const ARRAY_SETTINGS = [
        self::NETWORK_BOGUS_NX,
        self::NETWORK_DNS_SERVERS,
        self::MB_OPTIONS,
        self::TIME_OPTIONS,
    ];

    public function __construct(string $name)
    {
        $this->setName($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getValue()
    {
        return json_decode($this->getRawValue());
    }

    public function setValue($value): void
    {
        $this->setRawValue(json_encode($value));
    }

    public function getRawValue(): string
    {
        return $this->value;
    }

    public function setRawValue(string $value): void
    {
        $this->value = $value;
    }
}
