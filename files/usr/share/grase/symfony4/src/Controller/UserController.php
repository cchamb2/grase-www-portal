<?php

namespace App\Controller;

use App\Entity\Radius\Group;
use App\Entity\Radius\User;
use App\Entity\Radius\UserRepository;
use App\Entity\Setting;
use App\Entity\UpdateUserData;
use App\Form\Radius\UserDeleteType;
use App\Form\Radius\UserResetExpiryType;
use App\Form\Radius\UserType;
use App\Util\GraseUtil;
use App\Util\SettingsUtils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserController extends AbstractController
{
    private TranslatorInterface $translator;
    private SettingsUtils $settingsUtils;
    private EntityManagerInterface $entityManager;

    public function __construct(TranslatorInterface $translator, SettingsUtils $settingsUtils, EntityManagerInterface $entityManager)
    {
        $this->translator = $translator;
        $this->settingsUtils = $settingsUtils;
        $this->entityManager = $entityManager;
    }

    #[Route('/users/{group}', name: 'grase_users', defaults: ['group' => null])]
    public function displayUsers(?string $group = null): Response
    {
        $userRepository = $this->entityManager->getRepository(User::class);
        $groupRepository = $this->entityManager->getRepository(Group::class);

        if ($group) {
            $groupObject = $groupRepository->findOneBy(['name' => $group]);
            if (!$groupObject) {
                throw $this->createNotFoundException('Invalid Group');
            }
        }

        $users = $userRepository->findByGroup($group);

        return $this->render('users.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/user/edit/{id}', name: 'grase_user_edit')]
    public function editUser(Request $request, string $id): Response
    {
        $user = $this->entityManager->getRepository(User::class)->find($id);
        if (!$user) {
            throw $this->createNotFoundException();
        }

        $updateUserData = UpdateUserData::fromUser($user);
        $form = $this->createForm(UserType::class, $updateUserData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $updateUserData->updateUser($user, $this->entityManager);
            $this->addFlash('success', $this->translator->trans('grase.user.save_success.%username%', ['%username%' => $user->getUsername()]));
            return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
        }

        $resetExpiryForm = $this->createForm(UserResetExpiryType::class, $updateUserData);
        $resetExpiryForm->handleRequest($request);
        if ($resetExpiryForm->isSubmitted() && $resetExpiryForm->isValid()) {
            $updateUserData->updateUser($user, $this->entityManager, false, true);
            $this->addFlash('success', $this->translator->trans('grase.user.save_success.%username%', ['%username%' => $user->getUsername()]));
            return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
        }

        $deleteUserForm = $this->createForm(UserDeleteType::class, $updateUserData, [
            'action' => $this->generateUrl('grase_user_delete', ['user' => $user->getUsername()]),
        ]);

        return $this->render('user_edit.html.twig', [
            'user' => $user,
            'user_form' => $form->createView(),
            'user_reset_expiry_form' => $resetExpiryForm->createView(),
            'user_delete_form' => $deleteUserForm->createView(),
        ]);
    }

    #[Route('/user/delete/{user}', name: 'grase_user_delete')]
    public function deleteUser(Request $request, User $user): Response
    {
        $updateUserData = new UpdateUserData();
        $deleteUserForm = $this->createForm(UserDeleteType::class, $updateUserData);
        $deleteUserForm->handleRequest($request);

        if ($deleteUserForm->isSubmitted() && $deleteUserForm->isValid() && $updateUserData->username === $user->getUsername()) {
            if (UpdateUserData::deleteUser($user, $this->entityManager)) {
                $this->addFlash('success', $this->translator->trans('grase.form.user.delete.success.%username%', ['%username%' => $updateUserData->username]));
                return $this->redirectToRoute('grase_user_new');
            }
        }

        $this->addFlash('error', $this->translator->trans('grase.form.user.delete.fail.%username%', ['%username%' => $user->getUsername()]));
        return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
    }

    #[Route('/user/new', name: 'grase_user_new')]
    public function createUser(Request $request): Response
    {
        $user = new User();
        $newUserData = new UpdateUserData();
        $newUserData->password = GraseUtil::randomPassword($this->settingsUtils->getSettingValue(Setting::PASSWORD_LENGTH));

        $form = $this->createForm(UserType::class, $newUserData, ['create' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setUsername($newUserData->username);
            $newUserData->updateUser($user, $this->entityManager, true);
            $this->addFlash('success', $this->translator->trans('grase.user.save_success.%username%', ['%username%' => $user->getUsername()]));
            return $this->redirectToRoute('grase_user_edit', ['id' => $user->getUsername()]);
        }

        return $this->render('user_edit.html.twig', [
            'user' => $user,
            'user_form' => $form->createView(),
        ]);
    }
}
