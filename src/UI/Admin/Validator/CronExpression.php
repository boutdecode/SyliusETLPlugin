<?php

declare(strict_types=1);

namespace BoutDeCode\SyliusETLPlugin\UI\Admin\Validator;

use Symfony\Component\Validator\Constraint;

final class CronExpression extends Constraint
{
    public string $message = 'bout_de_code_sylius_etl_plugin.cron_expression.invalid';
}
