<?php

namespace App\Service\Subscribe;

/**
 * Friendly display-only currency estimator.
 *
 * This must never be used for settlement, accounting, reconciliation,
 * or provider charge amount. The sysop configured currency remains
 * authoritative.
 */
class DisplayCurrencyEstimator
{
    private const USD_RATES = [
        'USD' => 1.0,
        'CNY' => 7.25,
        'EUR' => 0.92,
        'INR' => 83.50,
        'BRL' => 5.40,
        'JPY' => 161.29,
    ];

    public function estimate(float $amount, string $fromCurrency, string $toCurrency): float
    {
        $fromCurrency = strtoupper($fromCurrency);
        $toCurrency = strtoupper($toCurrency);

        if ($fromCurrency === $toCurrency) {
            return round($amount, 2);
        }

        if (!isset(self::USD_RATES[$fromCurrency], self::USD_RATES[$toCurrency])) {
            return round($amount, 2);
        }

        $usdAmount = $amount / self::USD_RATES[$fromCurrency];

        return round($usdAmount * self::USD_RATES[$toCurrency], 2);
    }

    public function getSupportedCurrencies(): array
    {
        return [
            'USD' => 'USD',
            'CNY' => 'CNY',
            'EUR' => 'EUR',
            'INR' => 'INR',
            'BRL' => 'BRL',
            'JPY' => 'JPY',
        ];
    }

    public function format(float $amount, string $currency): string
    {
        switch (strtoupper($currency)) {
            case 'JPY':
            case 'CNY':
                return sprintf('%s%s', $this->symbol($currency), number_format($amount, 0));
            case 'EUR':
            case 'USD':
            case 'BRL':
            case 'INR':
            default:
                return sprintf('%s%s', $this->symbol($currency), number_format($amount, 2));
        }
    }

    public function symbol(string $currency): string
    {
        switch (strtoupper($currency)) {
            case 'CNY':
                return '¥';
            case 'EUR':
                return '€';
            case 'INR':
                return '₹';
            case 'BRL':
                return 'R$';
            case 'JPY':
                return '¥';
            case 'USD':
            default:
                return '$';
        }
    }
}
