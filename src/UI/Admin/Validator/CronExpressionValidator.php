<?php

declare(strict_types=1);

namespace BoutDeCode\SyliusETLPlugin\UI\Admin\Validator;

use Cron\CronExpression as CronExpressionParser;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class CronExpressionValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof CronExpression) {
            throw new UnexpectedTypeException($constraint, CronExpression::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        if (!self::isSchedulable($value)) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $this->formatValue($value))
                ->addViolation();
        }
    }

    /**
     * Some well-formed expressions never match any date (e.g. February 30th),
     * so the next run date has to be computed too, as the scheduler does.
     */
    public static function isSchedulable(string $expression): bool
    {
        try {
            (new CronExpressionParser($expression))->getNextRunDate();
        } catch (\InvalidArgumentException | \RuntimeException) {
            return false;
        }

        return true;
    }
}
