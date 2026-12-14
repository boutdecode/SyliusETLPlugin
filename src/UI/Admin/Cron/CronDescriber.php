<?php

declare(strict_types=1);

namespace BoutDeCode\SyliusETLPlugin\UI\Admin\Cron;

use BoutDeCode\SyliusETLPlugin\UI\Admin\Validator\CronExpressionValidator;
use Lorisleiva\CronTranslator\CronParsingException;
use Lorisleiva\CronTranslator\CronTranslator;
use Symfony\Contracts\Translation\TranslatorInterface;

class CronDescriber
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    /**
     * Returns null when the expression cannot be put into words: it is invalid, or it
     * uses a syntax the translation library does not support (day names, "L", "#").
     */
    public function describe(string $expression): ?string
    {
        // The library also describes impossible values, such as "every day at 25:00"
        if (!CronExpressionValidator::isSchedulable($expression)) {
            return null;
        }

        // The library knows "fr" but not "fr_FR", and has no translation for every language
        $language = explode('_', $this->translator->getLocale())[0];

        foreach (array_unique([$language, 'en']) as $locale) {
            try {
                return CronTranslator::translate($expression, $locale, true);
            } catch (CronParsingException) {
                continue;
            }
        }

        return null;
    }
}
