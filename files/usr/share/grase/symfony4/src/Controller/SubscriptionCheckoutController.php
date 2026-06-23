<?php

namespace App\Controller;

use App\Entity\Radius\User;
use App\Entity\SubscriptionPurchase;
use App\Entity\UserBillingProfile;
use App\Entity\UserProfile;
use App\Service\SubscriptionManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SubscriptionCheckoutController extends AbstractController
{
    /**
     * @Route("/admin/users/{username}/subscriptions", name="grase_admin_user_subscription_checkout", methods={"GET"})
     */
    public function index(string $username, EntityManagerInterface $entityManager): Response
    {
        $user = $this->loadUser($username, $entityManager);

        $billingProfile = $entityManager
            ->getRepository(UserBillingProfile::class)
            ->find($username);

        $userProfile = $entityManager
            ->getRepository(UserProfile::class)
            ->find($username);

        $queuedPurchases = $entityManager
            ->getRepository(SubscriptionPurchase::class)
            ->findQueuedForUser($username);

        $activePurchase = $entityManager
            ->getRepository(SubscriptionPurchase::class)
            ->findActiveForUser($username);

        return $this->render('subscription_checkout/index.html.twig', [
            'user' => $user,
            'billingProfile' => $billingProfile,
            'userProfile' => $userProfile,
            'queuedPurchases' => $queuedPurchases,
            'activePurchase' => $activePurchase,
            'timeOptions' => $this->getTimeOptions(),
            'bandwidthOptions' => $this->getBandwidthOptions(),
        ]);
    }

    /**
     * @Route("/admin/users/{username}/subscriptions/manual-purchase", name="grase_admin_user_subscription_manual_purchase", methods={"POST"})
     */
    public function manualPurchase(
        string $username,
        Request $request,
        EntityManagerInterface $entityManager,
        SubscriptionManager $subscriptionManager
    ): Response {
        $user = $this->loadUser($username, $entityManager);

        if (!$this->isCsrfTokenValid('manual_subscription_purchase_'.$username, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid subscription purchase token.');
        }

        $timeSeconds = (int) $request->request->get('timeSeconds', 0);
        $dataMebibytes = (int) $request->request->get('dataMebibytes', 0);

        $validTimeSeconds = array_column($this->getTimeOptions(), 'seconds');
        $validDataMebibytes = array_column($this->getBandwidthOptions(), 'mebibytes');

        if (!in_array($timeSeconds, $validTimeSeconds, true)) {
            $this->addFlash('error', 'Invalid time allowance selected.');

            return $this->redirectToRoute('grase_admin_user_subscription_checkout', [
                'username' => $username,
            ]);
        }

        if (!in_array($dataMebibytes, $validDataMebibytes, true)) {
            $this->addFlash('error', 'Invalid bandwidth allowance selected.');

            return $this->redirectToRoute('grase_admin_user_subscription_checkout', [
                'username' => $username,
            ]);
        }

        if ($timeSeconds <= 0 && $dataMebibytes <= 0) {
            $this->addFlash('error', 'Please select time, bandwidth, or both.');

            return $this->redirectToRoute('grase_admin_user_subscription_checkout', [
                'username' => $username,
            ]);
        }

        $purchase = $subscriptionManager->createResourcePurchaseForUser(
            $user,
            $timeSeconds,
            $dataMebibytes * 1024 * 1024,
            'manual-admin-checkout-'.date('YmdHis')
        );

        $this->addFlash('success', sprintf(
            'Created premium access purchase %d. Status: %s.',
            $purchase->getId(),
            $purchase->getStatus()
        ));

        return $this->redirectToRoute('grase_admin_user_subscription_checkout', [
            'username' => $username,
        ]);
    }

    private function loadUser(string $username, EntityManagerInterface $entityManager): User
    {
        /** @var User|null $user */
        $user = $entityManager->getRepository(User::class)->find($username);

        if (!$user) {
            throw $this->createNotFoundException(sprintf('User "%s" was not found.', $username));
        }

        return $user;
    }

    private function getTimeOptions(): array
    {
        $options = [];

        for ($halfHours = 0; $halfHours <= 24; $halfHours++) {
            $hours = $halfHours / 2;
            $seconds = (int) ($hours * 3600);

            if (0 === $halfHours) {
                $label = '0 hours';
            } elseif (1 === $halfHours) {
                $label = '0.5 hours';
            } elseif (0 === $halfHours % 2) {
                $label = (int) $hours . ' hour' . (1 === (int) $hours ? '' : 's');
            } else {
                $label = number_format($hours, 1) . ' hours';
            }

            $options[] = [
                'seconds' => $seconds,
                'label' => $label,
            ];
        }

        return $options;
    }

    private function getBandwidthOptions(): array
    {
        return [
            ['mebibytes' => 0, 'label' => '0'],
            ['mebibytes' => 100, 'label' => '100 MB'],
            ['mebibytes' => 250, 'label' => '250 MB'],
            ['mebibytes' => 500, 'label' => '500 MB'],
            ['mebibytes' => 1024, 'label' => '1 GB'],
            ['mebibytes' => 2048, 'label' => '2 GB'],
            ['mebibytes' => 5120, 'label' => '5 GB'],
            ['mebibytes' => 10240, 'label' => '10 GB'],
            ['mebibytes' => 25600, 'label' => '25 GB'],
            ['mebibytes' => 51200, 'label' => '50 GB'],
            ['mebibytes' => 102400, 'label' => '100 GB'],
        ];
    }
}
