<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    public function __construct(private AuthenticationUtils $authenticationUtils) {}

    #[Route('/login', name: '_grase_login')]
    public function login(Request $request): Response
    {
        $session = $request->getSession();
        $error = $this->authenticationUtils->getLastAuthenticationError();
        $lastUsername = $this->authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
            'session' => $session,
        ]);
    }

    #[Route('/login_check', name: '_grase_security_check')]
    public function securityCheck(): void
    {
        throw new \Exception('You should not reach this controller');
    }

    #[Route('/logout', name: '_grase_logout')]
    public function logout(): void
    {
        throw new \Exception('You should not reach this controller');
    }
}
