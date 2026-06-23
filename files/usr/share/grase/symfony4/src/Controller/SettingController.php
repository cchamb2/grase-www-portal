<?php

namespace App\Controller;

use App\Data\NetworkSettingsData;
use App\Data\PremiumPricingSettingsData;
use App\Data\SelfRegistrationSettingsData;
use App\Entity\Setting;
use App\Form\NetworkSettings;
use App\Form\PremiumPricingSettings;
use App\Form\SelfRegistrationSettings;
use App\Form\SettingType;
use App\Util\SettingsUtils;
use App\Util\SystemUtils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Settings routes
 *
 * @Route("/settings", name="grase_settings_")
 */
class SettingController extends AbstractController
{
    /**
     * @var SettingsUtils
     */
    private $settingsUtils;

    /** @var SystemUtils */
    private $systemUtils;

    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @param SettingsUtils           $settingsUtils
     * @param TranslatorInterface     $translator
     * @param EntityManagerInterface  $entityManager
     */
    public function __construct(
        SettingsUtils $settingsUtils,
        TranslatorInterface $translator,
        EntityManagerInterface $entityManager
    ) {
        $this->settingsUtils = $settingsUtils;
        $this->systemUtils = new SystemUtils();
        $this->translator = $translator;
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/network", name="network")
     *
     * @param Request $request
     *
     * @return Response
     */
    public function networkSettingsAction(Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERADMIN');

        $networkSettingsData = new NetworkSettingsData($this->settingsUtils);
        $form = $this->createForm(NetworkSettings::class, $networkSettingsData, [
            'lan_nics' => $this->systemUtils->getPotentialLanNetworkInterfaces(),
            'wan_nics' => $this->systemUtils->getPotentialWanNetworkInterfaces(),
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->get('cancel')->isClicked()) {
            return $this->redirectToRoute('grase_settings_network');
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $networkSettingsData->save();

            $updateCommands = [
                'dnsmasq' => '/usr/share/grase/scripts/update_dnsmasq_config',
                'chilli' => '/usr/share/grase/scripts/update_chilli_config',
                'freeradius' => '/usr/share/grase/scripts/update_freeradius_config',
            ];

            $failedUpdates = [];

            foreach ($updateCommands as $service => $command) {
                $updateOutput = [];
                $updateStatus = 0;

                exec(sprintf('sudo %s 2>&1', escapeshellarg($command)), $updateOutput, $updateStatus);

                if (0 !== $updateStatus) {
                    $failedUpdates[] = sprintf('%s: %s', $service, implode(' ', $updateOutput));
                }
            }

            if ([] === $failedUpdates) {
                $this->addFlash(
                    'success',
                    $this->translator->trans(
                        'grase.network-settings.save_success'
                    )
                );
            } else {
                $this->addFlash(
                    'warning',
                    $this->translator->trans(
                        'grase.network-settings.save_warning_dnsmasq'
                    ) . ' ' . implode(' ', $failedUpdates)
                );
            }

            return $this->redirectToRoute('grase_settings_network');
        }

        return $this->render(
            'network_settings.html.twig',
            [
                'networkSettingsForm' => $form->createView(),
            ]
        );
    }

    /**
     * @Route("/self-registration", name="self_registration")
     *
     * @param Request $request
     *
     * @return Response
     */
    public function selfRegistrationSettingsAction(Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERADMIN');

        $selfRegistrationSettingsData = new SelfRegistrationSettingsData($this->settingsUtils);
        $form = $this->createForm(SelfRegistrationSettings::class, $selfRegistrationSettingsData);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $selfRegistrationSettingsData->save();
            $this->settingsUtils->flushChangedSettings();

            $this->addFlash('success', 'Self registration settings saved');

            return $this->redirectToRoute('grase_settings_self_registration');
        }

        return $this->render(
            'self_registration_settings.html.twig',
            [
                'selfRegistrationSettingsForm' => $form->createView(),
            ]
        );
    }

    /**
     * @Route("/premium-pricing", name="premium_pricing")
     *
     * @param Request $request
     *
     * @return Response
     */
    public function premiumPricingSettingsAction(Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERADMIN');

        $premiumPricingSettingsData = new PremiumPricingSettingsData($this->settingsUtils);
        $form = $this->createForm(PremiumPricingSettings::class, $premiumPricingSettingsData);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $premiumPricingSettingsData->save();
            $this->settingsUtils->flushChangedSettings();

            $this->addFlash('success', 'Premium pricing settings saved');

            return $this->redirectToRoute('grase_settings_premium_pricing');
        }

        return $this->render(
            'premium_pricing_settings.html.twig',
            [
                'premiumPricingSettingsForm' => $form->createView(),
            ]
        );
    }

    /**
     * Show all the settings in a table so we can see the "hidden" settings.
     *
     * @Route("/advanced", name="advanced")
     *
     * @return Response
     */
    public function advancedSettingsAction()
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERADMIN');

        $settings = $this->entityManager
            ->getRepository(Setting::class)
            ->findBy([], ['name' => 'ASC']);

        return $this->render(
            'advancedSettings.html.twig',
            [
                'settings' => $settings,
            ]
        );
    }

    /**
     * "Advanced" edit any setting
     *
     * @Route("/advanced/{setting}/edit", name="advanced_edit", options={"expose"= true})
     *
     * @param Setting $setting
     * @param Request $request
     *
     * @return RedirectResponse|Response
     */
    public function editAdvancedSettingAction(Setting $setting, Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERADMIN');

        $form = $this->createForm(SettingType::class, $setting);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $setting = $form->getData();

            $this->entityManager->persist($setting);
            $this->entityManager->flush();

            $this->addFlash(
                'success',
                $this->translator->trans(
                    'grase.advancedSettings.edit.save_success.%setting%',
                    ['%setting%' => $setting->getName()]
                )
            );

            return $this->redirectToRoute('grase_settings_advanced');
        }

        return $this->render(
            'editAdvancedSetting.html.twig',
            [
                'settingForm' => $form->createView(),
            ]
        );
    }
}
