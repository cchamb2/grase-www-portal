<?php

namespace App\Controller;

use App\Entity\PasswordReset;
use App\Entity\Radius\Group;
use App\Entity\Radius\User;
use App\Entity\SelfRegistration;
use App\Entity\UserProfile;
use App\Entity\Setting;
use App\Entity\UpdateUserData;
use App\Form\PasswordResetType;
use App\Form\SelfRegistrationType;
use App\Service\SelfRegistrationMailer;
use App\Util\AutoCreateUser;
use App\Util\SettingsUtils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * This controller is for all the UAM related functions (login for the client side of the hotspot)
 */
class UamController extends AbstractController
{
    /** @var TranslatorInterface */
    protected $translator;

    /** @var SettingsUtils */
    protected $settingsUtils;

    /**
     * @var EntityManagerInterface
     */
    private $em;

    /** @var SelfRegistrationMailer */
    private $selfRegistrationMailer;

    /**
     * UserController constructor.
     *
     * @param TranslatorInterface    $translator
     * @param SettingsUtils          $settingsUtils
     * @param EntityManagerInterface $entityManager
     * @param SelfRegistrationMailer  $selfRegistrationMailer
     */
    public function __construct(
        TranslatorInterface $translator,
        SettingsUtils $settingsUtils,
        EntityManagerInterface $entityManager,
        SelfRegistrationMailer $selfRegistrationMailer
    ) {
        $this->translator = $translator;
        $this->settingsUtils = $settingsUtils;
        $this->em = $entityManager;
        $this->selfRegistrationMailer = $selfRegistrationMailer;
    }

    /**
     * The basic uam login page, just displays the login forms etc (customised based on settings)
     *
     * @param Request $request
     *
     * @return RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function uamAction(Request $request)
    {
        $result = $request->query->get('res');
        $userUrl = $this->cleanUserUrl($request->query->get('userurl'));
        $challenge = $request->query->get('challenge');

        // Check if we have a result or if we need to redirect through the prelogin
        if (!in_array($result, ['notyet', 'already', 'failed', 'success', 'logoff'])) {
            return new RedirectResponse('http://' . $request->server->get('HTTP_HOST') . ':3990/prelogin');
        }

        $freeLoginEnabled = strlen($this->settingsUtils->getSettingValue(Setting::AUTO_CREATE_GROUP)) > 0;

        return $this->render(
            'uamLogin.html.twig',
            [
                'supportContactLink' => $this->settingsUtils->getSettingValue(Setting::SUPPORT_CONTACT_LINK),
                'supportContactName' => $this->settingsUtils->getSettingValue(Setting::SUPPORT_CONTACT_NAME),
                'freeLoginEnabled'   => $freeLoginEnabled,
            ]
        );
    }

    /**
     * Process "automatic" free login (auto mac login, also known as "Accept TOS login")
     * This needs to be a JSON response with a JSONP callback
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function tosLoginAction(Request $request)
    {
        $callback = $request->query->get('callback');

        $response = (new AutoCreateUser())->autoMacUser($this->settingsUtils, $request, $this->em);

        $jsonResponse = new JsonResponse($response);
        $jsonResponse->setCallback($callback);

        return $jsonResponse;
    }

    /**
     * Register a new hotspot user from the captive portal.
     *
     * @param Request $request
     *
     * @return RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function registerAction(Request $request)
    {
        if (!$this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_ENABLED)) {
            $this->addFlash('error', 'Self registration is not enabled.');

            return $this->redirectToRoute('grase_uam_login');
        }

        if ($request->request->has('cancel')) {
            $username = trim((string) $request->query->get('username', $request->request->get('username', '')));

            if ('' !== $username) {
                $pendingRegistration = $this->em->getRepository(SelfRegistration::class)->find($username);
                if ($pendingRegistration) {
                    $this->em->remove($pendingRegistration);
                    $this->em->flush();
                }
            }

            return $this->redirectToRoute('grase_uam_login');
        }

        $username = trim((string) $request->query->get('username', $request->request->get('username', '')));
        $password = (string) $request->query->get('password', $request->request->get('password', ''));

        if ('' === $username) {
            $this->addFlash('error', 'Username and password are required to register.');

            return $this->redirectToRoute('grase_uam_login');
        }

        if (!preg_match('/^[A-Za-z0-9._-]{3,16}$/', $username)) {
            $this->addFlash('error', 'Username must be 3 to 16 characters and contain only letters, numbers, dot, underscore, or dash.');

            return $this->redirectToRoute('grase_uam_login');
        }

        if ($this->em->getRepository(User::class)->find($username)) {
            $this->addFlash('error', 'That username is already in use. Please choose another username.');

            return $this->redirectToRoute('grase_uam_login');
        }

        /** @var SelfRegistration|null $pendingRegistration */
        $pendingRegistration = $this->em->getRepository(SelfRegistration::class)->find($username);

