<?php

namespace App\Data;

use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A Data Object for Network Settings Forms
 */
class NetworkSettingsData
{
    /**
     * @Assert\NotBlank()
     * @Assert\Ip(version="4")
     *
     * @var string
     */
    public $wanIpAddress;

    /**
     * @Assert\NotBlank()
     *
     * @\App\Validator\Constraints\SubnetMask()
     *
     * @var string
     */
    public $wanNetworkMask;

    /**
     * @Assert\NotBlank()
     * @Assert\Ip(version="4")
     *
     * @var string
     */
    public $wanGateway;

    /**
     * @Assert\NotBlank()
     * @Assert\Ip(version="4")
     *
     * @var string
     */
    public $lanIpAddress;

    /**
     * @Assert\NotBlank()
     *
     * @\App\Validator\Constraints\SubnetMask()
     *
     * @var string
     */
    public $lanNetworkMask;

    /**
     * // TODO add warnings when blank
     *
     * @var string
     */
    public $lanNetworkInterface;

    /**
     * // TODO add warnings when blank
     *
     * @var string
     */
    public $wanNetworkInterface;

    /**
     * @Assert\NotBlank()
     * @Assert\Ip(version="4")
     *
     * @var string
     */
    public $dnsServer1;

    /**
     * @Assert\Ip(version="4")
     *
     * @var string|null
     */
    public $dnsServer2;

    /**
     * @var array
     *
     * @Assert\All({
     *      @Assert\Ip(version="4")
     * })
     */
    public $bogusNxDomains;

    /**
     * @var SettingsUtils
     */
    private $settingsUtils;

    public function __construct(SettingsUtils $settingsUtils)
    {
        $this->settingsUtils = $settingsUtils;
        $this->load();
    }

    public function load()
    {
        $dnsServers = $this->settingsUtils->getSettingValue(Setting::NETWORK_DNS_SERVERS);

        if (!is_array($dnsServers)) {
            $dnsServers = [];
        }

        $this->wanIpAddress = $this->settingsUtils->getSettingValue(Setting::NETWORK_WAN_IP);
        $this->wanNetworkMask = $this->settingsUtils->getSettingValue(Setting::NETWORK_WAN_MASK);
        $this->wanGateway = $this->settingsUtils->getSettingValue(Setting::NETWORK_WAN_GATEWAY);
        $this->lanIpAddress = $this->settingsUtils->getSettingValue(Setting::NETWORK_LAN_IP);
        $this->lanNetworkMask = $this->settingsUtils->getSettingValue(Setting::NETWORK_LAN_MASK);
        $this->lanNetworkInterface = $this->settingsUtils->getSettingValue(Setting::NETWORK_LAN_INTERFACE);
        $this->wanNetworkInterface = $this->settingsUtils->getSettingValue(Setting::NETWORK_WAN_INTERFACE);
        $this->dnsServer1 = $dnsServers[0] ?? '';
        $this->dnsServer2 = $dnsServers[1] ?? '';
        $this->bogusNxDomains = $this->settingsUtils->getSettingValue(Setting::NETWORK_BOGUS_NX);

        if (!is_array($this->bogusNxDomains)) {
            $this->bogusNxDomains = [];
        }
    }

    public function save()
    {
        $dnsServers = array_values(array_filter(
            [
                trim((string) $this->dnsServer1),
                trim((string) $this->dnsServer2),
            ],
            static function ($value) {
                return '' !== $value;
            }
        ));

        $this->settingsUtils->updateSettingByName(Setting::NETWORK_WAN_IP, $this->wanIpAddress);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_WAN_MASK, $this->wanNetworkMask);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_WAN_GATEWAY, $this->wanGateway);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_LAN_IP, $this->lanIpAddress);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_LAN_MASK, $this->lanNetworkMask);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_LAN_INTERFACE, $this->lanNetworkInterface);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_WAN_INTERFACE, $this->wanNetworkInterface);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_DNS_SERVERS, $dnsServers);
        $this->settingsUtils->updateSettingByName(Setting::NETWORK_BOGUS_NX, $this->bogusNxDomains);
    }
}
