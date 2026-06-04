<?php

namespace App\Command;

use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Twig\Environment;

/**
 * Render the GRASE CoovaChilli integration configuration.
 */
class ChilliConfigCommand extends Command
{
    protected static $defaultName = 'grase:chilliConfig';

    /** @var Environment */
    private $twig;

    /** @var SettingsUtils */
    private $settingsUtils;

    public function __construct(SettingsUtils $settingsUtils, Environment $twig)
    {
        parent::__construct();
        $this->twig = $twig;
        $this->settingsUtils = $settingsUtils;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $settingsUtils = $this->settingsUtils;
        $lanIP = $settingsUtils->getSettingValue(Setting::NETWORK_LAN_IP);
        $lanNetmask = $settingsUtils->getSettingValue(Setting::NETWORK_LAN_MASK);

        $lanIPLong = $this->ipv4ToLong($lanIP, 'LAN IP address');
        $lanNetmaskLong = $this->ipv4ToLong($lanNetmask, 'LAN netmask');

        $lanNetworkIP = long2ip($lanIPLong & $lanNetmaskLong);

        $output->write($this->twig->render(
            'chilliConfig.txt.twig',
            [
                'lanIP'        => $lanIP,
                'lanInterface' => $settingsUtils->getSettingValue(Setting::NETWORK_LAN_INTERFACE),
                'wanInterface' => $settingsUtils->getSettingValue(Setting::NETWORK_WAN_INTERFACE),
                'lanNetwork'   => $lanNetworkIP,
                'lanNetmask'   => $lanNetmask,
            ]
        ));

        return Command::SUCCESS;
    }

    private function ipv4ToLong(?string $value, string $label): int
    {
        if ($value === null || filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            throw new \InvalidArgumentException(sprintf('Invalid %s: %s', $label, (string) $value));
        }

        $long = ip2long($value);

        if ($long === false) {
            throw new \InvalidArgumentException(sprintf('Invalid %s: %s', $label, $value));
        }

        return $long;
    }

}