        if ($pendingRegistration && '' === $password) {
            $password = (string) $pendingRegistration->getPassword();
        }

        if ('' === $password) {
            $this->addFlash('error', 'Username and password are required to register.');

            return $this->redirectToRoute('grase_uam_login');
        }

        if (!$pendingRegistration) {
            $pendingRegistration = new SelfRegistration();
            $pendingRegistration->setUsername($username);
            $pendingRegistration->setPassword($password);
            $pendingRegistration->setCreatedAt(new \DateTime());
            $pendingRegistration->setOriginalUrl($this->cleanUserUrl($request->query->get('userurl')));
        }

        $mfaVisible = null !== $pendingRegistration->getVerificationCode();

        $registrationForm = $this->createForm(SelfRegistrationType::class, $pendingRegistration, [
            'mfa_visible' => $mfaVisible,
        ]);
        $registrationForm->handleRequest($request);

        if ($registrationForm->isSubmitted() && $registrationForm->isValid()) {
            if (!$mfaVisible) {
                $confirmPassword = (string) $registrationForm->get('confirmPassword')->getData();

                if ($confirmPassword !== $password) {
                    $this->addFlash('error', 'Password confirmation does not match.');

                    return $this->redirectToRoute('grase_uam_register', [
                        'username' => $username,
                        'password' => $password,
                    ]);
                }

                $existingEmailRegistration = $this->em->getRepository(SelfRegistration::class)->findOneBy([
                    'email' => $pendingRegistration->getEmail(),
                ]);

                if ($existingEmailRegistration && $existingEmailRegistration->getUsername() !== $username) {
                    $this->addFlash('error', 'That email address is already registered. Please enter a different email address.');

                    return $this->redirectToRoute('grase_uam_register', [
                        'username' => $username,
                        'password' => $password,
                    ]);
                }

                $existingEmailProfile = $this->em->getRepository(UserProfile::class)->findOneBy([
                    'email' => $pendingRegistration->getEmail(),
                ]);

                if ($existingEmailProfile) {
                    $this->addFlash('error', 'That email address is already registered. Please enter a different email address.');

                    return $this->redirectToRoute('grase_uam_register', [
                        'username' => $username,
                        'password' => $password,
                    ]);
                }

                $voucherUsername = trim((string) $registrationForm->get('voucherUsername')->getData());
                $voucherPassword = (string) $registrationForm->get('voucherPassword')->getData();

                if (('' === $voucherUsername && '' !== $voucherPassword) || ('' !== $voucherUsername && '' === $voucherPassword)) {
                    $this->addFlash('error', 'Voucher username and voucher password are both required when using a voucher.');

                    return $this->redirectToRoute('grase_uam_register', [
                        'username' => $username,
                        'password' => $password,
                    ]);
                }

                if ('' !== $voucherUsername) {
                    if ($voucherUsername === $username) {
                        $this->addFlash('error', 'Voucher username cannot be the same as the new username.');

                        return $this->redirectToRoute('grase_uam_register', [
                            'username' => $username,
                            'password' => $password,
                        ]);
                    }

                    /** @var User|null $voucherUser */
                    $voucherUser = $this->em->getRepository(User::class)->find($voucherUsername);

                    if (!$voucherUser || $voucherUser->getPassword() !== $voucherPassword) {
                        $this->addFlash('error', 'Voucher username or voucher password is invalid.');

                        return $this->redirectToRoute('grase_uam_register', [
                            'username' => $username,
                            'password' => $password,
                        ]);
                    }

                    $pendingRegistration->setVoucherUsername($voucherUsername);
                } else {
                    $pendingRegistration->setVoucherUsername(null);
                }

                $code = (string) random_int(100000, 999999);
                $pendingRegistration->setVerificationCode($code);
                $pendingRegistration->setMfaExpiresAt(new \DateTime('+15 minutes'));
                $pendingRegistration->setCreatedAt(new \DateTime());

                try {
                    $this->sendSelfRegistrationCode($pendingRegistration, $code);

                    $this->em->persist($pendingRegistration);
                    $this->em->flush();
                } catch (\Throwable $exception) {
                    $this->addFlash('error', 'Unable to send verification email. Please contact the hotspot administrator.');

                    return $this->redirectToRoute('grase_uam_register', [
                        'username' => $username,
                        'password' => $password,
                    ]);
                }

                $this->addFlash('success', 'Verification code sent.');

                return $this->redirectToRoute('grase_uam_register', [
                    'username' => $username,
                    'password' => $password,
                ]);
            }

            $submittedCode = trim((string) $registrationForm->get('verificationCode')->getData());

            if (!$pendingRegistration->getMfaExpiresAt() || new \DateTime() > $pendingRegistration->getMfaExpiresAt()) {
                $this->em->remove($pendingRegistration);
                $this->em->flush();

                $this->addFlash('error', 'Verification code expired. Please restart registration.');

                return $this->redirectToRoute('grase_uam_login');
            }

            if ($submittedCode !== $pendingRegistration->getVerificationCode()) {
                $this->addFlash('error', 'Invalid verification code.');

                return $this->redirectToRoute('grase_uam_register', [
                    'username' => $username,
                    'password' => $password,
                ]);
            }

            $groupName = $this->settingsUtils->getSettingValue(Setting::AUTO_CREATE_GROUP);
            $group = $this->em->getRepository(Group::class)->findOneBy(['name' => $groupName]);

            if (!$group) {
                $this->addFlash('error', 'Free users group is not configured.');

                return $this->redirectToRoute('grase_uam_login');
            }

            $user = new User();
            $user->setUsername($username);

            $newUserData = new UpdateUserData();
            $newUserData->username = $username;
            $newUserData->password = $pendingRegistration->getPassword();
            $newUserData->comment = trim($pendingRegistration->getRealName() . ' <' . $pendingRegistration->getEmail() . '>');
            $newUserData->primaryGroup = $group;

            $newUserData->updateUser($user, $this->em, true);

            $now = new \DateTime();

            $profile = new UserProfile();
            $profile->setUsername($username);
            $profile->setFirstName($pendingRegistration->getFirstName());
            $profile->setLastName($pendingRegistration->getLastName());
            $profile->setEmail($pendingRegistration->getEmail());
            $profile->setEmailVerifiedAt($now);
            $profile->setCreatedAt($now);
            $profile->setUpdatedAt($now);

            $this->em->persist($profile);

            $originalUrl = $pendingRegistration->getOriginalUrl();

            $this->em->remove($pendingRegistration);
            $this->em->flush();

            if ($originalUrl) {
                return new RedirectResponse($originalUrl);
            }

            return $this->redirectToRoute('grase_uam_login');
        }

