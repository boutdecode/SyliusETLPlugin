<?php

declare(strict_types=1);

namespace Tests\BoutDeCode\SyliusETLPlugin\Unit\UI\Admin\Cron;

use BoutDeCode\SyliusETLPlugin\UI\Admin\Cron\CronDescriber;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Translator;

final class CronDescriberTest extends TestCase
{
    /** @dataProvider provideDescriptions */
    public function testItDescribesAnExpressionInTheCurrentLocale(string $locale, string $expression, string $expected): void
    {
        self::assertSame($expected, $this->describer($locale)->describe($expression));
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function provideDescriptions(): iterable
    {
        yield 'french' => ['fr', '0 2 * * *', 'Chaque jour à 2:00'];
        yield 'english' => ['en', '0 2 * * *', 'Every day at 2:00'];
        yield 'regional locale' => ['fr_FR', '*/5 * * * *', 'Toutes les 5 minutes'];
        yield 'alias' => ['fr', '@daily', 'Chaque jour à 0:00'];
        yield 'language without translation' => ['ja', '* * * * *', 'Every minute'];
    }

    /** @dataProvider provideUndescribableExpressions */
    public function testItReturnsNullWhenTheExpressionCannotBeDescribed(string $expression): void
    {
        self::assertNull($this->describer('fr')->describe($expression));
    }

    /** @return iterable<string, array{string}> */
    public static function provideUndescribableExpressions(): iterable
    {
        yield 'invalid' => ['toto'];
        yield 'day name' => ['0 0 * * MON'];
        yield 'hour out of range' => ['0 25 * * *'];
        yield 'date that never occurs' => ['0 0 30 2 *'];
        yield 'missing field' => ['0 0 * *'];
    }

    private function describer(string $locale): CronDescriber
    {
        return new CronDescriber(new Translator($locale));
    }
}
