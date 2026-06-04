<?php

namespace App\Util;

/* Copyright 2008 Timothy White */

/*  This file is part of GRASE Hotspot.

    http://grasehotspot.org/

    GRASE Hotspot is free software: you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    GRASE Hotspot is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with GRASE Hotspot.  If not, see <http://www.gnu.org/licenses/>.
*/

/* TODO: Check some of the code in here for origin */

use App\Util\SystemInformation\CpuDevice;
use App\Util\SystemInformation\HTTPD;
use App\Util\SystemInformation\NetworkInterface;

/**
 * SystemInformation attempts to get information about the running system
 */
class SystemInformation
{
    public $lan;
    public $wan;
    public $cpu;
    public $hostname;
    public $uptime;
    public $httpd;

    /**
     * SystemInformation constructor.
     */
    public function __construct()
    {
        $this->lan = new NetworkInterface();
        $this->wan = new NetworkInterface();
        $this->cpu = new CpuDevice(); // Only takes information for 1 core/processor
        $this->httpd = new HTTPD();

        // Load Settings in correct order
        $this->discoverLANInterface();
        $this->discoverWANInterface();
        $this->discoverHostname();
        $this->discoverUptime();
        $this->discoverCPU();
        $this->httpd();
    }

    /**
     * Find the IP address and netmask of a given network interface
     *
     * @param $iface
     *
     * @return array|string
     */
    public static function discoverIPAddressAndNetmask($iface)
    {
        if (!$iface) {
            return [null, null];
        }
        exec("ip -br address show $iface 2>/dev/null", $ipAndNetmask, $exitCode);
        if (0 !== $exitCode || sizeof($ipAndNetmask) === 0) {
            return [null, null];
        }
        $ipAddressParts = preg_split('/\s+/', $ipAndNetmask[0]);
        $ipAndNetmask = $ipAddressParts[2] ?? null;

        if (!$ipAndNetmask || !str_contains($ipAndNetmask, '/')) {
            return [null, null];
        }
        list($ip, $cidr) = explode('/', $ipAndNetmask);
        $netmask = GraseUtil::CIDRtoMask($cidr);

        return [$ip, $netmask];
    }

    /**
     * Work out a network interfaces gateway address
     *
     * @param $iface
     *
     * @return mixed|string|null
     */
    public static function getInterfaceGateway($iface)
    {
        exec("ip route show to default dev $iface 2>/dev/null", $result, $exitCode);
        if (0 !== $exitCode || sizeof($result) === 0) {
            return null;
        }
        $result = preg_split('/\s+/', $result[0])[2];

        if ('' === $result) {
            return null;
        }

        return $result;
    }

    /**
     * Populate information about the LAN interfaces.
     *
     * The original appliance expected a tun/chilli-style interface. Modern
     * installs may not have CoovaChilli active yet, so leave LAN blank when
     * no likely LAN interface exists instead of relying on /sbin/route.
     */
    private function discoverLANInterface()
    {
        $interfaces = $this->listNetworkInterfaces();
        foreach ($interfaces as $iface) {
            if (preg_match('/^(tun|tap|chilli|br|lan)/', $iface)) {
                $this->lan->iface = $iface;
                $this->lan->mac = $this->discoverMAC($iface);
                list($this->lan->ipaddress, $this->lan->netmask) = self::discoverIPAddressAndNetmask($iface);

                return;
            }
        }
    }

    /**
     * Find the MAC address of the given network interface
     *
     * @param $iface
     *
     * @return string|null
     */
    private function discoverMAC($iface)
    {
        if (!$iface) {
            return '';
        }

        return shell_exec(
            "ip link show $iface |grep link/ether |
            egrep -o \"[0-9a-f]{2}:[0-9a-f]{2}:[0-9a-f]{2}:[0-9a-f]{2}:[0-9a-f]{2}:[0-9a-f]{2}\" | head -n 1"
        );
    }

    /**
     * List non-loopback network interfaces known to iproute2.
     *
     * @return string[]
     */
    private function listNetworkInterfaces()
    {
        exec('ip -o link show 2>/dev/null', $lines, $exitCode);
        if (0 !== $exitCode || !$lines) {
            return [];
        }

        $interfaces = [];
        foreach ($lines as $line) {
            if (preg_match('/^\d+:\s+([^:]+):/', $line, $matches)) {
                $iface = preg_replace('/@.*$/', '', $matches[1]);
                if ('lo' !== $iface) {
                    $interfaces[] = $iface;
                }
            }
        }

        return $interfaces;
    }

    /**
     * Discover the default route using iproute2.
     *
     * @return array{iface: ?string, gateway: ?string}
     */
    private function getDefaultRoute()
    {
        exec('ip route show default 2>/dev/null', $routes, $exitCode);
        if (0 !== $exitCode || !$routes) {
            return ['iface' => null, 'gateway' => null];
        }

        $route = preg_split('/\s+/', trim($routes[0]));
        $gateway = null;
        $iface = null;

        foreach ($route as $index => $token) {
            if ('via' === $token) {
                $gateway = $route[$index + 1] ?? null;
            }

            if ('dev' === $token) {
                $iface = $route[$index + 1] ?? null;
            }
        }

        return ['iface' => $iface, 'gateway' => $gateway];
    }

    /**
     * Populate WAN interface information
     */
    private function discoverWANInterface()
    {
        $defaultRoute = $this->getDefaultRoute();
        $this->wan->iface = $defaultRoute['iface'];
        $this->wan->gateway = $defaultRoute['gateway'];

        if ($this->wan->iface) {
            $this->wan->mac = $this->discoverMAC($this->wan->iface);
            list($this->wan->ipaddress, $this->wan->netmask) = self::discoverIPAddressAndNetmask($this->wan->iface);
        }

        $this->discoverDNS($this->wan);
    }

