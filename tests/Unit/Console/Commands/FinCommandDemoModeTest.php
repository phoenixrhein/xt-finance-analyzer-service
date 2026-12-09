<?php

namespace de\xovatec\Tests\financeAnalyzer\Unit\Console\Commands;

use de\xovatec\financeAnalyzer\Console\Commands\FinCommand;
use de\xovatec\financeAnalyzer\Services\Console\DemoModeService;
use de\xovatec\Tests\financeAnalyzer\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

class FinCommandDemoModeTest extends TestCase
{
    protected function tearDown(): void
    {
        app(DemoModeService::class)->setDemoFlag(false);

        parent::tearDown();
    }

    public function test_demo_option_sets_demo_mode_before_processing(): void
    {
        $command = new class extends FinCommand
        {
            protected $signature = 'test:demo-command';

            public static ?bool $demoModeDuringProcess = null;

            public function process(): void
            {
                self::$demoModeDuringProcess = app(DemoModeService::class)->isEnabled();
            }
        };
        $command->setLaravel($this->app);

        $command->run(
            new ArrayInput(['--demo' => true], $command->getDefinition()),
            new BufferedOutput
        );

        $this->assertTrue($command::$demoModeDuringProcess);
    }
}
