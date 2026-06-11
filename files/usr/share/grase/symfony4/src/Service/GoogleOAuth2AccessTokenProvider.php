<?php

namespace App\Service;

use App\Entity\Setting;
use App\Util\SettingsUtils;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GoogleOAuth2AccessTokenProvider
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    /** @var SettingsUtils */
    private $settingsUtils;

    /** @var HttpClientInterface */
    private $httpClient;

    public function __construct(SettingsUtils $settingsUtils, HttpClientInterface $httpClient)
    {
        $this->settingsUtils = $settingsUtils;
        $this->httpClient = $httpClient;
    }

    public function getAccessToken()
    {
        $clientId = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_GOOGLE_CLIENT_ID);
        $clientSecret = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_GOOGLE_CLIENT_SECRET);
        $refreshToken = $this->settingsUtils->getSettingValue(Setting::SELF_REGISTRATION_GOOGLE_REFRESH_TOKEN);

        if (!$clientId || !$clientSecret || !$refreshToken) {
            throw new \RuntimeException('Google OAuth2 settings are incomplete.');
        }

        $response = $this->httpClient->request('POST', self::TOKEN_URL, [
            'body' => [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'refresh_token' => $refreshToken,
                'grant_type' => 'refresh_token',
            ],
        ]);

        $statusCode = $response->getStatusCode();
        $data = $response->toArray(false);

        if (200 !== $statusCode || empty($data['access_token'])) {
            throw new \RuntimeException('Google OAuth2 access token refresh failed.');
        }

        return $data['access_token'];
    }
}