    /**
     * Add system nameservers to NetworkInterface object
     *
     * @param $ifaceobj NetworkInterface
     */
    private function discoverDNS($ifaceobj)
    {
        $nameservers = preg_split("/\n/", trim(shell_exec('grep nameserver /etc/resolv.conf')));
        $ifaceobj->dnsPrimary = array_values(array_slice(preg_split("/\s+/", $nameservers[0], 2), -1))[0];
        if (isset($nameservers[1])) {
            $nameserverArray = preg_split("/\s+/", $nameservers[1], 2);
            $ifaceobj->dnsSecondary = end($nameserverArray);
        }
    }

    /**
     * Populate the hostname
     */
    private function discoverHostname()
    {
        if (function_exists('gethostname')) {
            $this->hostname = gethostname();
        } else {
            $this->hostname = php_uname('n');
        }
    }

    /**
     * Get the system uptime
     */
    private function discoverUptime()
    {
        $uptime = trim(exec('cat /proc/uptime'));
        $uptime = explode(' ', $uptime);
        $idletime = $uptime[1];
        $uptime = $uptime[0];

        $day = 86400;
        $days = floor($uptime / $day);
        $up = "$days days, ";
        $utdelta = $uptime - ($days * $day);

        $hour = 3600;
        $hours = floor($utdelta / $hour);
        $up .= "$hours hours, ";
        $utdelta -= $hours * $hour;

        $minute = 60;
        $minutes = floor($utdelta / $minute);
        $up .= "$minutes minutes ";
        $utdelta -= round($minutes * $minute, 2);

        //echo "$utdelta seconds<br/>";
        $this->uptime = $up;
    }

    /**
     * @TODO: Check where this code came from
     *
     * Get information about the system CPU
     */
    private function discoverCPU()
    {
        if ($bufr = implode(file('/proc/cpuinfo'))) {
            $processors = preg_split('/\s?\n\s?\n/', trim($bufr));
            foreach ($processors as $processor) {
                $dev = new CpuDevice();
                $details = preg_split("/\n/", $processor, -1, PREG_SPLIT_NO_EMPTY);
                foreach ($details as $detail) {
                    $arrBuff = preg_split('/\s+:\s+/', trim($detail));
                    if (count($arrBuff) == 2) {
                        switch (strtolower($arrBuff[0])) {
                            case 'processor':
                                //$dev->load = $this->_parseProcStat('cpu'.trim($arrBuff[1]));
                                break;
                            case 'model name':
                            case 'cpu':
                                $dev->model = $arrBuff[1];
                                break;
                            case 'cpu mhz':
                            case 'clock':
                                $dev->speed = $arrBuff[1];
                                break;
                            case 'cycle frequency [hz]':
                                $dev->speed = $arrBuff[1] / 1000000;
                                break;
                            case 'cpu0clktck':
                                $dev->speed = hexdec($arrBuff[1]) / 1000000; // Linux sparc64
                                break;
                            case 'l2 cache':
                            case 'cache size':
                                $dev->cache = preg_replace('/[a-zA-Z ]/', '', $arrBuff[1]) * 1024;
                                break;
                            case 'bogomips':
                            case 'cpu0bogo':
                                $dev->bogomips = $arrBuff[1];
                                break;
                        }
                    }
                }
            }
            $this->cpu = $dev;
        }
    }

    /**
     * Populate details about the HTTPD server
     */
    private function httpd()
    {
        $this->httpd->software = $_SERVER['SERVER_SOFTWARE'];
        $this->httpd->gateway = PHP_SAPI;
    }

    /**
     * fill the load for a individual cpu, through parsing /proc/stat for the specified cpu
     *
     * @param string $cpuline cpu for which load should be meassured
     *
     * @return int
     */
    private function parseProcStat($cpuline)
    {
        $load = 0;
        $load2 = 0;
        $total = 0;
        $total2 = 0;
        if ($buf = implode(file('/proc/stat'))) {
            $lines = preg_split("/\n/", $buf, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($lines as $line) {
                if (preg_match('/^' . $cpuline . ' (.*)/', $line, $matches)) {
                    $ab = 0;
                    $ac = 0;
                    $ad = 0;
                    $ae = 0;
                    sscanf($buf, '%*s %Ld %Ld %Ld %Ld', $ab, $ac, $ad, $ae);
                    $load = $ab + $ac + $ad; // cpu.user + cpu.sys
                    $total = $ab + $ac + $ad + $ae; // cpu.total
                    break;
                }
            }
        }
        // we need a second value, wait 1 second befor getting (< 1 second no good value will occour)
        sleep(1);
        if ($buf = implode(file('/proc/stat'))) {
            $lines = preg_split("/\n/", $buf, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($lines as $line) {
                if (preg_match('/^' . $cpuline . ' (.*)/', $line, $matches)) {
                    $ab = 0;
                    $ac = 0;
                    $ad = 0;
                    $ae = 0;
                    sscanf($buf, '%*s %Ld %Ld %Ld %Ld', $ab, $ac, $ad, $ae);
                    $load2 = $ab + $ac + $ad;
                    $total2 = $ab + $ac + $ad + $ae;
                    break;
                }
            }
        }
        if ($total > 0 && $total2 > 0 && $load > 0 && $load2 > 0 && $total2 != $total && $load2 != $load) {
            return (100 * ($load2 - $load)) / ($total2 - $total);
        }

        return 0;
    }
}
