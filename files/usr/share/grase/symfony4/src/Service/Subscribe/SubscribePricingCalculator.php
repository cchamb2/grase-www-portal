<?php

namespace App\Service\Subscribe;

use App\Entity\Setting;
use App\Util\SettingsUtils;

class SubscribePricingCalculator
{
    private $settingsUtils;
    private $displayCurrencyEstimator;

    public function __construct(SettingsUtils $settingsUtils, DisplayCurrencyEstimator $displayCurrencyEstimator)
    {
        $this->settingsUtils = $settingsUtils;
        $this->displayCurrencyEstimator = $displayCurrencyEstimator;
    }

    public function calculate(float $timeHoursPerDay, int $bandwidthMb, string $displayCurrency): SubscribePricingResult
    {
        if ($timeHoursPerDay <= 0 && $bandwidthMb <= 0) {
            throw new \InvalidArgumentException('Please select time, bandwidth, or both.');
        }

        $pricePerHour = (float) $this->getSetting(Setting::PREMIUM_PRICE_PER_HOUR, 0);
        $pricePerMb = (float) $this->getSetting(Setting::PREMIUM_PRICE_PER_MB, 0);
        $discountPercent = (float) $this->getSetting(Setting::PREMIUM_DISCOUNT_BOTH, 0);
        $settlementCurrency = strtoupper((string) $this->getSetting(Setting::PREMIUM_LOCATION_CURRENCY, 'USD'));

        $timeCost = max(0, $timeHoursPerDay) * $pricePerHour;
        $bandwidthCost = max(0, $bandwidthMb) * $pricePerMb;
        $total = $timeCost + $bandwidthCost;

        if ($timeHoursPerDay > 0 && $bandwidthMb > 0 && $discountPercent > 0) {
            $total -= $total * min(100, $discountPercent) / 100;
        }

        $total = max(0, $total);
        $settlementAmountCents = (int) round($total * 100);

        $displayAmount = $this->displayCurrencyEstimator->estimate(
            $total,
            $settlementCurrency,
            strtoupper($displayCurrency)
        );

        return new SubscribePricingResult(
            $timeHoursPerDay,
            $bandwidthMb,
            $settlementCurrency,
            $settlementAmountCents,
            strtoupper($displayCurrency),
            $displayAmount,
            $discountPercent
        );
    }

    private function getSetting(string $settingName, $default)
    {
        try {
            $value = $this->settingsUtils->getSettingValue($settingName);
        } catch (\Throwable $exception) {
            return $default;
        }

        return null === $value ? $default : $value;
    }
}
