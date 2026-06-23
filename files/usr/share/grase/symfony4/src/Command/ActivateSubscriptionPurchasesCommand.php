<?php

namespace App\Command;

use App\Util\GraseConsoleStyle;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ActivateSubscriptionPurchasesCommand extends Command
{
    protected static $defaultName = 'grase:cron:activateSubscriptionPurchases';

    protected function configure()
    {
        $this->setDescription('No-op: queued time-only subscription renewals are activated by the login/subscription flow');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new GraseConsoleStyle($input, $output);
        $io->success('No queued subscription purchases were activated. Time-only renewals activate through the subscription/login flow.');

        return Command::SUCCESS;
    }
}
