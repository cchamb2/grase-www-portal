<?php

namespace App\Command;

use App\Entity\SelfRegistration;
use App\Util\GraseConsoleStyle;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ClearExpiredSelfRegistrationsCommand extends Command
{
    protected static $defaultName = 'grase:cron:clearExpiredSelfRegistrations';

    /** @var EntityManagerInterface */
    private $em;

    /** @var LoggerInterface */
    private $logger;

    public function __construct(EntityManagerInterface $entityManager, LoggerInterface $logger)
    {
        parent::__construct();
        $this->em = $entityManager;
        $this->logger = $logger;
    }

    protected function configure()
    {
        $this->setDescription('Delete pending self registrations older than one hour');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new GraseConsoleStyle($input, $output);

        $query = $this->em->getRepository(SelfRegistration::class)
            ->createQueryBuilder('s')
            ->andWhere('s.createdAt < :cutoff')
            ->setParameter('cutoff', new \DateTime('-1 hour'))
            ->getQuery();

        $expiredRegistrations = $query->getResult();
        $count = 0;

        /** @var SelfRegistration $registration */
        foreach ($expiredRegistrations as $registration) {
            $this->logger->info('Deleting expired pending self registration', [
                'username' => $registration->getUsername(),
                'email'    => $registration->getEmail(),
            ]);

            $this->em->remove($registration);
            ++$count;
        }

        if ($count > 0) {
            $this->em->flush();
        }

        $io->success(sprintf('Deleted %d expired pending self registration(s).', $count));

        return 0;
    }
}