        return $this->render(
            'uamRegister.html.twig',
            [
                'username' => $username,
                'mfaVisible' => $mfaVisible,
                'registrationForm' => $registrationForm->createView(),
            ]
        );
    }

    /**
     * Reset an existing hotspot user's password from the captive portal.
     *
     * @param Request $request
     *
     * @return RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function forgotPasswordAction(Request $request)
    {
        if (!$this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_ENABLED)) {
            $this->addFlash('error', 'Password reset is not enabled.');

            return $this->redirectToRoute('grase_uam_login');
        }

        $submittedPasswordResetData = $request->request->all('password_reset');
        if (!is_array($submittedPasswordResetData)) {
            $submittedPasswordResetData = [];
        }

        $username = trim((string) $request->query->get(
            'username',
            isset($submittedPasswordResetData['username']) ? $submittedPasswordResetData['username'] : ''
        ));

        if ($request->request->has('cancel')) {
            if ('' !== $username) {
                $pendingReset = $this->em->getRepository(PasswordReset::class)->find($username);
                if ($pendingReset) {
                    $this->em->remove($pendingReset);
                    $this->em->flush();
                }
            }

            return $this->redirectToRoute('grase_uam_login');
        }

        /** @var PasswordReset|null $pendingReset */
        $pendingReset = null;
        if ('' !== $username) {
            $pendingReset = $this->em->getRepository(PasswordReset::class)->find($username);
        }

        if (!$pendingReset) {
            $pendingReset = new PasswordReset();
            $pendingReset->setCreatedAt(new \DateTime());
            $pendingReset->setOriginalUrl($this->cleanUserUrl($request->query->get('userurl')));
        }

        $codeVisible = null !== $pendingReset->getVerificationCode() && null === $pendingReset->getVerifiedAt();
        $passwordVisible = null !== $pendingReset->getVerifiedAt();
        $identityLocked = $codeVisible || $passwordVisible;

        $passwordResetForm = $this->createForm(PasswordResetType::class, $pendingReset, [
            'code_visible' => $codeVisible,
            'password_visible' => $passwordVisible,
            'identity_locked' => $identityLocked,
        ]);
        $passwordResetForm->handleRequest($request);

        if ($passwordResetForm->isSubmitted() && $passwordResetForm->isValid()) {
            $username = trim((string) $pendingReset->getUsername());
            $email = trim((string) $pendingReset->getEmail());

            if (!preg_match('/^[A-Za-z0-9._-]{3,16}$/', $username)) {
                $this->addFlash('error', 'Username must be 3 to 16 characters and contain only letters, numbers, dot, underscore, or dash.');

                return $this->redirectToRoute('grase_uam_forgot_password');
            }

            if (!$codeVisible && !$passwordVisible) {
                /** @var User|null $user */
                $user = $this->em->getRepository(User::class)->find($username);

                /** @var UserProfile|null $profile */
                $profile = $this->em->getRepository(UserProfile::class)->find($username);

                if (!$user || !$profile || strtolower($profile->getEmail()) !== strtolower($email)) {
                    $this->addFlash('error', 'That username and email address do not match an existing account.');

                    return $this->redirectToRoute('grase_uam_forgot_password');
                }

                $existingReset = $this->em->getRepository(PasswordReset::class)->find($username);
                if ($existingReset && $existingReset !== $pendingReset) {
                    $this->em->remove($existingReset);
                    $this->em->flush();
                }

                $code = (string) random_int(100000, 999999);
                $pendingReset->setVerificationCode($code);
                $pendingReset->setMfaExpiresAt(new \DateTime('+15 minutes'));
                $pendingReset->setVerifiedAt(null);
                $pendingReset->setCreatedAt(new \DateTime());
                $pendingReset->setOriginalUrl($this->cleanUserUrl($request->query->get('userurl')));

                try {
                    $this->sendPasswordResetCode($pendingReset, $code);

                    $this->em->persist($pendingReset);
                    $this->em->flush();
                } catch (\Throwable $exception) {
                    $this->addFlash('error', 'Unable to send verification email. Please contact the hotspot administrator.');

                    return $this->redirectToRoute('grase_uam_forgot_password');
                }

                $this->addFlash('success', 'Verification code sent.');

                return $this->redirectToRoute('grase_uam_forgot_password', [
                    'username' => $username,
                ]);
            }

            if ($codeVisible && !$passwordVisible) {
                $submittedCode = trim((string) $passwordResetForm->get('verificationCode')->getData());

                if (!$pendingReset->getMfaExpiresAt() || new \DateTime() > $pendingReset->getMfaExpiresAt()) {
                    $this->em->remove($pendingReset);
                    $this->em->flush();

                    $this->addFlash('error', 'Verification code expired. Please restart password reset.');

                    return $this->redirectToRoute('grase_uam_forgot_password');
                }

                if ($submittedCode !== $pendingReset->getVerificationCode()) {
                    $this->addFlash('error', 'Invalid verification code.');

                    return $this->redirectToRoute('grase_uam_forgot_password', [
                        'username' => $username,
                    ]);
                }

                $pendingReset->setVerifiedAt(new \DateTime());
                $this->em->persist($pendingReset);
                $this->em->flush();

                $this->addFlash('success', 'Verification code accepted. Please choose a new password.');

                return $this->redirectToRoute('grase_uam_forgot_password', [
                    'username' => $username,
                ]);
            }

            if ($passwordVisible) {
                $newPassword = (string) $passwordResetForm->get('newPassword')->getData();
                $confirmPassword = (string) $passwordResetForm->get('confirmPassword')->getData();

                if ($newPassword !== $confirmPassword) {
                    $this->addFlash('error', 'Password confirmation does not match.');

                    return $this->redirectToRoute('grase_uam_forgot_password', [
                        'username' => $username,
                    ]);
                }

                if ('' === $newPassword) {
                    $this->addFlash('error', 'Password is required.');

                    return $this->redirectToRoute('grase_uam_forgot_password', [
                        'username' => $username,
                    ]);
                }

                /** @var User|null $user */
                $user = $this->em->getRepository(User::class)->find($username);

                if (!$user) {
                    $this->em->remove($pendingReset);
                    $this->em->flush();

                    $this->addFlash('error', 'That account no longer exists. Please contact the hotspot administrator.');

                    return $this->redirectToRoute('grase_uam_login');
                }

                $updateUserData = UpdateUserData::fromUser($user);
                $updateUserData->password = $newPassword;
                $updateUserData->updateUser($user, $this->em);

                $originalUrl = $pendingReset->getOriginalUrl();

                $this->em->remove($pendingReset);
                $this->em->flush();

                $this->addFlash('success', 'Password updated.');

                if ($originalUrl) {
                    return new RedirectResponse($originalUrl);
                }

                return $this->redirectToRoute('grase_uam_login');
            }
        }

        return $this->render(
            'uamForgotPassword.html.twig',
            [
                'codeVisible' => $codeVisible,
                'passwordVisible' => $passwordVisible,
                'passwordResetForm' => $passwordResetForm->createView(),
            ]
        );
    }

    private function sendSelfRegistrationCode(SelfRegistration $registration, string $code)
    {
        $this->selfRegistrationMailer->sendVerificationCode($registration, $code);
    }

    private function sendPasswordResetCode(PasswordReset $passwordReset, string $code)
    {
        $registration = new SelfRegistration();
        $registration->setUsername($passwordReset->getUsername());
        $registration->setEmail($passwordReset->getEmail());

        $this->selfRegistrationMailer->sendVerificationCode($registration, $code);
    }

    /**
     * Ensure if a logout url is the last url used, that we don't use it as the userUrl
     *
     * @param $userUrl
     *
     * @return string
     */
    private function cleanUserUrl($userUrl)
    {
        if ('http://logout/' === $userUrl || 'http://1.0.0.0/' === $userUrl) {
            return '';
        }

        return $userUrl;
    }
}
