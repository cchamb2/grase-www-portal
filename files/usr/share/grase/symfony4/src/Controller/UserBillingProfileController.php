<?php

namespace App\Controller;

use App\Entity\Radius\User;
use App\Entity\UserBillingProfile;
use App\Entity\UserProfile;
use App\Form\UserBillingProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserBillingProfileController extends AbstractController
{
    /**
     * @Route("/admin/users/{username}/billing-profile", name="grase_admin_user_billing_profile_edit", methods={"GET", "POST"})
     */
    public function edit(string $username, Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $entityManager->getRepository(User::class)->find($username);

        if (!$user) {
            throw $this->createNotFoundException(sprintf('User "%s" was not found.', $username));
        }

        /** @var UserBillingProfile|null $profile */
        $profile = $entityManager->getRepository(UserBillingProfile::class)->find($username);

        if (!$profile) {
            $now = new \DateTimeImmutable();

            $profile = new UserBillingProfile();
            $profile->setUsername($username);
            $profile->setCreatedAt($now);
            $profile->setUpdatedAt($now);
        }

        /** @var UserProfile|null $userProfile */
        $userProfile = $entityManager->getRepository(UserProfile::class)->find($username);

        $form = $this->createForm(UserBillingProfileType::class, $profile, [
            'mfa_email' => $userProfile ? (string) $userProfile->getEmail() : '',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $email = trim((string) $form->get('email')->getData());

            if (!$userProfile) {
                $form->get('email')->addError(new FormError('This user does not have a registration profile email to edit.'));
            } else {
                /** @var UserProfile|null $existingEmailProfile */
                $existingEmailProfile = $entityManager->getRepository(UserProfile::class)->findOneBy([
                    'email' => $email,
                ]);

                if ($existingEmailProfile && $existingEmailProfile->getUsername() !== $username) {
                    $form->get('email')->addError(new FormError('That email address is already registered to another user.'));
                }
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $now = new \DateTimeImmutable();

            $profile->setUpdatedAt($now);

            if ($userProfile) {
                $userProfile->setEmail(trim((string) $form->get('email')->getData()));
                $userProfile->setUpdatedAt($now);
                $entityManager->persist($userProfile);
            }

            $entityManager->persist($profile);
            $entityManager->flush();

            $this->addFlash('success', 'Billing profile updated.');

            return $this->redirectToRoute('grase_admin_user_subscription_checkout', [
                'username' => $username,
            ]);
        }

        return $this->render('user_billing_profile/edit.html.twig', [
            'user' => $user,
            'profile' => $profile,
            'userProfile' => $userProfile,
            'form' => $form->createView(),
        ]);
    }
}
