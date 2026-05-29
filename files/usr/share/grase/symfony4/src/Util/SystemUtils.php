<?php

namespace App\Util;

use App\Util\SystemInformation\NetworkInterface;

/**
 * Utilities that directly talk to the system in some way (network information etc)
 *
 * Put it here so we can Mock it easily if required
 */
class SystemUtils
{
    /**
     * Array of network interfaces present on the system
     *
     * @var NetworkInterface[]
     */
    private $networkInterfaces;

    /**
     * Return all discovered network interfaces that are relevant to hotspot configuration.
     *
     * @return NetworkInterface[]
     */
    public function getDiscoveredNetworkInterfaces()
    {
        $this->populateNetworkInterfaces();

        return $this->networkInterfaces;
    }

    /**
     * Find all the NICs that are suitable as Hotspot LANs. That is any discovered interface without a gateway.
     *
     * @return NetworkInterface[]
     */
    public function getPotentialLanNetworkInterfaces()
    {
        $this->populateNetworkInterfaces();

        // Find interfaces that are suitable for using as a LAN NIC (no gateway)
        // TODO ensure we filter out the current WAN, and if the current LAN and WAN are the same, throw an error or null one out?
        $potentialLanInterfaces = [];
        foreach ($this->networkInterfaces as $networkInterface) {
            if (!$networkInterface->gateway) {
                $potentialLanInterfaces[$networkInterface->iface] = $networkInterface;
            }
        }

        return $potentialLanInterfaces;
    }

    /**
     * Find all the NICs that are suitable as Hotspot WANs. That is any interface with proven Internet access.
     *
     * @return NetworkInterface[]
     */
    public function getPotentialWanNetworkInterfaces()
    {
        $this->populateNetworkInterfaces();

        // Find interfaces that can prove Internet reachability.
        $potentialWanInterfaces = [];
        foreach ($this->networkInterfaces as $networkInterface) {
            if ($this->interfaceHasInternetAccess($networkInterface->iface)) {
                $potentialWanInterfaces[$networkInterface->iface] = $networkInterface;
            }
        }

        return $potentialWanInterfaces;
    }

    /**
     * Test whether an interface can reach the Internet.
     *
     * @param string|null $iface
     *
     * @return bool
     */
    private function interfaceHasInternetAccess($iface)
    {
        if (!$iface || !preg_match('/^[A-Za-z0-9_.:-]+$/', $iface)) {
            return false;
        }

        foreach (['8.8.8.8', '8.8.4.4', '1.1.1.1'] as $target) {
            exec(sprintf('ping -I %s -c 1 -W 2 %s >/dev/null 2>&1', escapeshellarg($iface), escapeshellarg($target)), $output, $exitCode);
            if ($exitCode === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Populate $this->networkInterfaces so we don't have to run getNetworkInterfaces multiple times
     */
    private function populateNetworkInterfaces()
    {
        if (empty($this->networkInterfaces)) {
            $this->networkInterfaces = $this->getNetworkInterfaces();
        }
    }

    /**
     * Find all network interfaces on the system, filter out ones we never want, ensure we get a
     * NetworkInterface object for each
     *
     * @return NetworkInterface[]
     */
    private function getNetworkInterfaces()
    {
        // /sys/class/net/enp2s0/
        $networkInterfaces = [];
        // The network names we care about the most are en*, wl*, br*. We don't care about veth. We should filter out tun* unless looking for our own LAN
        foreach (glob('/sys/class/net/*') as $sysNetworkInterfaceName) {
            if (strstr($sysNetworkInterfaceName, '/veth')) {
                continue;
            }
            if (strstr($sysNetworkInterfaceName, '/tun')) {
                continue;
            }
            if (strstr($sysNetworkInterfaceName, '/lo')) {
                continue;
            }
            if (strstr($sysNetworkInterfaceName, '/virbr')) {
                continue;
            }
            if (strstr($sysNetworkInterfaceName, '/ztc')) {
                continue;
            }
            if (strstr($sysNetworkInterfaceName, '/docker')) {
                continue;
            }
            $networkInterface = $this->getInterfaceDetails($sysNetworkInterfaceName);
            $networkInterfaces[] = $networkInterface;
        }

        return $networkInterfaces;
    }

    /**
     * Lookup as much inforamtion about a network interface as possible and populate a NetworkInterface object
     *
     * @param $sysNetworkInterfacename
     *
     * @return NetworkInterface
     */
    private function getInterfaceDetails($sysNetworkInterfacename)
    {
        $interface = new NetworkInterface();
        $parts = preg_split('/\//', $sysNetworkInterfacename);
        $interface->iface = end($parts);
        $interface->mac = trim(file_get_contents($sysNetworkInterfacename . '/address'));
        [$interface->ipaddress, $interface->netmask] = SystemInformation::discoverIPAddressAndNetmask($interface->iface);
        $interface->gateway = SystemInformation::getInterfaceGateway($interface->iface);

        return $interface;
    }
}
