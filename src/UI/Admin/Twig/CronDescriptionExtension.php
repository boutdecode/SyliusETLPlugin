<?php

declare(strict_types=1);

namespace BoutDeCode\SyliusETLPlugin\UI\Admin\Twig;

use BoutDeCode\SyliusETLPlugin\UI\Admin\Cron\CronDescriber;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class CronDescriptionExtension extends AbstractExtension
{
    public function __construct(private readonly CronDescriber $describer)
    {
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('cron_description', [$this->describer, 'describe']),
        ];
    }
}
