<?php

namespace App\Service;

use App\Data\SelfRegistrationSettingsData;
use App\Entity\Setting;
use App\Entity\SubscriptionPurchase;
use App\Util\SettingsUtils;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Transport\Smtp\Auth\XOAuth2Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Email;

class SubscriptionReceiptMailer
{
    private $settingsUtils;
    private $googleOAuth2AccessTokenProvider;
    private $logger;

    public function __construct(
        SettingsUtils $settingsUtils,
        GoogleOAuth2AccessTokenProvider $googleOAuth2AccessTokenProvider,
        LoggerInterface $logger
    ) {
        $this->settingsUtils = $settingsUtils;
        $this->googleOAuth2AccessTokenProvider = $googleOAuth2AccessTokenProvider;
        $this->logger = $logger;
    }

    public function sendReceipt(SubscriptionPurchase $purchase, array $billingProfile): void
    {
        $to = trim((string) ($billingProfile['email'] ?? ''));

        if ('' === $to) {
            return;
        }

        try {
            $mailer = new Mailer($this->buildTransport());
            $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);

            $approvalCode = trim((string) $purchase->getPaymentApprovalCode());
            $cardLastFour = trim((string) $purchase->getPaymentCardLastFour());

            $body = sprintf(
                "Thank you. Your payment was successful and your premium hotspot access is now active.\n\n" .
                "Receipt details\n\n" .
                "Username: %s\n" .
                "Amount paid: %s $%.2f\n" .
                "Access time purchased: %s\n" .
                "Data allowance purchased: %s\n" .
                "Approval code: %s\n" .
                "Card ending in: %s\n" .
                "Payment reference: %s\n" .
                "Date: %s\n\n" .
                "Please keep this receipt for your records.\n",
                $purchase->getUsername(),
                $purchase->getCurrency(),
                ((int) $purchase->getPriceCents()) / 100,
                $this->formatDuration((int) $purchase->getTimeSecondsPurchased()),
                $this->formatDataAllowance((int) $purchase->getDataOctetsPurchased()),
                $approvalCode,
                $cardLastFour,
                $purchase->getPaymentReference(),
                $purchase->getCreatedAt()->format('Y-m-d H:i T')
            );

            $email = (new Email())
                ->from($from)
                ->to($to)
                ->subject('GRASE Hotspot subscription receipt')
                ->text($body);

            $mailer->send($email);
        } catch (\Throwable $exception) {
            $this->logger->error('Subscription receipt email failed.', [
                'username' => $purchase->getUsername(),
                'email' => $to,
                'payment_reference' => $purchase->getPaymentReference(),
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
            ]);
        }
    }

    private function formatDuration($seconds)
    {
        if ($seconds <= 0) {
            return 'Unlimited';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        $parts = [];

        if ($hours > 0) {
            $parts[] = $hours . ' ' . (1 === $hours ? 'hour' : 'hours');
        }

        if ($minutes > 0) {
            $parts[] = $minutes . ' ' . (1 === $minutes ? 'minute' : 'minutes');
        }

        if (!$parts) {
            return $seconds . ' ' . (1 === $seconds ? 'second' : 'seconds');
        }

        return implode(' ', $parts);
    }

    private function formatDataAllowance($octets)
    {
        if ($octets <= 0) {
            return 'Unlimited';
        }

        $units = [
            'GB' => 1024 * 1024 * 1024,
            'MB' => 1024 * 1024,
            'KB' => 1024,
        ];

        foreach ($units as $unit => $size) {
            if ($octets >= $size) {
                $value = $octets / $size;

                if (0 === $octets % $size) {
                    return sprintf('%d %s', $value, $unit);
                }

                return sprintf('%.2f %s', $value, $unit);
            }
        }

        return $octets . ' ' . (1 === $octets ? 'byte' : 'bytes');
    }

    private function buildTransport()
    {
        $authMode = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_AUTH_MODE) ?: SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD;

        if (SelfRegistrationSettingsData::SMTP_AUTH_MODE_GOOGLE_OAUTH2 === $authMode) {
            return $this->buildGoogleOAuth2Transport();
        }

        return Transport::fromDsn($this->buildDsn($authMode));
    }

    private function buildGoogleOAuth2Transport()
    {
        $username = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME);
        $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);

        if (!$username || !$from) {
            throw new \RuntimeException('Google OAuth2 SMTP settings are incomplete.');
        }

        $transport = new EsmtpTransport('smtp.gmail.com', 465, true, null, null, null, [
            new XOAuth2Authenticator(),
        ]);

        $transport->setUsername((string) $username);
        $transport->setPassword($this->googleOAuth2AccessTokenProvider->getAccessToken());

        return $transport;
    }

    private function buildDsn($authMode)
    {
        $host = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_HOST);
        $port = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PORT) ?: 587;
        $username = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_USERNAME);
        $password = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_PASSWORD);
        $from = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_SMTP_FROM);

        if (!$host || !$from) {
            throw new \RuntimeException('SMTP settings are incomplete.');
        }

        if (SelfRegistrationSettingsData::SMTP_AUTH_MODE_NONE === $authMode) {
            return sprintf('smtp://%s:%d', $host, $port);
        }

        if (!$username || !$password) {
            throw new \RuntimeException('SMTP username/password settings are incomplete.');
        }

        return sprintf('smtp://%s:%s@%s:%d', rawurlencode((string) $username), rawurlencode((string) $password), $host, $port);
    }
}
