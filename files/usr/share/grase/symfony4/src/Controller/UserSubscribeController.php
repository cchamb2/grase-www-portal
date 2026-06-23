<?php

namespace App\Controller;

use App\Data\UserSubscribe\SubscribeAddressData;
use App\Data\UserSubscribe\SubscribePaymentData;
use App\Data\UserSubscribe\SubscribePurchaseData;
use App\Entity\Radius\User;
use App\Entity\UserBillingProfile;
use App\Entity\UserProfile;
use App\Service\Payment\PaymentGatewayFactory;
use App\Service\Payment\PaymentRequest;
use App\Service\Subscribe\DisplayCurrencyEstimator;
use App\Service\Subscribe\SubscribePricingCalculator;
use App\Service\SubscriptionManager;
use App\Service\SubscriptionReceiptMailer;
use App\Entity\Setting;
use App\Util\SettingsUtils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserSubscribeController extends AbstractController
{
    /**
     * @Route("/subscribe/{username}", name="grase_user_subscribe", methods={"GET", "POST"})
     */
    /* SQUARE_RUNTIME_MARKER_20260620 */
public function subscribe(
        string $username,
        Request $request,
        EntityManagerInterface $entityManager,
        SubscribePricingCalculator $pricingCalculator,
        DisplayCurrencyEstimator $displayCurrencyEstimator,
        PaymentGatewayFactory $paymentGatewayFactory,
        SubscriptionManager $subscriptionManager,
        SubscriptionReceiptMailer $subscriptionReceiptMailer,
        SettingsUtils $settingsUtils
    ): Response {
        $user = $this->loadUser($username, $entityManager);

        if (!$this->isSubscribeAuthenticated($request, $user)) {
            $this->addFlash('error', 'Username and password are required before subscribing.');

            return $this->redirectToRoute('grase_uam_login');
        }

        $userProfile = $entityManager->getRepository(UserProfile::class)->find($username);
        $billingProfile = $entityManager->getRepository(UserBillingProfile::class)->find($username);

        $stage = (string) $request->request->get('stage', 'address');
        $errors = [];
        $pricingResult = null;

        $addressData = $this->buildAddressData($userProfile, $billingProfile);
        $purchaseData = new SubscribePurchaseData();
        $paymentData = new SubscribePaymentData();

        if ($request->isMethod('POST') && $request->request->has('stage')) {
            if ('address' === $stage) {
                $addressData = $this->addressDataFromRequest($request);

                $errors = $this->validateAddressData($addressData);

                if ([] === $errors) {
                    $this->saveBillingProfile($username, $addressData, $entityManager);

                    $userProfile = $entityManager->getRepository(UserProfile::class)->find($username);
                    $billingProfile = $entityManager->getRepository(UserBillingProfile::class)->find($username);
                    $addressData = $this->buildAddressData($userProfile, $billingProfile);

                    $stage = 'purchase';
                }
            } elseif ('purchase' === $stage) {
                $purchaseData = $this->purchaseDataFromRequest($request);

                $userProfile = $entityManager->getRepository(UserProfile::class)->find($username);
                $billingProfile = $entityManager->getRepository(UserBillingProfile::class)->find($username);
                $addressData = $this->buildAddressData($userProfile, $billingProfile);

                try {
                    $pricingResult = $pricingCalculator->calculate(
                        (float) $purchaseData->timeHoursPerDay,
                        (int) $purchaseData->bandwidthMb,
                        (string) $purchaseData->displayCurrency
                    );
                    $stage = 'payment';
                } catch (\Throwable $exception) {
                    $errors[] = $exception->getMessage();
                    $stage = 'purchase';
                }
            } elseif ('payment' === $stage) {
                $purchaseData = $this->purchaseDataFromRequest($request);

                $userProfile = $entityManager->getRepository(UserProfile::class)->find($username);
                $billingProfile = $entityManager->getRepository(UserBillingProfile::class)->find($username);
                $addressData = $this->buildAddressData($userProfile, $billingProfile);

                $paymentData->confirmed = (bool) $request->request->get('confirmed', false);

                if (!$paymentData->confirmed) {
                    $errors[] = 'Please confirm the purchase before continuing.';
                    $stage = 'payment';
                } else {
                    try {
                        $pricingResult = $pricingCalculator->calculate(
                            (float) $purchaseData->timeHoursPerDay,
                            (int) $purchaseData->bandwidthMb,
                            (string) $purchaseData->displayCurrency
                        );

                        $gateway = $paymentGatewayFactory->create();
                        $providerPayload = [
                            'source_id' => (string) $request->request->get('source_id', ''),
                            'stripe_payment_method' => (string) $request->request->get('stripe_payment_method', ''),
                            'paypal_order_id' => (string) $request->request->get('paypal_order_id', ''),
                            'opaqueData' => $request->request->all('opaqueData'),
                        ];

                        $paymentRequest = new PaymentRequest(
                            $user,
                            $pricingResult,
                            $this->billingProfileArray($addressData),
                            $providerPayload
                        );

                        $paymentResult = $gateway->process($paymentRequest);

                        if (!$paymentResult->isSuccessful()) {
                            $errors[] = $paymentResult->getMessage();
                            $stage = 'payment';
                        } else {
                            $purchase = $subscriptionManager->createResourcePurchaseForUser(
                                $user,
                                (int) round(((float) $purchaseData->timeHoursPerDay) * 3600),
                                ((int) $purchaseData->bandwidthMb) * 1024 * 1024,
                                $paymentResult->getReference(),
                                $pricingResult->settlementAmountCents,
                                $pricingResult->settlementCurrency,
                                $paymentResult->getApprovalCode(),
                                $paymentResult->getCardLastFour()
                            );

                            $subscriptionReceiptMailer->sendReceipt($purchase, $this->billingProfileArray($addressData));

                            $this->addFlash('success', 'Payment successful. Your premium access has been activated. Check your email for a receipt.');

                            return $this->redirectToRoute('grase_user_subscribe', [
                                'username' => $username,
                            ]);
                        }
                    } catch (\Throwable $exception) {
                        $errors[] = $exception->getMessage();
                        $stage = 'payment';
                    }
                }
            }
        }

        if ('payment' === $stage && null === $pricingResult) {
            try {
                $pricingResult = $pricingCalculator->calculate(
                    (float) $purchaseData->timeHoursPerDay,
                    (int) $purchaseData->bandwidthMb,
                    (string) $purchaseData->displayCurrency
                );
            } catch (\Throwable $exception) {
                $stage = 'purchase';
                $errors[] = $exception->getMessage();
            }
        }

        return $this->render('subscribe/index.html.twig', [
            'user' => $user,
            'userProfile' => $userProfile,
            'billingProfile' => $billingProfile,
            'addressData' => $addressData,
            'purchaseData' => $purchaseData,
            'paymentData' => $paymentData,
            'stage' => $stage,
            'errors' => $errors,
            'pricingResult' => $pricingResult,
            'supportedCurrencies' => $displayCurrencyEstimator->getSupportedCurrencies(),
            'currencyEstimator' => $displayCurrencyEstimator,
            'timeOptions' => $this->timeOptions(),
            'bandwidthOptions' => $this->bandwidthOptions(),
            'paymentVendor' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_PAYMENT_VENDOR, 'none'),
            'squareApplicationId' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_SQUARE_APP_ID, ''),
            'squareLocationId' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_SQUARE_LOCATION_ID, ''),
            'squareSdkUrl' => $this->squareSdkUrl($this->getSettingValue($settingsUtils, Setting::PREMIUM_SQUARE_APP_ID, '')),
            'stripePublishableKey' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_STRIPE_PUBLIC_KEY, ''),
            'paypalClientId' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_PAYPAL_CLIENT_ID, ''),
            'authorizeNetLoginId' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_AUTHORIZE_LOGIN_ID, ''),
            'authorizeNetPublicClientKey' => $this->getSettingValue($settingsUtils, Setting::PREMIUM_AUTHORIZE_PUBLIC_CLIENT_KEY, ''),
            'authorizeNetSandbox' => (bool) $this->getSettingValue($settingsUtils, Setting::PREMIUM_AUTHORIZE_SANDBOX, false),
        ]);
    }

    private function isSubscribeAuthenticated(Request $request, User $user): bool
    {
        $session = $request->getSession();
        $sessionKey = 'grase_subscribe_username';

        if ($session && $session->get($sessionKey) === $user->getUsername()) {
            return true;
        }

        $password = (string) $request->request->get(
            'password',
            $request->query->get('password', '')
        );

        if ('' === $password) {
            return false;
        }

        if (!$this->validateRadiusPassword($user, $password)) {
            return false;
        }

        if ($session) {
            $session->set($sessionKey, $user->getUsername());
        }

        return true;
    }

    private function validateRadiusPassword(User $user, string $password): bool
    {
        if (method_exists($user, 'getPasswordCheck')) {
            $passwordCheck = $user->getPasswordCheck();

            if ($passwordCheck && method_exists($passwordCheck, 'getValue')) {
                return hash_equals((string) $passwordCheck->getValue(), $password);
            }
        }

        if (method_exists($user, 'getRadiuscheck')) {
            foreach ($user->getRadiuscheck() as $check) {
                if (
                    method_exists($check, 'getAttribute')
                    && method_exists($check, 'getValue')
                    && 'Cleartext-Password' === $check->getAttribute()
                ) {
                    return hash_equals((string) $check->getValue(), $password);
                }
            }
        }

        return false;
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

    private function buildAddressData($userProfile, $billingProfile): SubscribeAddressData
    {
        $data = new SubscribeAddressData();

        $data->firstName = $this->callGetter($userProfile, 'getFirstName', '');
        $data->lastName = $this->callGetter($userProfile, 'getLastName', '');
        $data->email = $this->callGetter($userProfile, 'getEmail', '');
        $data->addressLine1 = $this->callGetter($billingProfile, 'getAddressLine1', '');
        $data->addressLine2 = $this->callGetter($billingProfile, 'getAddressLine2', '');
        $data->city = $this->callGetter($billingProfile, 'getCity', '');
        $data->stateRegion = $this->callGetter($billingProfile, 'getStateRegion', '');
        $data->postalCode = $this->callGetter($billingProfile, 'getPostalCode', '');
        $data->country = $this->callGetter($billingProfile, 'getCountry', '');

        return $data;
    }

    private function addressDataFromRequest(Request $request): SubscribeAddressData
    {
        $data = new SubscribeAddressData();

        $data->firstName = trim((string) $request->request->get('firstName', ''));
        $data->lastName = trim((string) $request->request->get('lastName', ''));
        $data->email = trim((string) $request->request->get('email', ''));
        $data->addressLine1 = trim((string) $request->request->get('addressLine1', ''));
        $data->addressLine2 = trim((string) $request->request->get('addressLine2', ''));
        $data->city = trim((string) $request->request->get('city', ''));
        $data->stateRegion = trim((string) $request->request->get('stateRegion', ''));
        $data->postalCode = trim((string) $request->request->get('postalCode', ''));
        $data->country = trim((string) $request->request->get('country', ''));

        return $data;
    }

    private function purchaseDataFromRequest(Request $request): SubscribePurchaseData
    {
        $data = new SubscribePurchaseData();

        $data->timeHoursPerDay = (float) $request->request->get('timeHoursPerDay', 0);
        $data->bandwidthMb = (int) $request->request->get('bandwidthMb', 0);
        $data->displayCurrency = strtoupper((string) $request->request->get('displayCurrency', 'USD'));

        return $data;
    }

    private function validateAddressData(SubscribeAddressData $data): array
    {
        $errors = [];

        foreach ([
            'First name' => $data->firstName,
            'Last name' => $data->lastName,
            'Email' => $data->email,
            'Address line 1' => $data->addressLine1,
            'City' => $data->city,
            'State/Region' => $data->stateRegion,
            'Postal code' => $data->postalCode,
            'Country' => $data->country,
        ] as $label => $value) {
            if ('' === trim((string) $value)) {
                $errors[] = $label . ' is required.';
            }
        }

        if (false === filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        return $errors;
    }

    private function saveBillingProfile(string $username, SubscribeAddressData $data, EntityManagerInterface $entityManager): void
    {
        $billingProfile = $entityManager->getRepository(UserBillingProfile::class)->find($username);
        $userProfile = $entityManager->getRepository(UserProfile::class)->find($username);

        $now = new \DateTimeImmutable();

        if (!$billingProfile) {
            $billingProfile = new UserBillingProfile();

            if (method_exists($billingProfile, 'setUsername')) {
                $billingProfile->setUsername($username);
            }

            if (method_exists($billingProfile, 'setCreatedAt')) {
                $billingProfile->setCreatedAt($now);
            }
        }

        if (!$userProfile) {
            $userProfile = new UserProfile();
            $userProfile->setUsername($username);
            $userProfile->setCreatedAt($now);
            $userProfile->setEmailVerifiedAt($now);
        }

        if (method_exists($billingProfile, 'setUpdatedAt')) {
            $billingProfile->setUpdatedAt($now);
        }

        $this->callSetter($billingProfile, 'setAddressLine1', $data->addressLine1);
        $this->callSetter($billingProfile, 'setAddressLine2', $data->addressLine2);
        $this->callSetter($billingProfile, 'setCity', $data->city);
        $this->callSetter($billingProfile, 'setStateRegion', $data->stateRegion);
        $this->callSetter($billingProfile, 'setPostalCode', $data->postalCode);
        $this->callSetter($billingProfile, 'setCountry', strtoupper(substr($data->country, 0, 2)));

        $userProfile->setFirstName($data->firstName);
        $userProfile->setLastName($data->lastName);
        $userProfile->setEmail($data->email);
        $userProfile->setUpdatedAt($now);

        $entityManager->persist($userProfile);
        $entityManager->persist($billingProfile);
        $entityManager->flush();
    }

    private function billingProfileArray(SubscribeAddressData $data): array
    {
        return [
            'firstName' => $data->firstName,
            'lastName' => $data->lastName,
            'email' => $data->email,
            'addressLine1' => $data->addressLine1,
            'addressLine2' => $data->addressLine2,
            'city' => $data->city,
            'stateRegion' => $data->stateRegion,
            'postalCode' => $data->postalCode,
            'country' => $data->country,
        ];
    }

    private function timeOptions(): array
    {
        $options = [];

        for ($halfHours = 0; $halfHours <= 16; $halfHours++) {
            $hours = $halfHours / 2;
            $label = 0.0 === $hours ? '0 hours/day' : rtrim(rtrim(number_format($hours, 1), '0'), '.') . ' hours/day';
            $options[(string) $hours] = $label;
        }

        return $options;
    }

    private function bandwidthOptions(): array
    {
        return [
            0 => '0 MB',
            100 => '100 MB',
            250 => '250 MB',
            500 => '500 MB',
            1024 => '1 GB',
            2048 => '2 GB',
            5120 => '5 GB',
            10240 => '10 GB',
            25600 => '25 GB',
            102400 => '100 GB',
        ];
    }

    private function getSettingValue(SettingsUtils $settingsUtils, string $name, $default)
    {
        try {
            $value = $settingsUtils->getSettingValue($name);
        } catch (\Throwable $exception) {
            return $default;
        }

        if (is_array($value)) {
            $value = reset($value);
        }

        if (null === $value) {
            return $default;
        }

        $value = trim((string) $value);

        if (strlen($value) >= 2 && '[' === $value[0]) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $value = reset($decoded);
            }
        }

        return '' === $value ? $default : $value;
    }

    private function squareSdkUrl(string $applicationId): string
    {
        return 0 === strpos(trim($applicationId), 'sandbox')
            ? 'https://sandbox.web.squarecdn.com/v1/square.js'
            : 'https://web.squarecdn.com/v1/square.js';
    }

    private function callGetter($object, string $method, $default)
    {
        if ($object && method_exists($object, $method)) {
            return $object->$method();
        }

        return $default;
    }

    private function callSetter($object, string $method, $value): void
    {
        if ($object && method_exists($object, $method)) {
            $object->$method($value);
        }
    }
}
