<?php

namespace App\Controller;

use App\Command\GraseFirstRunCommand;
use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: '_grase_login')]
    public function login(
        AuthenticationUtils $authenticationUtils,
        Request $request,
        SettingsUtils $settingsUtils
    ): Response {
        $error = $authenticationUtils->getLastAuthenticationError();

        $firstRunWizardVersion = $settingsUtils->getSettingValue(Setting::FIRST_RUN_WIZARD_VERSION);

        return $this->render('login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $error,
            'firstRunWizardNeeded' =>
                $firstRunWizardVersion < GraseFirstRunCommand::WIZARD_VERSION,
        ]);
    }

    #[Route('/login_check', name: '_grase_security_check')]
    public function loginCheck(): void
    {
        // handled by firewall
    }

    #[Route('/logout', name: '_grase_logout')]
    public function logout(): void
    {
        // handled by firewall
    }
}

