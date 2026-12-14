<?php

declare(strict_types=1);

namespace Tests\BoutDeCode\SyliusETLPlugin\Unit\UI\Admin\Validator;

use BoutDeCode\SyliusETLPlugin\UI\Admin\Validator\CronExpression;
use BoutDeCode\SyliusETLPlugin\UI\Admin\Validator\CronExpressionValidator;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/** @extends ConstraintValidatorTestCase<CronExpressionValidator> */
final class CronExpressionValidatorTest extends ConstraintValidatorTestCase
{
    /** @dataProvider provideAcceptedValues */
    public function testItAcceptsValue(?string $value): void
    {
        $this->validator->validate($value, new CronExpression());

        $this->assertNoViolation();
    }

    /** @return iterable<string, array{?string}> */
    public static function provideAcceptedValues(): iterable
    {
        yield 'every minute' => ['* * * * *'];
        yield 'daily at 2 AM' => ['0 2 * * *'];
        yield 'alias' => ['@daily'];
        yield 'leap day' => ['0 0 29 2 *'];
        // Blank values are left to the NotBlank constraint
        yield 'null' => [null];
        yield 'empty string' => [''];
    }

    /** @dataProvider provideRejectedValues */
    public function testItRejectsValue(string $value): void
    {
        $constraint = new CronExpression();

        $this->validator->validate($value, $constraint);

        $this->buildViolation($constraint->message)
            ->setParameter('{{ value }}', '"' . $value . '"')
            ->assertRaised();
    }

    /** @return iterable<string, array{string}> */
    public static function provideRejectedValues(): iterable
    {
        yield 'free text' => ['toto'];
        yield 'missing field' => ['0 0 * *'];
        yield 'out of range' => ['99 * * * *'];
        yield 'date that never occurs' => ['0 0 30 2 *'];
    }

    protected function createValidator(): CronExpressionValidator
    {
        return new CronExpressionValidator();
    }
}
