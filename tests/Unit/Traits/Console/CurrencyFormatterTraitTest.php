<?php

namespace de\xovatec\Tests\financeAnalyzer\Unit\Traits\Console;

use de\xovatec\financeAnalyzer\Services\Console\DemoModeService;
use de\xovatec\financeAnalyzer\Traits\Console\CurrencyFormatterTrait;
use de\xovatec\Tests\financeAnalyzer\TestCase;

class CurrencyFormatterTraitTest extends TestCase
{
    protected function tearDown(): void
    {
        app(DemoModeService::class)->setDemoFlag(false);
        putenv('FIN_DEMO_MODE');

        parent::tearDown();
    }

    public function test_demo_mode_masks_positive_zero_and_negative_amounts(): void
    {
        app(DemoModeService::class)->setDemoFlag(true);
        $formatter = new class
        {
            use CurrencyFormatterTrait;

            public function __construct()
            {
                $this->initializeCurrencyFormatter();
            }

            public function format(float $amount): string
            {
                return $this->formatAmount($amount);
            }
        };

        $this->assertSame('###,## €', $formatter->format(123.45));
        $this->assertSame('###,## €', $formatter->format(0.0));
        $this->assertSame('###,## €', $formatter->format(-123.45));
    }

    public function test_amounts_keep_existing_format_when_demo_mode_is_disabled(): void
    {
        $formatter = new class
        {
            use CurrencyFormatterTrait;

            public function __construct()
            {
                $this->initializeCurrencyFormatter();
            }

            public function format(float $amount): string
            {
                return $this->formatAmount($amount);
            }
        };

        $this->assertSame('1.234,56 €', $formatter->format(1234.56));
    }
}
