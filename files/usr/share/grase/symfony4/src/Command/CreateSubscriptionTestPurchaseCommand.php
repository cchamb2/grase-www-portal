<?php

namespace App\Command;

use App\Entity\Radius\User;
use App\Service\SubscriptionManager;
use App\Util\GraseConsoleStyle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CreateSubscriptionTestPurchaseCommand extends Command
{
    protected static $defaultName = 'grase:subscription:createTestPurchase';

    /** @var EntityManagerInterface */
    private $em;

    /** @var SubscriptionManager */
    private $subscriptionManager;

    public function __construct(EntityManagerInterface $entityManager, SubscriptionManager $subscriptionManager)
    {
        parent::__construct();
        $this->em = $entityManager;
        $this->subscriptionManager = $subscriptionManager;
    }

    protected function configure()
    {
        $this
            ->setDescription('Create a test resource-based premium access purchase')
            ->addArgument('username', InputArgument::REQUIRED, 'Existing Radius username')
            ->addArgument('hoursPerDay', InputArgument::REQUIRED, 'Hours per day, for example 0, 0.5, 1, 1.5')
            ->addArgument('mebibytes', InputArgument::REQUIRED, 'Bandwidth allowance in MB, for example 0, 100, 250, 1024');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new GraseConsoleStyle($input, $output);

        $username = (string) $input->getArgument('username');
        $hoursPerDay = (float) $input->getArgument('hoursPerDay');
        $mebibytes = (int) $input->getArgument('mebibytes');

        if ($hoursPerDay < 0 || $mebibytes < 0) {
            $io->error('Hours and bandwidth must not be negative.');

            return Command::FAILURE;
        }

        $timeSeconds = (int) round($hoursPerDay * 3600);
        $dataOctets = $mebibytes * 1024 * 1024;

        if ($timeSeconds <= 0 && $dataOctets <= 0) {
            $io->error('A test purchase must include time, bandwidth, or both.');

            return Command::FAILURE;
        }

        /** @var User|null $user */
        $user = $this->em->getRepository(User::class)->find($username);

        if (!$user) {
            $io->error(sprintf('Radius user "%s" was not found.', $username));

            return Command::FAILURE;
        }

        $purchase = $this->subscriptionManager->createResourcePurchaseForUser(
            $user,
            $timeSeconds,
            $dataOctets,
            'manual-create-test-' . date('YmdHis')
        );

        $io->success(sprintf(
            'Created resource purchase %d for %s with status %s.',
            $purchase->getId(),
            $purchase->getUsername(),
            $purchase->getStatus()
        ));

        return Command::SUCCESS;
    }
}
