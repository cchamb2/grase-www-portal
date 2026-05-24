<?php

namespace App\Twig;

use App\Util\Formatting;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension
{
    private Formatting $formatting;

    public function __construct(Formatting $formatting)
    {
        $this->formatting = $formatting;
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('format_bytes', [$this, 'formatBytes']),
            new TwigFilter('localizeddate', [$this, 'localizedDate']),
        ];
    }

    public function formatBytes($bytes, int $precision = 2): string
    {
        return $this->formatting->formatBytes($bytes, $precision);
    }

    public function localizedDate($date, $dateFormat = 'medium', $timeFormat = 'none', $locale = null, $pattern = null): string
    {
        if (!$date instanceof \DateTimeInterface) {
            $date = new \DateTime($date);
        }
        $formatter = new \IntlDateFormatter(
            $locale ?? \Locale::getDefault(),
            $this->convertDateFormat($dateFormat),
            $this->convertTimeFormat($timeFormat)
        );
        return $formatter->format($date);
    }

    private function convertDateFormat($format): int
    {
        switch ($format) {
            case 'short': return \IntlDateFormatter::SHORT;
            case 'medium': return \IntlDateFormatter::MEDIUM;
            case 'long': return \IntlDateFormatter::LONG;
            case 'full': return \IntlDateFormatter::FULL;
            default: return \IntlDateFormatter::MEDIUM;
        }
    }

    private function convertTimeFormat($format): int
    {
        switch ($format) {
            case 'short': return \IntlDateFormatter::SHORT;
            case 'medium': return \IntlDateFormatter::MEDIUM;
            case 'long': return \IntlDateFormatter::LONG;
            case 'full': return \IntlDateFormatter::FULL;
            default: return \IntlDateFormatter::NONE;
        }
    }
}
