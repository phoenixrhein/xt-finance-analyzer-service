<?php

namespace de\xovatec\Tests\financeAnalyzer\Unit\Services\Console;

use de\xovatec\financeAnalyzer\Services\Console\DemoModeService;
use de\xovatec\Tests\financeAnalyzer\TestCase;

class DemoModeServiceTest extends TestCase
{
    private mixed $originalEnvValue;

    private mixed $originalServerValue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalEnvValue = $_ENV['FIN_DEMO_MODE'] ?? null;
        $this->originalServerValue = $_SERVER['FIN_DEMO_MODE'] ?? null;
    }

    protected function tearDown(): void
    {
        putenv('FIN_DEMO_MODE');
        unset($_ENV['FIN_DEMO_MODE'], $_SERVER['FIN_DEMO_MODE']);

        if ($this->originalEnvValue !== null) {
            $_ENV['FIN_DEMO_MODE'] = $this->originalEnvValue;
        }
        if ($this->originalServerValue !== null) {
            $_SERVER['FIN_DEMO_MODE'] = $this->originalServerValue;
        }

        parent::tearDown();
    }

    public function test_demo_mode_is_disabled_by_default(): void
    {
        $_ENV['FIN_DEMO_MODE'] = 'false';
        $_SERVER['FIN_DEMO_MODE'] = 'false';
        putenv('FIN_DEMO_MODE=false');

        $this->assertFalse(app(DemoModeService::class)->isEnabled());
    }

    public function test_demo_mode_can_be_enabled_from_environment(): void
    {
        $_ENV['FIN_DEMO_MODE'] = 'true';
        $_SERVER['FIN_DEMO_MODE'] = 'true';
        putenv('FIN_DEMO_MODE=true');

        $this->assertTrue(app(DemoModeService::class)->isEnabled());
    }

    public function test_demo_flag_enables_mode_independently_of_environment(): void
    {
        $_ENV['FIN_DEMO_MODE'] = 'false';
        $_SERVER['FIN_DEMO_MODE'] = 'false';
        putenv('FIN_DEMO_MODE=false');
        $service = app(DemoModeService::class);

        $service->setDemoFlag(true);

        $this->assertTrue($service->isEnabled());
    }

    public function test_demo_flag_can_be_disabled_again(): void
    {
        $service = app(DemoModeService::class);
        $service->setDemoFlag(true);
        $service->setDemoFlag(false);

        $this->assertFalse($service->isEnabled());
    }
}
