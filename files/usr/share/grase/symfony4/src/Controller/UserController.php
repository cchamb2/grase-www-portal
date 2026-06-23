<?php

namespace App\Controller;

use App\Entity\Radius\Group;
use App\Entity\Radius\User;
use App\Entity\Radius\UserRepository;
use App\Entity\Setting;
use App\Entity\UpdateUserData;
use App\Entity\UserProfile;
use App\Form\Radius\UserDeleteType;
use App\Form\Radius\UserResetExpiryType;
use App\Form\Radius\UserType;
use App\Util\GraseUtil;
use App\Util\SettingsUtils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Class UserController
 * All User related routes
 */
class UserController extends AbstractController
{
    /** @var TranslatorInterface */
    protected $translator;

    /** @var SettingsUtils */
    protected $settingsUtils;

    /** @var EntityManagerInterface */
    protected $entityManager;

    public function __construct(TranslatorInterface $translator, SettingsUtils $settingsUtils, EntityManagerInterface $entityManager)
    {
        $this->translator = $translator;
        $this->settingsUtils = $settingsUtils;
        $this->entityManager = $entityManager;
    }

    public function displayUsersAction($group = null)
    {
        /** @var UserRepository $userRepository */
        $userRepository = $this->entityManager->getRepository(User::class);
        $groupRepository = $this->entityManager->getRepository(Group::class);

        if ($group) {
            $groupObject = $groupRepository->findByName($group);
            if (!$groupObject) {
                throw $this->createNotFoundException('Invalid Group');
            }
        }

        $users = $userRepository->findByGroup($group);

        return $this->render(
            'users.html.twig',
            [
                'users' => $users,
            ]
        );
    }

    public function editUserAction(Request $request, $id)
    {
        /** @var User $user */
        $user = $this->entityManager
            ->getRepository(User::class)
            ->find($id);

        if (!$user) {
            throw $this->createNotFoundException();
        }

        $updateUserData = UpdateUserData::fromUser($user);

        /** @var UserProfile|null $userProfile */
        $userProfile = $this->entityManager->getRepository(UserProfile::class)->find($user->getUsername());

        $form = $this->createForm(UserType::class, $updateUserData, [
            'profile_first_name' => $userProfile ? (string) $userProfile->getFirstName() : '',
            'profile_last_name' => $userProfile ? (string) $userProfile->getLastName() : '',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $updateUserData->updateUser($user, $this->entityManager);

            if ($userProfile) {
                $userProfile->setFirstName(trim((string) $form->get('firstName')->getData()));
                $userProfile->setLastName(trim((string) $form->get('lastName')->getData()));
                $userProfile->setUpdatedAt(new \DateTimeImmutable());
                $this->entityManager->persist($userProfile);
                $this->entityManager->flush();
            }

            $this->addFlash(
                'success',
                $this->translator->trans(
                    'grase.user.save_success.%username%',
                    ['%username%' => $user->getUsername()]
                )
            );

            return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
        }

        $resetExpiryForm = $this->createForm(UserResetExpiryType::class, $updateUserData);
        $resetExpiryForm->handleRequest($request);

        if ($resetExpiryForm->isSubmitted() && $resetExpiryForm->isValid()) {
            $updateUserData->updateUser($user, $this->entityManager, false, true);

            $this->addFlash(
                'success',
                $this->translator->trans(
                    'grase.user.save_success.%username%',
                    ['%username%' => $user->getUsername()]
                )
            );

            return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
        }

        $deleteUserForm = $this->createForm(UserDeleteType::class, $updateUserData, [
            'action' => $this->generateUrl('grase_user_delete', ['user' => $user->getUsername()]),
        ]);

        return $this->render(
            'user_edit.html.twig',
            [
                'user' => $user,
                'userProfile' => $userProfile,
                'user_form' => $form->createView(),
                'user_reset_expiry_form' => $resetExpiryForm->createView(),
                'user_delete_form' => $deleteUserForm->createView(),
            ]
        );
    }

    public function deleteUserAction(Request $request, User $user)
    {
        $updateUserData = new UpdateUserData();

        $deleteUserForm = $this->createForm(UserDeleteType::class, $updateUserData);
        $deleteUserForm->handleRequest($request);

        if ($deleteUserForm->isSubmitted() && $deleteUserForm->isValid() && $updateUserData->username === $user->getUsername()) {
            if (UpdateUserData::deleteUser($user, $this->entityManager)) {
                $this->addFlash(
                    'success',
                    $this->translator->trans(
                        'grase.form.user.delete.success.%username%',
                        ['%username%' => $updateUserData->username]
                    )
                );

                return $this->redirectToRoute('grase_user_new');
            }
        }

        $this->addFlash(
            'error',
            $this->translator->trans(
                'grase.form.user.delete.fail.%username%',
                ['%username%' => $user->getUsername()]
            )
        );

        return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
    }

    public function createUserAction(Request $request)
    {
        /** @var User $user */
        $user = new User();

        $newUserData = new UpdateUserData();
        $newUserData->password = GraseUtil::randomPassword($this->settingsUtils->getSettingValue(Setting::PASSWORD_LENGTH));

        $form = $this->createForm(UserType::class, $newUserData, ['create' => true]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setUsername($newUserData->username);
            $newUserData->updateUser($user, $this->entityManager, true);

            $this->addFlash(
                'success',
                $this->translator->trans(
                    'grase.user.save_success.%username%',
                    ['%username%' => $user->getUsername()]
                )
            );

            return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
        }

        return $this->render(
            'user_edit.html.twig',
            [
                'user' => $user,
                'userProfile' => null,
                'user_form' => $form->createView(),
            ]
        );
    }
}
