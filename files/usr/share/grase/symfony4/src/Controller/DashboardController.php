<?php

namespace App\Controller;

use App\Util\SettingsUtils;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard')]
    public function index(SettingsUtils $settingsUtils): Response
    {
        $siteName = $settingsUtils->getSettingValue('websiteName') ?: 'Grase Hotspot';
        return $this->render('dashboard/index.html.twig', [
            'site_name' => $siteName,
        ]);
    }
}
