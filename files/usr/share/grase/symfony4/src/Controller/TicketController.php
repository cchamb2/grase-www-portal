<?php

namespace App\Controller;

use App\Entity\Radius\User;
use App\Entity\Radmin\Batch;
use App\Entity\Radmin\BatchMember;
use App\Entity\Setting;
use App\Entity\UpdateUserData;
use App\Form\Ticket\TicketBatchData;
use App\Form\Ticket\TicketBatchType;
use App\Util\GraseUtil;
use App\Util\SettingsUtils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/tickets', name: 'grase_tickets_')]
class TicketController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private SettingsUtils $settingsUtils;

    public function __construct(EntityManagerInterface $entityManager, SettingsUtils $settingsUtils)
    {
        $this->entityManager = $entityManager;
        $this->settingsUtils = $settingsUtils;
    }

    #[Route('', name: 'index')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $batches = $this->entityManager
            ->getRepository(Batch::class)
            ->findBy([], ['batchID' => 'DESC']);

        return $this->render('tickets/index.html.twig', [
            'batches' => $batches,
        ]);
    }



    #[Route('/{batchID}/print', name: 'print', requirements: ['batchID' => '\\d+'])]
    public function print(int $batchID): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $batch = $this->entityManager
            ->getRepository(Batch::class)
            ->find($batchID);

        if (!$batch) {
            throw $this->createNotFoundException('Ticket batch not found.');
        }

        $tickets = [];
        foreach ($batch->getMembers() as $member) {
            $user = $this->entityManager
                ->getRepository(User::class)
                ->find($member->getUsername());

            if ($user) {
                $tickets[] = $user;
            }
        }

        return $this->render('tickets/print.html.twig', [
            'batch' => $batch,
            'tickets' => $tickets,
        ]);
    }

    #[Route('/{batchID}', name: 'show', requirements: ['batchID' => '\\d+'])]
    public function show(int $batchID): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $batch = $this->entityManager
            ->getRepository(Batch::class)
            ->find($batchID);

        if (!$batch) {
            throw $this->createNotFoundException('Ticket batch not found.');
        }

        $tickets = [];
        foreach ($batch->getMembers() as $member) {
            $user = $this->entityManager
                ->getRepository(User::class)
                ->find($member->getUsername());

            if ($user) {
                $tickets[] = $user;
            }
        }

        return $this->render('tickets/show.html.twig', [
            'batch' => $batch,
            'members' => $batch->getMembers(),
            'tickets' => $tickets,
        ]);
    }

    #[Route('/create', name: 'create')]
    public function create(Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $ticketBatchData = new TicketBatchData();
        $form = $this->createForm(TicketBatchType::class, $ticketBatchData);
        $form->handleRequest($request);

        $createdUsernames = [];
        $failedUsers = 0;

        if ($form->isSubmitted() && $form->isValid()) {
            $batchID = $this->nextBatchID();
            $batch = new Batch($batchID);
            $batch->setCreateTime(new \DateTime());
            $batch->setCreatedBy($this->currentUsername());
            $batch->setComment($ticketBatchData->comment);

            $usernameLength = (int) $this->settingsUtils->getSettingValue(Setting::USERNAME_LENGTH);
            $passwordLength = (int) $this->settingsUtils->getSettingValue(Setting::PASSWORD_LENGTH);

            if ($usernameLength < 1) {
                $usernameLength = 5;
            }
            if ($passwordLength < 1) {
                $passwordLength = 6;
            }

            for ($i = 0; $i < $ticketBatchData->numberOfTickets; $i++) {
                $username = GraseUtil::randomUsername($usernameLength);
                $password = GraseUtil::randomPassword($passwordLength);

                if ($this->entityManager->getRepository(User::class)->find($username)) {
                    $i--;
                    $failedUsers++;

                    if ($failedUsers > 20) {
                        $this->addFlash(
                            'error',
                            sprintf(
                                'Too many users failed to create. Batch creation stopped. %d users have been successfully created.',
                                count($createdUsernames)
                            )
                        );
                        break;
                    }

                    continue;
                }

                $user = new User();
                $user->setUsername($username);

                $updateUserData = new UpdateUserData();
                $updateUserData->username = $username;
                $updateUserData->password = $password;
                $updateUserData->primaryGroup = $ticketBatchData->group;
                $updateUserData->comment = $ticketBatchData->comment;
                $updateUserData->dataLimit = $ticketBatchData->dataLimit;
                $updateUserData->timeLimit = $ticketBatchData->timeLimit;

                $updateUserData->updateUser($user, $this->entityManager, true);

                $batch->addMember(new BatchMember($batch, $username));
                $createdUsernames[] = $username;
            }

            $this->entityManager->persist($batch);
            $this->entityManager->flush();

            if (count($createdUsernames) > 0) {
                $this->addFlash('success', sprintf('%d tickets successfully created.', count($createdUsernames)));
            }

            return $this->redirectToRoute('grase_tickets_index');
        }

        return $this->render('tickets/create.html.twig', [
            'ticket_form' => $form->createView(),
        ]);
    }

    private function nextBatchID(): int
    {
        $maxBatchID = $this->entityManager
            ->createQuery('SELECT MAX(b.batchID) FROM App\Entity\Radmin\Batch b')
            ->getSingleScalarResult();

        return ((int) $maxBatchID) + 1;
    }

    private function currentUsername(): string
    {
        $user = $this->getUser();

        if (is_object($user) && method_exists($user, 'getUserIdentifier')) {
            return $user->getUserIdentifier();
        }

        if (is_object($user) && method_exists($user, 'getUsername')) {
            return $user->getUsername();
        }

        return 'admin';
    }
}
